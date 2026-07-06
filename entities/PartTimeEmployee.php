<?php

require_once __DIR__ . "/Employee.php";

class PartTimeEmployee extends Employee
{
    private $working_hours;
    private $hourly_rate;

    public function __construct(
        $cid = "",
        $name = "",
        $age = "",
        $email = "",
        $contact = "",
        $alternative_number = "",
        $pan_number = "",
        $emp_id="",
        $department = "",
        $designation = "",
        $salary= 0,
        $bank_account_number = "",
        $working_hours = 0 ,
        $hourly_rate = 0
    ) {
        parent::__construct(
            $cid,
            $name,
            $age,
            $email,
            $contact,
            $alternative_number,
            $pan_number,
            $emp_id,
            $department,
            $designation,
            $salary,
            $bank_account_number
        );

        $this->working_hours = $working_hours;
        $this->hourly_rate = $hourly_rate;
    }

    public function setWorkingHours($_working_hours)
    {
        $this->working_hours = $_working_hours;
    }

    public function getWorkingHours()
    {
        return $this->working_hours;
    }

    public function setHourlyRate($_hourly_rate)
    {
        $this->hourly_rate = $_hourly_rate;
    }

    public function getHourlyRate()
    {
        return $this->hourly_rate;
    }

    public function calculateSalary()
    {
        $salary = $this->working_hours * $this->hourly_rate;
        $this->setSalary($salary);
    }

    public function displayPartTimeEmployee()
    {
        parent::displayEmployee();

        echo "Working Hours : " . $this->getWorkingHours() . "\n";
        echo "Hourly Rate   : " . $this->getHourlyRate() . "\n";
        echo "Salary        : " . $this->getSalary() . "\n";
    }
}



//$employee = new PartTimeEmployee();

/*
$employee->calculateSalary();
$employee->displayPartTimeEmployee();
*/

?>
