<?php

require_once "Onboarding.php";

class CandidateManager
{
    private string $file;
    private array $candidateList = [];

    public function __construct()
    {
        $this->file = __DIR__ . "/candidate.json";


        $json = file_get_contents($this->file);
        $data = json_decode($json, true);

        if (!is_array($data)) {
            $data = [];
        }

        foreach ($data as $row) {
            $candidate = new Candidate(
                $row['cid'],
                $row['name'],
                $row['age'],
                $row['email'],
                $row['contact'],
                $row['alternativeNumber'],
                $row['panNumber']
            );

            $this->candidateList[] = $candidate;
        }
        $this->candidateList[$candidate->getCid()] = $candidate;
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
        $cid = $this->validate(
            "Enter Candidate ID: ",
            "/^[A-Za-z0-9]+$/",
            "Invalid Candidate ID"
        );

        if ($this->isCidExists($cid)) {
            echo "Candidate ID Already Exists\n";
            return null;
        }

        $name = $this->validate(
            "Enter Candidate Name: ",
            "/^[a-zA-Z ]+$/",
            "Invalid Name"
        );

        $age = $this->validate(
            "Enter Age: ",
            "/^[0-9]{1,2}$/",
            "Invalid Age"
        );

        $email = $this->validate(
            "Enter Email: ",
            "/^[\w.-]+@[\w.-]+\.[A-Za-z]{2,}$/",
            "Invalid Email"
        );

        $contact = $this->validate(
            "Enter Contact Number: ",
            "/^[0-9]{10}$/",
            "Invalid Contact Number"
        );

        $alternative_number = $this->validate(
            "Enter Alternative Number: ",
            "/^[0-9]{10}$/",
            "Invalid Alternative Number"
        );

        $pan_number = $this->validate(
            "Enter PAN Number: ",
            "/^[A-Za-z]{5}[0-9]{4}[A-Za-z]$/",
            "Invalid PAN Number"
        );

        return new Candidate(
            $cid,
            $name,
            $age,
            $email,
            $contact,
            $alternative_number,
            $pan_number
        );
    }

    private function saveCandidates()
    {
        $data = [];

        foreach ($this->candidateList as $candidate) {

            $data[$candidate->getCid()] = [
                "cid" => $candidate->getCid(),
                "name" => $candidate->getName(),
                "age" => $candidate->getAge(),
                "email" => $candidate->getEmail(),
                "contact" => $candidate->getContact(),
                "alternativeNumber" => $candidate->getAlternativeNumber(),
                "panNumber" => $candidate->getPanNumber()
            ];
        }

        file_put_contents(
            $this->file,
            json_encode($data, JSON_PRETTY_PRINT)
        );
    }

    public function addEmployee()
    {
        $candidate = $this->createCandidate();

        if ($candidate == null) {
            return;
        }

        $this->candidateList[$candidate->getCid()] = $candidate;

        $this->saveCandidates();

        echo "Candidate Added Successfully\n";
    }

    public function searchCandidate()
    {
        $cid = readline("Enter Candidate ID: ");

        if (!isset($this->candidateList[$cid])) {
            echo "Candidate Not Found\n";
            return;
        }

        $candidate = $this->candidateList[$cid];

        $this->searchingcandidate($candidate);
    }

    public function updateCandidate()
    {
        $cid = readline("Enter Candidate ID: ");

        if (!isset($this->candidateList[$cid])) {
            echo "Candidate Not Found\n";
            return;
        }

        $this->updateCandidateDetails($this->candidateList[$cid]);

        $this->saveCandidates();

        echo "Candidate Updated Successfully\n";
    }

    public function deleteCandidate()
    {
        $cid = readline("Enter Candidate ID: ");

        if (!isset($this->candidateList[$cid])) {
            echo "Candidate Not Found\n";
            return;
        }

        unset($this->candidateList[$cid]);

        $this->saveCandidates();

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
        }
    }

    private function searchingcandidate(Candidate $candidate): void
    {
        echo "Candidate ID : " . $candidate->getCid() . PHP_EOL;
        echo "Name         : " . $candidate->getName() . PHP_EOL;
        echo "Age          : " . $candidate->getAge() . PHP_EOL;
        echo "Email        : " . $candidate->getEmail() . PHP_EOL;
        echo "Contact      : " . $candidate->getContact() . PHP_EOL;
        echo "Alt Number   : " . $candidate->getAlternativeNumber() . PHP_EOL;
        echo "PAN Number   : " . $candidate->getPanNumber() . PHP_EOL;
    }

    private function updateCandidateDetails(Candidate $candidate): void
    {
        $candidate->setName(readline("Enter New Name: "));
        $candidate->setAge(readline("Enter New Age: "));
        $candidate->setEmail(readline("Enter New Email: "));
        $candidate->setContact(readline("Enter New Contact: "));
        $candidate->setAlternativeNumber(readline("Enter New Alternative Number: "));
        $candidate->setPanNumber(readline("Enter New PAN Number: "));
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
        echo "-------------------------" . PHP_EOL;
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
