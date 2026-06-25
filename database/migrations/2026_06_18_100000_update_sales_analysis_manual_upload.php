<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Drop FK + unique constraint before making order_id nullable
        $this->dropForeignIfExists('sales_analysis', 'order_id');
        $this->dropUniqueIfExists('sales_analysis', 'order_id');

        Schema::table('sales_analysis', function (Blueprint $table) {
            $table->unsignedBigInteger('order_id')->nullable()->change();
            $table->string('source', 30)->default('auto_order')->after('order_id');
            $table->string('original_filename', 255)->nullable()->after('source');
            $table->string('file_path', 500)->nullable()->after('original_filename');
        });
    }

    public function down(): void
    {
        Schema::table('sales_analysis', function (Blueprint $table) {
            $table->dropColumn(['source', 'original_filename', 'file_path']);
            $table->unsignedBigInteger('order_id')->nullable(false)->change();
            $table->unique('order_id');
        });
    }

    private function dropForeignIfExists(string $table, string $column): void
    {
        try {
            Schema::table($table, function (Blueprint $t) use ($column) {
                $t->dropForeign([$column]);
            });
        } catch (\Throwable) {}
    }

    private function dropUniqueIfExists(string $table, string $column): void
    {
        try {
            Schema::table($table, function (Blueprint $t) use ($column) {
                $t->dropUnique([$column]);
            });
        } catch (\Throwable) {}
    }
};
