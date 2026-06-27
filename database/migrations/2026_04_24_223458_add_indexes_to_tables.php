<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('personal_information', function (Blueprint $table) {
            $table->index('firstName',            'idx_firstName');
            $table->index('lastName',             'idx_lastName');
            $table->index('department_id',        'idx_dept_id');
            $table->index('employee_status_id',   'idx_emp_status');
        });

        

    }

    public function down(): void
    {
        Schema::table('personal_information', function (Blueprint $table) {
            $table->dropIndex('idx_firstName');
            $table->dropIndex('idx_lastName');
            $table->dropIndex('idx_dept_id');
            $table->dropIndex('idx_emp_status');
        });
    }
};