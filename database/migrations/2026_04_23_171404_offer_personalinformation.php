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
        Schema::create('offer_personalinformation', function (Blueprint $table) {
        $table->increments('id');
        $table->unsignedInteger('offer_id')->nullable();
        $table->unsignedInteger('personal_id')->nullable();
        $table->timestamps();

        $table->foreign('offer_id')
          ->references('offer_id')->on('offers')->cascadeOnDelete();
        $table->foreign('personal_id')
          ->references('personal_id')->on('personal_information')->cascadeOnDelete();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
