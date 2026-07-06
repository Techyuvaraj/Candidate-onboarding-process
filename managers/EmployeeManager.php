<?php
/*
require_once "entities/Candidate.php";
require_once "entities/Employee.php";
require_once "entities/PartTimeEmployee.php";
require_once "configure/Database.php";

require_once "Models/EmployeeModel.php";
//require_once "trait/ValidationTrait.php";
*/

class EmployeeManager
{
    //use ValidationTrait;

    private $model;

    private PDO $conn;

    public function __construct()
    {
        $db = new Database();
        $this->conn = $db->connect();
    }

    public function addEmployee()
    {
        $type = readline("1.Full Time  2.Part Time : ");

        $empType = ($type == 2) ? "parttime" : "fulltime";

        $empId = readline("Employee ID : ");
        $cid = readline("Candidate ID : ");
        $department = readline("Department : ");
        $designation = readline("Designation : ");
        $bankAccount = readline("Bank Account : ");

        if ($empType == "parttime") {

            $workingHours = readline("Working Hours : ");
            $hourlyRate = readline("Hourly Rate : ");

            $salary = $workingHours * $hourlyRate;

            $stmt = $this->conn->prepare(
                "INSERT INTO employees
                (employee_id,candidate_id,employee_type,department,
                 designation,salary,working_hours,
                 hourly_rate,bank_account)
                VALUES
                (:employee_id,:candidate_id,:employee_type,:department,
                 :designation,:salary,:working_hours,
                 :hourly_rate,:bank_account)"
            );

            $stmt->execute([
                ':employee_id' => $empId,
                ':candidate_id' => $cid,
                ':employee_type' => $empType,
                ':department' => $department,
                ':designation' => $designation,
                ':salary' => $salary,
                ':working_hours' => $workingHours,
                ':hourly_rate' => $hourlyRate,
                ':bank_account' => $bankAccount
            ]);
        }
        else {

            $salary = readline("Salary : ");

            $stmt = $this->conn->prepare(
                "INSERT INTO employees
                (employee_id,candidate_id,employee_type,department,
                 designation,salary,bank_account)
                VALUES
                (:employee_id,:candidate_id,:employee_type,:department,
                 :designation,:salary,:bank_account)"
            );

            $stmt->execute([
                ':employee_id' => $empId,
                ':candidate_id' => $cid,
                ':employee_type' => $empType,
                ':department' => $department,
                ':designation' => $designation,
                ':salary' => $salary,
                ':bank_account' => $bankAccount
            ]);
        }

        echo "Employee Added Successfully\n";
    }

    public function searchEmployee()
    {
        $empId = readline("Enter Employee ID : ");

        $stmt = $this->conn->prepare(
            "SELECT * FROM employees
             WHERE employee_id = :employee_id"
        );

        $stmt->execute([
            ':employee_id' => $empId
        ]);

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            echo "Employee Not Found\n";
            return;
        }

        print_r($row);
    }

    public function updateEmployee()
    {
        $empId = readline("Enter Employee ID : ");

        $stmt = $this->conn->prepare(
            "SELECT * FROM employees
             WHERE emp_id = :emp_id"
        );

        $stmt->execute([
            ':emp_id' => $empId
        ]);

        $employee = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$employee) {
            echo "Employee Not Found\n";
            return;
        }

        $department = readline("Department : ");
        $designation = readline("Designation : ");
        $bankAccount = readline("Bank Account : ");

        if ($employee['employee_type'] == "parttime") {

            $workingHours = readline("Working Hours : ");
            $hourlyRate = readline("Hourly Rate : ");

            $salary = $workingHours * $hourlyRate;

            $update = $this->conn->prepare(
                "UPDATE employees SET
                    department=:department,
                    designation=:designation,
                    salary=:salary,
                    working_hours=:working_hours,
                    hourly_rate=:hourly_rate,
                    bank_account=:bank_account
                 WHERE emp_id=:emp_id"
            );

            $update->execute([
                ':department' => $department,
                ':designation' => $designation,
                ':salary' => $salary,
                ':working_hours' => $workingHours,
                ':hourly_rate' => $hourlyRate,
                ':bank_account' => $bankAccount,
                ':emp_id' => $empId
            ]);
        }
        else {

            $salary = readline("Salary : ");

            $update = $this->conn->prepare(
                "UPDATE employees SET
                    department=:department,
                    designation=:designation,
                    salary=:salary,
                    bank_account=:bank_account
                 WHERE emp_id=:emp_id"
            );

            $update->execute([
                ':department' => $department,
                ':designation' => $designation,
                ':salary' => $salary,
                ':bank_account' => $bankAccount,
                ':emp_id' => $empId
            ]);
        }

        echo "Employee Updated Successfully\n";
    }

    public function deleteEmployee()
    {
        $empId = readline("Enter Employee ID : ");

        $stmt = $this->conn->prepare(
            "DELETE FROM employees
             WHERE emp_id = :emp_id"
        );

        $stmt->execute([
            ':emp_id' => $empId
        ]);

        echo "Employee Deleted Successfully\n";
    }

    public function displayEmployees()
    {
        $stmt = $this->conn->query(
            "SELECT * FROM employees"
        );

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {

            echo "\n-----------------------------\n";
            echo "Employee ID : " . $row['emp_id'] . "\n";
            echo "Candidate ID: " . $row['cid'] . "\n";
            echo "Type        : " . $row['employee_type'] . "\n";
            echo "Department  : " . $row['department'] . "\n";
            echo "Designation : " . $row['designation'] . "\n";
            echo "Salary      : " . $row['salary'] . "\n";

            if ($row['employee_type'] == "parttime") {

                echo "Working Hrs : "
                    . $row['working_hours'] . "\n";

                echo "Hourly Rate : "
                    . $row['hourly_rate'] . "\n";
            }

            echo "Bank Account: "
                . $row['bank_account'] . "\n";
        }
    }

    public function run()
    {
        while (true) {

            echo "\n1.Add Employee";
            echo "\n2.Search Employee";
            echo "\n3.Update Employee";
            echo "\n4.Delete Employee";
            echo "\n5.Display Employees";
            echo "\n6.Exit\n";

            $choice = readline("Enter Choice : ");

            switch ($choice) {

                case 1:
                    $this->addEmployee();
                    break;

                case 2:
                    $this->searchEmployee();
                    break;

                case 3:
                    $this->updateEmployee();
                    break;

                case 4:
                    $this->deleteEmployee();
                    break;

                case 5:
                    $this->displayEmployees();
                    break;

                case 6:
                    exit("Thank You...\n");

                default:
                    echo "Invalid Choice\n";
            }
        }
    }
}

/*
$manager = new EmployeeManager();
$manager->run();
*/
?>