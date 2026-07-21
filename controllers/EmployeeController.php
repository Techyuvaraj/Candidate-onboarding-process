<?php

require_once __DIR__ . "/../Models/EmployeeModel.php";
require_once __DIR__ . "/../entities/Employee.php";
//require_once __DIR__."/../trait/responceTrait.pjp";

class EmployeeController
{
    //use ResponseTrait;
    private $employeeModel;

    public function __construct()
    {
        $this->employeeModel = new EmployeeModel();
    }

    // POST
    public function createEmployee($data)
    {
        $employee = new Employee();

        $employee->setEmpId($data['employee_id']);
        $employee->setCid($data['candidate_id']);
        $employee->setEmployeeType($data['employee_type']);
        $employee->setEmpDepartment($data['department']);
        $employee->setEmpDesignation($data['designation']);
        $employee->setSalary($data['salary']);
        $employee->setWorkingHours($data['working_hours']);
        $employee->setHourlyRate($data['hourly_rate']);
        $employee->setBankAccountNumber($data['bank_account']);

        if ($employee->getEmployeeType() == "Part Time") {
            $employee->calculateSalary();
        }

        if ($this->employeeModel->addEmployee($employee)) {
            echo json_encode([
                "message" => "Employee Added Successfully"
            ]);
        } else {
            echo json_encode([
                "message" => "Failed to Add Employee"
            ]);
        }
    }

    // GET ALL
    public function egetEmployes()
    {
        echo json_encode($this->employeeModel->getAllEmployees());
    }

    // GET ONE
    public function getEmployee($employee_id)
    {
        echo json_encode($this->employeeModel->getEmployeeById($employee_id));
    }

    // PUT
    public function updateEmployee($employee_id, $data)
    {
        $employee = new Employee();

        $employee->setEmpId($employee_id);
        $employee->setEmployeeType($data['employee_type']);
        $employee->setEmpDepartment($data['department']);
        $employee->setEmpDesignation($data['designation']);
        $employee->setSalary($data['salary']);
        $employee->setWorkingHours($data['working_hours']);
        $employee->setHourlyRate($data['hourly_rate']);
        $employee->setBankAccountNumber($data['bank_account_number']);

        if ($employee->getEmployeeType() == "Part Time") {
            $employee->calculateSalary();
        }

        if ($this->employeeModel->updateEmployee($employee)) {
            echo json_encode([
                "message" => "Employee Updated Successfully"
            ]);
        } else {
            echo json_encode([
                "message" => "Update Failed"
            ]);
        }
    }

    // SOFT DELETE
    public function softDelete($_employee_id)
    {
        if ($this->employeeModel->softDeleteEmployee($_employee_id)) {

            echo json_encode([
                "status" => true,
                "message" => "Employee deleted successfully."
            ]);

        } else {

            echo json_encode([
                "status" => false,
                "message" => "Delete failed."
            ]);
        }
    }

    // DELETE
    public function deleteEmployee($employee_id)
    {
        if ($this->employeeModel->deleteEmployee($employee_id)) {
            echo json_encode([
                "message" => "Employee Deleted Successfully"
            ]);
        } else {
            echo json_encode([
                "message" => "Delete Failed"
            ]);
        }
    }
}