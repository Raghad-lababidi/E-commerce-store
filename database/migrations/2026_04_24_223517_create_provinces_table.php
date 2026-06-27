<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('provinces', function (Blueprint $table) {
        $table->increments('province_id');
        $table->string('province_name', 50);
        $table->timestamps();
    });

    // ربطه بـ personal_information
        Schema::table('personal_information', function (Blueprint $table) {
        $table->unsignedInteger('province_id')->nullable()->after('address');
        $table->foreign('province_id')
             ->references('province_id')->on('provinces')->nullOnDelete();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('provinces');
    }
};
