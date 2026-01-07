<?php

namespace App\Service;

class DemandeIdGenerator
{
    public function generate(): string
    {
        $year = date('y');
        $patientId = 'P' . rand(100, 999);
        $randomNumber = rand(1000, 9999);
        
        return $year . '-' . $patientId . '-' . $randomNumber;
    }
}
