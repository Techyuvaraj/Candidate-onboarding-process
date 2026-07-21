<?php

require_once "configure/Database.php";
require_once "entities/Candidate.php";

class CandidateModel
{
    private $conn;

    public function __construct()
    {
        $db = new Database();
        $this->conn = $db->connect();
    }

    public function getAllCandidates()
    {
        $stmt = $this->conn->prepare("SELECT * FROM candidates");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getCandidateById($cid)
    {
        $stmt = $this->conn->prepare("SELECT * FROM candidates WHERE cid=:cid");
        $stmt->execute([
            ":cid"=>$cid
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function createCandidate(Candidate $candidate)
    {
        $query = "INSERT INTO candidates
        (
            cid,
            name,
            age,
            email,
            contact,
            alternative_number,
            pannumber
        )
        VALUES
        (
            :cid,
            :name,
            :age,
            :email,
            :contact,
            :alternative_number,
            :pannumber
        )";

        $stmt = $this->conn->prepare($query);

        return $stmt->execute([
            ":cid"=>$candidate->getCid(),
            ":name"=>$candidate->getName(),
            ":age"=>$candidate->getAge(),
            ":email"=>$candidate->getEmail(),
            ":contact"=>$candidate->getContact(),
            ":alternative_number"=>$candidate->getAlternativeNumber(),
            ":pannumber"=>$candidate->getPanNumber()
        ]);
    }

    public function updateCandidate(Candidate $candidate)
    {
        $query="UPDATE candidates SET
                name=:name,
                age=:age,
                email=:email,
                contact=:contact,
                alternative_number=:alternative_number,
                pannumber=:pannumber
                WHERE cid=:cid";

        $stmt=$this->conn->prepare($query);

        return $stmt->execute([
            ":cid"=>$candidate->getCid(),
            ":name"=>$candidate->getName(),
            ":age"=>$candidate->getAge(),
            ":email"=>$candidate->getEmail(),
            ":contact"=>$candidate->getContact(),
            ":alternative_number"=>$candidate->getAlternativeNumber(),
            ":pannumber"=>$candidate->getPanNumber()
        ]);
    }

     // Soft Delete
    public function softDeleteCandidate($cid)
    {
        $stmt = $this->conn->prepare("UPDATE candidates SET is_deleted = 1 WHERE cid=:cid");

        return $stmt->execute([":cid"=>$cid]);
    }

    public function deleteCandidate($cid)
    {
        $stmt=$this->conn->prepare("DELETE FROM candidates WHERE cid=:cid");

        return $stmt->execute([
            ":cid"=>$cid
        ]);
    }
}