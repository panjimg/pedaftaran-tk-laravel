<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('registration_batches', function (Blueprint $table) {
            $table->unsignedBigInteger('book_fee')->default(0)->after('uniform_fee');
        });
    }

    public function down(): void
    {
        Schema::table('registration_batches', function (Blueprint $table) {
            $table->dropColumn('book_fee');
        });
    }
};
