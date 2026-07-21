<?php

require_once __DIR__ . "/Candidate.php";

class Employee extends Candidate
{
    private $employee_id;
    private $employee_type;
    private $department;
    private $designation;
    private $salary;
    private $working_hours;
    private $hourly_rate;
    private $bank_account_number;

    public function __construct(
        $cid = "",
        $name = "",
        $age = "",
        $email = "",
        $contact = "",
        $alternative_number = "",
        $pan_number = "",
        $emp_id = "",
        $employee_type = "",
        $department = "",
        $designation = "",
        $salary = 0,
        $working_hours = 0,
        $hourly_rate = 0,
        $bank_account_number = ""
    ) {

        parent::__construct(
            $cid,
            $name,
            $age,
            $email,
            $contact,
            $alternative_number,
            $pan_number
        );

        $this->employee_id = $emp_id;
        $this->employee_type = $employee_type;
        $this->department = $department;
        $this->designation = $designation;
        $this->salary = $salary;
        $this->working_hours = $working_hours;
        $this->hourly_rate = $hourly_rate;
        $this->bank_account_number = $bank_account_number;
    }

    /* ==========================
            SETTERS
    =========================== */

    public function setEmpId($_emp_id)
    {
        $this->employee_id = $_emp_id;
    }

    public function setEmployeeType($_employee_type)
    {
        $this->employee_type = $_employee_type;
    }

    public function setEmpDepartment($_department)
    {
        $this->department = $_department;
    }

    public function setEmpDesignation($_designation)
    {
        $this->designation = $_designation;
    }

    public function setSalary($_salary)
    {
        $this->salary = $_salary;
    }

    public function setWorkingHours($_working_hours)
    {
        $this->working_hours = $_working_hours;
    }

    public function setHourlyRate($_hourly_rate)
    {
        $this->hourly_rate = $_hourly_rate;
    }

    public function setBankAccountNumber($_bank_account_number)
    {
        $this->bank_account_number = $_bank_account_number;
    }

    /* ==========================
            GETTERS
    =========================== */

    public function getEmpId()
    {
        return $this->employee_id;
    }

    public function getEmployeeType()
    {
        return $this->employee_type;
    }

    public function getDepartment()
    {
        return $this->department;
    }

    public function getDesignation()
    {
        return $this->designation;
    }

    public function getSalary()
    {
        return $this->salary;
    }

    public function getWorkingHours()
    {
        return $this->working_hours;
    }

    public function getHourlyRate()
    {
        return $this->hourly_rate;
    }

    public function getBankAccountNumber()
    {
        return $this->bank_account_number;
    }

    /* ==========================
       CALCULATE PART-TIME SALARY
    =========================== */

    public function calculateSalary()
    {
        if (
            strtolower($this->employee_type) == "parttime" ||
            strtolower($this->employee_type) == "part_time"
        ) {
            $this->salary = $this->working_hours * $this->hourly_rate;
        }
    }

    /* ==========================
            DISPLAY
    =========================== */

    public function displayEmployee()
    {
        echo "Candidate ID : " . $this->getCid() . "<br>";
        echo "Name : " . $this->getName() . "<br>";
        echo "Age : " . $this->getAge() . "<br>";
        echo "Email : " . $this->getEmail() . "<br>";
        echo "Contact : " . $this->getContact() . "<br>";
        echo "Alternative Number : " . $this->getAlternativeNumber() . "<br>";
        echo "PAN Number : " . $this->getPanNumber() . "<br>";

        echo "Employee ID : " . $this->getEmpId() . "<br>";
        echo "Employee Type : " . $this->getEmployeeType() . "<br>";
        echo "Department : " . $this->getDepartment() . "<br>";
        echo "Designation : " . $this->getDesignation() . "<br>";
        echo "Working Hours : " . $this->getWorkingHours() . "<br>";
        echo "Hourly Rate : " . $this->getHourlyRate() . "<br>";
        echo "Salary : " . $this->getSalary() . "<br>";
        echo "Bank Account Number : " . $this->getBankAccountNumber() . "<br>";
    }

    /* ==========================
            ARRAY
    =========================== */

    public function toArray()
    {
        return [
            "cid" => $this->getCid(),
            "name" => $this->getName(),
            "age" => $this->getAge(),
            "email" => $this->getEmail(),
            "contact" => $this->getContact(),
            "alternative_number" => $this->getAlternativeNumber(),
            "pan_number" => $this->getPanNumber(),

            "employee_id" => $this->getEmpId(),
            "employee_type" => $this->getEmployeeType(),
            "department" => $this->getDepartment(),
            "designation" => $this->getDesignation(),
            "working_hours" => $this->getWorkingHours(),
            "hourly_rate" => $this->getHourlyRate(),
            "salary" => $this->getSalary(),
            "bank_account_number" => $this->getBankAccountNumber()
        ];
    }
}