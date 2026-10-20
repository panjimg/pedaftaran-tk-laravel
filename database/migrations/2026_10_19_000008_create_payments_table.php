<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('registration_id')->constrained()->cascadeOnDelete();
            $table->enum('transaction_type', ['FORM_FEE', 'RE_REGISTRATION']);
            $table->string('order_id', 64)->unique();
            $table->unsignedBigInteger('amount');
            $table->string('payment_method', 50)->nullable();
            $table->string('payment_status', 30)->default('PENDING')->index();
            $table->string('snap_token', 100)->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->json('gateway_payload')->nullable();
            $table->timestamps();
            $table->index(['registration_id', 'transaction_type', 'payment_status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
