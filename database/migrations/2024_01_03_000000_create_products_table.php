<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('sku', 100)->unique();
            $table->foreignId('category_id')->constrained()->onDelete('restrict');
            $table->text('description')->nullable();
            $table->string('composition', 500)->nullable();
            $table->text('side_effects')->nullable();
            $table->text('interactions')->nullable();
            $table->string('dosage')->nullable();
            $table->boolean('requires_prescription')->default(false);
            $table->decimal('price', 10, 2);
            $table->integer('stock_quantity')->default(0);
            $table->decimal('rating', 3, 2)->default(0);
            $table->string('image_url', 500)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->index('requires_prescription');
            $table->index('stock_quantity');
            $table->index('is_active');
        });

        // SQLite (used in tests) does not support FULLTEXT indexes
        if (DB::connection()->getDriverName() !== 'sqlite') {
            Schema::table('products', function (Blueprint $table) {
                $table->fullText(['name', 'composition', 'description']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
