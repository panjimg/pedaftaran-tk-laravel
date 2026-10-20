<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('registration_batches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('academic_year_id')->constrained()->cascadeOnDelete();
            $table->string('batch_name', 100);
            $table->unsignedInteger('quota_tka')->default(0);
            $table->unsignedInteger('quota_tkb')->default(0);
            $table->unsignedBigInteger('form_fee');
            $table->unsignedBigInteger('re_registration_fee');
            $table->date('start_date');
            $table->date('end_date');
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
            $table->index(['academic_year_id', 'start_date', 'end_date']);
            $table->unique(['academic_year_id', 'batch_name']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registration_batches');
    }
};
