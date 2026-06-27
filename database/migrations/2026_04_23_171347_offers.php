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
        Schema::create('offers', function (Blueprint $table) {
         $table->increments('offer_id');
        $table->string('offer_name', 50);
          $table->string('offer_details', 200)->nullable();
        $table->date('start_date')->nullable();
         $table->date('end_date')->nullable();
         $table->string('status', 50)->nullable();
        $table->timestamps();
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
