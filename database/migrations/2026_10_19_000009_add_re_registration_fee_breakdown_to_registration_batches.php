
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('registration_batches', function (Blueprint $table) {
            $table->unsignedBigInteger('entrance_fee')->default(0);
            $table->unsignedBigInteger('uniform_fee')->default(0);
            $table->unsignedBigInteger('first_month_spp_fee')->default(0);
        });
    }

    public function down(): void
    {
        Schema::table('registration_batches', function (Blueprint $table) {
            $table->dropColumn([
                'entrance_fee',
                'uniform_fee',
                'first_month_spp_fee',
            ]);
        });
    }
};
