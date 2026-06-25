<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prescriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('doctor_name');
            $table->string('doctor_license', 100)->nullable();
            $table->date('prescription_date');
            $table->text('medications');
            $table->text('dosage')->nullable();
            $table->string('prescription_image_url', 500)->nullable();
            $table->enum('status', ['pendiente', 'validada', 'rechazada'])->default('pendiente');
            $table->text('validation_notes')->nullable();
            $table->unsignedBigInteger('validated_by')->nullable();
            $table->timestamp('validated_at')->nullable();
            $table->timestamps();
            $table->foreign('validated_by')->references('id')->on('users')->nullOnDelete();
            $table->index('status');
            $table->index('user_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prescriptions');
    }
};
