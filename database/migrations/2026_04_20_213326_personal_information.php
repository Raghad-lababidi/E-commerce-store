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
        Schema::create('personal_information', function (Blueprint $table) {
        $table->increments('personal_id');
        $table->string('firstName', 50);
        $table->string('lastName', 50);
        $table->string('father', 50);
        $table->string('mother', 50)->nullable();
        $table->string('birthday', 50)->nullable();
        $table->string('gender', 50)->nullable();
        $table->integer('national_number');
        $table->string('phone', 50)->nullable();
        $table->string('email', 50)->nullable();
        $table->string('address', 50)->nullable();
        $table->string('upload_file')->nullable();
        $table->integer('salary')->nullable();
    $table->unsignedInteger('role_id')->nullable();
    $table->unsignedInteger('user_id')->nullable();
    $table->unsignedInteger('department_id')->nullable();
    $table->unsignedInteger('warehouse_id')->nullable();
    $table->unsignedInteger('stores_id')->nullable();
    $table->unsignedInteger('employee_status_id')->nullable();
    $table->unsignedInteger('customer_status_id')->nullable();
    $table->unsignedInteger('customer_type_id')->nullable();
    $table->timestamps();

    $table->foreign('role_id')->references('role_id')->on('roles')->nullOnDelete();
    $table->foreign('user_id')->references('user_id')->on('users')->cascadeOnDelete();
    $table->foreign('department_id')->references('department_id')->on('departments')->nullOnDelete();
    $table->foreign('employee_status_id')->references('employee_status_id')->on('employee_statuses')->nullOnDelete();
    $table->foreign('customer_status_id')->references('customer_status_id')->on('customer_statuses')->nullOnDelete();
    $table->foreign('customer_type_id')->references('customer_type_id')->on('customer_types')->nullOnDelete();


        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('personal_information');
    }
};
