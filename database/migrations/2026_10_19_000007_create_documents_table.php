<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('registration_id')->constrained()->cascadeOnDelete();
            $table->enum('file_type', ['birth_certificate', 'family_card', 'photo']);
            $table->string('file_path');
            $table->enum('status', ['PENDING', 'VERIFIED', 'REVISION_REQUIRED'])->default('PENDING');
            $table->timestamps();
            $table->unique(['registration_id', 'file_type']);
            $table->index(['registration_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
