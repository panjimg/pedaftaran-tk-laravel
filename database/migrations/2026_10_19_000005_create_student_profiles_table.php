<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('registration_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('full_name', 150);
            $table->string('nickname', 80)->nullable();
            $table->string('gender', 20);
            $table->string('birth_place', 100)->nullable();
            $table->date('birth_date');
            $table->unsignedTinyInteger('child_number')->nullable();
            $table->string('religion', 30)->nullable();
            $table->timestamps();
            $table->index('birth_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_profiles');
    }
};
