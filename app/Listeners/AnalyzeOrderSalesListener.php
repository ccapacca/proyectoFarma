<?php

namespace App\Listeners;

use App\Events\OrderCreated;
use App\Jobs\AnalyzeSalesWithAgentsJob;

class AnalyzeOrderSalesListener
{
    public function handle(OrderCreated $event): void
    {
        AnalyzeSalesWithAgentsJob::dispatch($event->order);
    }
}
