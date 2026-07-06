<?php

require_once "entities/Candidate.php";
require "configure/Database.php";

class CandidateManager
{
    private PDO $conn;
    private array $candidateList = [];

    public function __construct()
    {
        $db = new Database();
        $this->conn = $db->connect();

        $stmt = $this->conn->query("SELECT * FROM candidates");

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {

            $candidate = new Candidate(
                $row['cid'],
                $row['name'],
                $row['age'],
                $row['email'],
                $row['contact'],
                $row['alternative_number'],
                $row['pannumber']
            );

            $this->candidateList[$candidate->getCid()] = $candidate;
        }
    }

    private function isCidExists(string $cid): bool
    {
        return isset($this->candidateList[$cid]);
    }

    private function validate(string $prompt, string $pattern, string $error)
    {
        while (true) {

            $input = readline($prompt);

            if (preg_match($pattern, $input)) {
                return $input;
            }

            echo $error . PHP_EOL;
        }
    }

    public function createCandidate()
    {
        $cid = $this->validate("Enter Candidate ID: ","/^[A-Za-z0-9]+$/","Invalid Candidate ID");

        if ($this->isCidExists($cid)) {
            echo "Candidate ID Already Exists\n";
            return null;
        }
        $name = $this->validate("Enter Candidate Name: ","/^[a-zA-Z ]+$/","Invalid Name");
        $age = $this->validate("Enter Age: ","/^[0-9]{1,2}$/","Invalid Age");
        $email = $this->validate("Enter Email: ","/^[\w.-]+@[\w.-]+\.[A-Za-z]{2,}$/","Invalid Email");
        $contact = $this->validate("Enter Contact Number: ","/^[0-9]{10}$/","Invalid Contact Number");
        $alternativeNumber = $this->validate("Enter Alternative Number: ","/^[0-9]{10}$/","Invalid Alternative Number");
        $panNumber = $this->validate("Enter PAN Number: ","/^[A-Z]{5}[0-9]{4}[A-Z]{1}$/i","Invalid PAN Number");

        return new Candidate(
            $cid,
            $name,
            $age,
            $email,
            $contact,
            $alternativeNumber,
            $panNumber
        );
    }

    private function insertCandidate(Candidate $candidate): void
    {
        $sql = "INSERT INTO candidates
                (cid, name, age, email, contact, alternative_number, pannumber)
                VALUES
                (:cid, :name, :age, :email, :contact, :alternative_number, :pannumber)";

        $stmt = $this->conn->prepare($sql);

        $stmt->execute([
            ':cid' => $candidate->getCid(),
            ':name' => $candidate->getName(),
            ':age' => $candidate->getAge(),
            ':email' => $candidate->getEmail(),
            ':contact' => $candidate->getContact(),
            ':alternative_number' => $candidate->getAlternativeNumber(),
            ':pannumber' => $candidate->getPanNumber()
        ]);
    }

    private function updateCandidateInDB(Candidate $candidate): void
    {
        $sql = "UPDATE candidates SET
                    name = :name,
                    age = :age,
                    email = :email,
                    contact = :contact,
                    alternative_number = :alternative_number,
                    pannumber = :pannumber
                WHERE cid = :cid";

        $stmt = $this->conn->prepare($sql);

        $stmt->execute([
            ':cid' => $candidate->getCid(),
            ':name' => $candidate->getName(),
            ':age' => $candidate->getAge(),
            ':email' => $candidate->getEmail(),
            ':contact' => $candidate->getContact(),
            ':alternative_number' => $candidate->getAlternativeNumber(),
            ':pannumber' => $candidate->getPanNumber()
        ]);
    }

    private function deleteCandidateFromDB(string $cid): void
    {
        $stmt = $this->conn->prepare(
            "DELETE FROM candidates WHERE cid = :cid"
        );

        $stmt->execute([
            ':cid' => $cid
        ]);
    }

    public function addEmployee()
    {
        $candidate = $this->createCandidate();

        if ($candidate === null) {
            return;
        }

        $this->insertCandidate($candidate);

        $this->candidateList[$candidate->getCid()] = $candidate;

        echo "Candidate Added Successfully\n";
    }

    public function searchCandidate()
    {
        $cid = readline("Enter Candidate ID: ");

        if (!isset($this->candidateList[$cid])) {
            echo "Candidate Not Found\n";
            return;
        }

        $this->displayCandidateDetails(
            $this->candidateList[$cid]
        );
    }

    public function updateCandidate()
    {
        $cid = readline("Enter Candidate ID: ");

        if (!isset($this->candidateList[$cid])) {
            echo "Candidate Not Found\n";
            return;
        }

        $candidate = $this->candidateList[$cid];

        $candidate->setName(readline("Enter New Name: "));
        $candidate->setAge((int) readline("Enter New Age: "));
        $candidate->setEmail(readline("Enter New Email: "));
        $candidate->setContact(readline("Enter New Contact: "));
        $candidate->setAlternativeNumber(
            readline("Enter New Alternative Number: ")
        );
        $candidate->setPanNumber(
            readline("Enter New PAN Number: ")
        );

        $this->updateCandidateInDB($candidate);

        echo "Candidate Updated Successfully\n";
    }

    public function deleteCandidate()
    {
        $cid = readline("Enter Candidate ID: ");

        if (!isset($this->candidateList[$cid])) {
            echo "Candidate Not Found\n";
            return;
        }

        $this->deleteCandidateFromDB($cid);

        unset($this->candidateList[$cid]);

        echo "Candidate Deleted Successfully\n";
    }

    public function displayCandidates()
    {
        if (empty($this->candidateList)) {
            echo "No Candidates Found\n";
            return;
        }

        foreach ($this->candidateList as $candidate) {
            $this->displayCandidateDetails($candidate);
            echo "---------------------------\n";
        }
    }

    private function displayCandidateDetails(Candidate $candidate): void
    {
        echo "Candidate ID : " . $candidate->getCid() . PHP_EOL;
        echo "Name         : " . $candidate->getName() . PHP_EOL;
        echo "Age          : " . $candidate->getAge() . PHP_EOL;
        echo "Email        : " . $candidate->getEmail() . PHP_EOL;
        echo "Contact      : " . $candidate->getContact() . PHP_EOL;
        echo "Alt Number   : " . $candidate->getAlternativeNumber() . PHP_EOL;
        echo "PAN Number   : " . $candidate->getPanNumber() . PHP_EOL;
    }

    public function run()
    {
        while (true) {

            echo "\n1. Add Candidate";
            echo "\n2. Search Candidate";
            echo "\n3. Update Candidate";
            echo "\n4. Delete Candidate";
            echo "\n5. Display Candidates";
            echo "\n6. Exit\n";

            $choice = readline("Enter Choice: ");

            switch ($choice) {

                case 1:
                    $this->addEmployee();
                    break;

                case 2:
                    $this->searchCandidate();
                    break;

                case 3:
                    $this->updateCandidate();
                    break;

                case 4:
                    $this->deleteCandidate();
                    break;

                case 5:
                    $this->displayCandidates();
                    break;

                case 6:
                    exit("Thank You...\n");

                default:
                    echo "Invalid Choice\n";
            }
        }
    }
}

$manager = new CandidateManager();
$manager->run();

?>