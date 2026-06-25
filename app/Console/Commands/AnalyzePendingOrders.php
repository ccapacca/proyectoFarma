<?php

namespace App\Console\Commands;

use App\Jobs\AnalyzeSalesWithAgentsJob;
use App\Models\Order;
use App\Models\SalesAnalysis;
use Illuminate\Console\Command;

class AnalyzePendingOrders extends Command
{
    protected $signature = 'ia:analizar-pendientes
                            {--limit=50 : Máximo de pedidos a procesar}
                            {--force : Re-analizar también los que ya tienen análisis (status=extracted)}';

    protected $description = 'Despacha análisis IA para pedidos sin análisis o con error';

    public function handle(): int
    {
        $limit = (int) $this->option('limit');
        $force = $this->option('force');

        $query = Order::with('items.product', 'user');

        if (!$force) {
            $query->where(function ($q) {
                $q->whereDoesntHave('salesAnalysis')
                  ->orWhereHas('salesAnalysis', fn($q2) => $q2->where('status', 'error'));
            });
        }

        $orders = $query->latest()->limit($limit)->get();

        if ($orders->isEmpty()) {
            $this->info('No hay pedidos pendientes de análisis.');
            return 0;
        }

        $bar = $this->output->createProgressBar($orders->count());
        $bar->start();

        $dispatched = 0;
        foreach ($orders as $order) {
            $analysis = $order->salesAnalysis;
            if ($analysis) {
                $analysis->update([
                    'status'          => 'pending',
                    'resultado_json'  => null,
                    'extraccion_json' => null,
                    'analisis_json'   => null,
                    'insights_json'   => null,
                    'error_message'   => null,
                ]);
            } else {
                SalesAnalysis::create(['order_id' => $order->id, 'status' => 'pending']);
            }

            AnalyzeSalesWithAgentsJob::dispatch($order);
            $dispatched++;
            $bar->advance();
        }

        $bar->finish();
        $this->newLine();
        $this->info("{$dispatched} pedidos enviados a la cola de análisis IA.");
        $this->line('Corre el queue worker para procesarlos: php artisan queue:work --tries=3');

        return 0;
    }
}
