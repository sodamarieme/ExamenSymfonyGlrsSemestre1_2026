<?php

namespace App\Service;

use App\Entity\Patient;
use App\Repository\PatientRepository;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

/**
 * Service de gestion des patients
 */
class PatientService
{
    public function __construct(
        private PatientRepository $patientRepository,
        private UserPasswordHasherInterface $passwordHasher
    ) {
    }

    /**
     * Crée un nouveau patient (inscription)
     */
    public function creerPatient(
        string $nom,
        string $prenom,
        string $adresse,
        string $telephone,
        string $login,
        string $plainPassword
    ): Patient {
        $patient = new Patient();
        $patient->setNom($nom);
        $patient->setPrenom($prenom);
        $patient->setAdresse($adresse);
        $patient->setTelephone($telephone);
        $patient->setLogin($login);

        $hashedPassword = $this->passwordHasher->hashPassword($patient, $plainPassword);
        $patient->setPassword($hashedPassword);

        $this->patientRepository->save($patient, true);

        return $patient;
    }

    /**
     * Met à jour les informations d'un patient
     */
    public function mettreAJourPatient(Patient $patient): Patient
    {
        $this->patientRepository->save($patient, true);
        return $patient;
    }

    /**
     * Trouve un patient par son login
     */
    public function trouverParLogin(string $login): ?Patient
    {
        return $this->patientRepository->findByLogin($login);
    }

    /**
     * Liste tous les patients
     */
    public function listerPatients(): array
    {
        return $this->patientRepository->findAllActive();
    }

    /**
     * Recherche des patients par nom
     */
    public function rechercherPatients(string $search): array
    {
        return $this->patientRepository->searchByName($search);
    }
}
