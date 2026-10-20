<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('parent_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('registration_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('father_name', 150)->nullable();
            $table->string('father_phone', 30)->nullable();
            $table->string('father_occupation', 100)->nullable();
            $table->string('mother_name', 150)->nullable();
            $table->string('mother_phone', 30)->nullable();
            $table->string('mother_occupation', 100)->nullable();
            $table->text('address');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('parent_profiles');
    }
};
