<?php

require_once "Models/CandidateModel.php";
require_once "entities/Candidate.php";
require_once "trait/ResponceTrait.php";

class CandidateController
{
    use ResponseTrait;
    private $candidateModel;

    public function __construct()
    {
        $this->candidateModel = new CandidateModel();
    }

    // GET
    public function index()
    {
        echo json_encode($this->candidateModel->getAllCandidates());
    }

    // GET BY ID
    public function show($id)
    {
        echo json_encode($this->candidateModel->getCandidateById($id));
    }

    // POST
    public function store()
    {
        $data = $_POST;

        $candidate = new Candidate();

        $candidate->setCid($data['cid']);
        $candidate->setName($data['name']);
        $candidate->setAge($data['age']);
        $candidate->setEmail($data['email']);
        $candidate->setContact($data['contact']);
        $candidate->setAlternativeNumber($data['alternative_number']);
        $candidate->setPanNumber($data['pannumber']);

        $result = $this->candidateModel->createCandidate($candidate);

        echo json_encode([
            "status"=>$result,
            "message"=>$result ?
            "Candidate Added Successfully" :
            "Candidate Insert Failed"
        ]);
    }

    // PUT
    public function update($id)
    {
        $data=json_decode(file_get_contents("php://input"),true);

        $candidate=new Candidate();

        $candidate->setCid($id);
        $candidate->setName($data['name']);
        $candidate->setAge($data['age']);
        $candidate->setEmail($data['email']);
        $candidate->setContact($data['contact']);
        $candidate->setAlternativeNumber($data['alternative_number']);
        $candidate->setPanNumber($data['pannumber']);

        $result=$this->candidateModel->updateCandidate($candidate);

        echo json_encode([
            "status"=>$result,
            "message"=>$result ?
            "Candidate Updated Successfully" :
            "Candidate Update Failed"
        ]);
    }



     public function softDelete($cid)
    {
        if ($this->candidateModel->softDeleteCandidate($cid)) {

            echo json_encode([
                "status" => true,
                "message" => "Candidate deleted successfully."
            ]);

        } else {

            echo json_encode([
                "status" => false,
                "message" => "Delete failed."
            ]);
        }
    }

    // DELETE
    public function destroy($id)
    {
        $result=$this->candidateModel->deleteCandidate($id);

        echo json_encode([
            "status"=>$result,
            "message"=>$result ?
            "Candidate Deleted Successfully" :
            "Candidate Delete Failed"
        ]);
    }
}