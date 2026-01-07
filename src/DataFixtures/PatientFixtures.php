<?php

namespace App\DataFixtures;

use App\Entity\Patient;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class PatientFixtures extends Fixture
{
    private UserPasswordHasherInterface $passwordHasher;

    public function __construct(UserPasswordHasherInterface $passwordHasher)
    {
        $this->passwordHasher = $passwordHasher;
    }

    public function load(ObjectManager $manager): void
    {
        for ($i = 1; $i <= 10; $i++) {
            $patient = new Patient();
            $patient->setNom('Nom' . $i);
            $patient->setPrenom('Prenom' . $i);
            $patient->setLogin('login' . $i);
            
            // Hash the password
            $hashedPassword = $this->passwordHasher->hashPassword($patient, 'password' . $i);
            $patient->setPassword($hashedPassword);

            $manager->persist($patient);
        }

        $manager->flush();
    }
}
