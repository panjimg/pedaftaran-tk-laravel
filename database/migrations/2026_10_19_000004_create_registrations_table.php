<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('registrations', function (Blueprint $table) {
            $table->id();
            $table->string('registration_number', 32)->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('batch_id')->constrained('registration_batches')->restrictOnDelete();
            $table->enum('target_class', ['TK-A', 'TK-B']);
            $table->enum('status', [
                'PENDING_PAYMENT', 'PAID_FORM', 'SUBMITTED', 'VERIFIED',
                'REVISION_REQUIRED', 'ACCEPTED', 'REJECTED', 'OFFICIAL_STUDENT',
            ])->default('PENDING_PAYMENT')->index();
            $table->string('uniform_size', 10)->nullable();
            $table->string('nis', 30)->nullable()->unique();
            $table->text('admin_notes')->nullable();
            $table->timestamps();
            $table->index(['batch_id', 'target_class', 'status']);
            $table->unique(['user_id', 'batch_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registrations');
    }
};
