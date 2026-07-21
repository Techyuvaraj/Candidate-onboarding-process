<?php

require_once __DIR__ . "/../configure/Database.php";
require_once __DIR__ . "/../entities/Employee.php";

class EmployeeModel
{
    private $conn;

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->connect();
    }

    // Add Employee
    public function addEmployee(Employee $employee)
    {
        $sql = "INSERT INTO employees
        (
            employee_id,
            candidate_id,
            employee_type,
            department,
            designation,
            salary,
            working_hours,
            hourly_rate,
            bank_account
        )
        VALUES
        (
            :employee_id,
            :candidate_id,
            :employee_type,
            :department,
            :designation,
            :salary,
            :working_hours,
            :hourly_rate,
            :bank_account
        )";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ":employee_id" => $employee->getEmpId(),
            ":candidate_id" => $employee->getCid(),
            ":employee_type" => $employee->getEmployeeType(),
            ":department" => $employee->getDepartment(),
            ":designation" => $employee->getDesignation(),
            ":salary" => $employee->getSalary(),
            ":working_hours" => $employee->getWorkingHours(),
            ":hourly_rate" => $employee->getHourlyRate(),
            ":bank_account" => $employee->getBankAccountNumber()
        ]);
    }

    // Get All Employees
    public function getAllEmployees()
    {
        $stmt = $this->conn->prepare("SELECT * FROM employees");
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get Employee By Id
    public function getEmployeeById($employee_id)
    {
        $stmt = $this->conn->prepare(
            "SELECT * FROM employees WHERE employee_id = :employee_id"
        );

        $stmt->execute([
            ":employee_id" => $employee_id
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Update Employee
    public function updateEmployee(Employee $employee)
    {
        $sql = "UPDATE employees SET
                employee_type = :employee_type,
                department = :department,
                designation = :designation,
                salary = :salary,
                working_hours = :working_hours,
                hourly_rate = :hourly_rate,
                bank_account = :bank_account
                WHERE employee_id = :employee_id";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ":employee_type" => $employee->getEmployeeType(),
            ":department" => $employee->getDepartment(),
            ":designation" => $employee->getDesignation(),
            ":salary" => $employee->getSalary(),
            ":working_hours" => $employee->getWorkingHours(),
            ":hourly_rate" => $employee->getHourlyRate(),
            ":bank_account" => $employee->getBankAccountNumber(),
            ":employee_id" => $employee->getEmpId()
        ]);
    }

     public function softDeleteEmployee($_employee_id)
    {
        $stmt = $this->conn->prepare("UPDATE employees SET is_deleted = 1 WHERE employee_id = :employee_id");

        return $stmt->execute([":employee_id" => $_employee_id]);
    }

    // Delete Employee
    public function deleteEmployee($employee_id)
    {
        $stmt = $this->conn->prepare(
            "DELETE FROM employees WHERE employee_id = :employee_id"
        );

        return $stmt->execute([
            ":employee_id" => $employee_id
        ]);
    }
}