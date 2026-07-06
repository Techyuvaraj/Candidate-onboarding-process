<?php

trait ResponseTrait
{
    public function success($message, $data = [])
    {
        echo json_encode([
            "status" => true,
            "message" => $message,
            "data" => $data
        ]);
    }

    public function error($message)
    {
        echo json_encode([
            "status" => false,
            "message" => $message
        ]);
    }
}