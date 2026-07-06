<?php

trait ValidationTrait
{
    public function validateEmail($email)
    {
        return filter_var($email, FILTER_VALIDATE_EMAIL);
    }

    public function validatePhone($phone)
    {
        return preg_match('/^[6-9][0-9]{9}$/', $phone);
    }

    public function validateAge($age)
    {
        return $age >= 18;
    }

    public function validateSalary($salary)
    {
        return $salary > 0;
    }
}