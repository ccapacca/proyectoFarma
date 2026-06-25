<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('sales_analysis', function (Blueprint $table) {
            if (!Schema::hasColumn('sales_analysis', 'resultado_json')) {
                $table->json('resultado_json')->nullable()->after('order_id');
            }
            if (!Schema::hasColumn('sales_analysis', 'extraccion_json')) {
                $table->json('extraccion_json')->nullable()->after('resultado_json');
            }
            if (!Schema::hasColumn('sales_analysis', 'analisis_json')) {
                $table->json('analisis_json')->nullable()->after('extraccion_json');
            }
            if (!Schema::hasColumn('sales_analysis', 'insights_json')) {
                $table->json('insights_json')->nullable()->after('analisis_json');
            }
        });
    }

    public function down(): void
    {
        Schema::table('sales_analysis', function (Blueprint $table) {
            $table->dropColumn(['resultado_json', 'extraccion_json', 'analisis_json', 'insights_json']);
        });
    }
};
