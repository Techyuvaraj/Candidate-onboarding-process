<?php

class Candidate
{
    private string $cid;
    private string $name;
    private int $age;
    private string $email;
    private string $contact;
    private string $alternative_number;
    private string $pan_number;
    private $CandidateDetails =[];

    public function __construct(
        $cid = "",
        $name = "",
        $age = "",
        $email = "",
        $contact = "",
        $alternative_number = "",
        $pan_number = ""
    ) {
        $this->cid = $cid;
        $this->name = $name;
        $this->age = (int) $age;
        $this->email = $email;
        $this->contact = $contact;
        $this->alternative_number = $alternative_number;
        $this->pan_number = $pan_number;
    }

    // Setters

    public function setCid(string $_cid)
    {
        $this->cid = $_cid;
    }

    public function setName(string  $_name)
    {
        $this->name = $_name;
    }

    public function setAge(int  $_age)
    {
        $this->age = $_age;
    }

    public function setEmail(string $_email)
    {
        $this->email = $_email;
    }

    public function setContact(string $_contact)
    {
        $this->contact = $_contact;
    }

    public function setAlternativeNumber(string $_alternative_number)
    {
        $this->alternative_number = $_alternative_number;
    }

    public function setPanNumber(string $_pan_number)
    {
        $this->pan_number = $_pan_number;
    }

    // Getters

    public function getCid()
    {
        return $this->cid;
    }

    public function getName()
    {
        return $this->name;
    }

    public function getAge()
    {
        return $this->age;
    }

    public function getEmail()
    {
        return $this->email;
    }

    public function getContact()
    {
        return $this->contact;
    }

    public function getAlternativeNumber()
    {
        return $this->alternative_number;
    }

    public function getPanNumber()
    {
        return $this->pan_number;
    }

    // Convert Object to Array
    public function toArray()
    {
        return [
            "cid" => $this->cid,
            "name" => $this->name,
            "age" => $this->age,
            "email" => $this->email,
            "contact" => $this->contact,
            "alternativeNumber" => $this->alternative_number,
            "panNumber" => $this->pan_number
        ];
    }
}

?>