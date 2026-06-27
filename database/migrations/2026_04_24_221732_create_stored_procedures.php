<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Stored Procedure للموظفين
        DB::unprepared('

        DROP PROCEDURE IF EXISTS GetEmployeeDetails;

CREATE PROCEDURE GetEmployeeDetails(IN p_id INT)
BEGIN
    SELECT
        pi.personal_id,
        pi.firstName,
        pi.lastName,
        pi.father,
        pi.mother,
        pi.birthday,
        pi.gender,
        pi.national_number,
        pi.phone,
        pi.email,
        pi.address,
        pi.upload_file,
        pi.salary,
        d.department_name,
        r.type        AS role_type,
        es.status     AS employee_status,
        p.province_name
    FROM personal_information pi
    LEFT JOIN departments       d  ON pi.department_id      = d.department_id
    LEFT JOIN roles             r  ON pi.role_id            = r.role_id
    LEFT JOIN employee_statuses es ON pi.employee_status_id = es.employee_status_id
    LEFT JOIN provinces         p  ON pi.province_id        = p.province_id
    WHERE pi.personal_id = p_id
    AND pi.employee_status_id IS NOT NULL;
END

        ');


         // Stored Procedure للزبائن
        DB::unprepared('
           DROP PROCEDURE IF EXISTS GetCustomerDetails;

CREATE PROCEDURE GetCustomerDetails(IN p_id INT)
BEGIN
    SELECT
        pi.personal_id,
        pi.firstName,
        pi.lastName,
        pi.father,
        pi.mother,
        pi.birthday,
        pi.gender,
        pi.national_number,
        pi.phone,
        pi.email,
        pi.address,
        pi.upload_file,
        ct.type        AS customer_type,
        cs.status      AS customer_status,
        emp.firstName  AS emp_first,
        emp.lastName   AS emp_last,
        p.province_name
    FROM personal_information pi
    LEFT JOIN customer_types             ct  ON pi.customer_type_id  = ct.customer_type_id
    LEFT JOIN customer_statuses          cs  ON pi.customer_status_id= cs.customer_status_id
    LEFT JOIN personal_information       emp ON pi.user_id           = emp.personal_id
    LEFT JOIN provinces                  p   ON pi.province_id       = p.province_id
    WHERE pi.personal_id = p_id
    AND pi.customer_type_id IS NOT NULL;
END
        ');


    }

    public function down(): void
    {
        DB::unprepared('DROP PROCEDURE IF EXISTS GetEmployeeDetails');
        DB::unprepared('DROP PROCEDURE IF EXISTS GetCustomerDetails');
    }
};
