<?php

namespace App\Service;

use App\Entity\Patient;
use App\Entity\RendezVous;
use App\Entity\StatutRendezVous;
use App\Entity\TypeRendezVous;
use App\Repository\RendezVousRepository;

/**
 * Service de gestion des rendez-vous
 * Respecte le principe de responsabilité unique (SOLID)
 */
class RendezVousService
{
    public function __construct(
        private RendezVousRepository $rendezVousRepository
    ) {
    }

    /**
     * Crée une demande de rendez-vous par le patient
     */
    public function creerDemandeRendezVous(
        Patient $patient,
        \DateTimeInterface $date,
        \DateTimeInterface $heure,
        TypeRendezVous $type,
        ?string $notes = null
    ): RendezVous {
        $rendezVous = new RendezVous();
        $rendezVous->setPatient($patient);
        $rendezVous->setDate($date);
        $rendezVous->setHeure($heure);
        $rendezVous->setType($type);
        $rendezVous->setNotes($notes);
        $rendezVous->setStatut(StatutRendezVous::EN_ATTENTE);

        $this->rendezVousRepository->save($rendezVous, true);

        return $rendezVous;
    }

    /**
     * Enregistre un RDV par la secrétaire (après demande patient)
     */
    public function enregistrerRendezVousParSecretaire(
        RendezVous $rendezVous,
        \DateTimeInterface $date,
        \DateTimeInterface $heure,
        ?string $medecin = null
    ): RendezVous {
        $rendezVous->setDate($date);
        $rendezVous->setHeure($heure);
        $rendezVous->setMedecin($medecin);
        $rendezVous->setStatut(StatutRendezVous::EN_ATTENTE_VALIDATION_PATIENT);

        $this->rendezVousRepository->save($rendezVous, true);

        return $rendezVous;
    }

    /**
     * Crée directement un RDV par la secrétaire pour un patient
     */
    public function creerRendezVousParSecretaire(
        Patient $patient,
        \DateTimeInterface $date,
        \DateTimeInterface $heure,
        TypeRendezVous $type,
        ?string $medecin = null,
        ?string $notes = null
    ): RendezVous {
        $rendezVous = new RendezVous();
        $rendezVous->setPatient($patient);
        $rendezVous->setDate($date);
        $rendezVous->setHeure($heure);
        $rendezVous->setType($type);
        $rendezVous->setMedecin($medecin);
        $rendezVous->setNotes($notes);
        $rendezVous->setStatut(StatutRendezVous::EN_ATTENTE_VALIDATION_PATIENT);

        $this->rendezVousRepository->save($rendezVous, true);

        return $rendezVous;
    }

    /**
     * Validation du RDV par le patient
     */
    public function validerParPatient(RendezVous $rendezVous): RendezVous
    {
        if ($rendezVous->getStatut() !== StatutRendezVous::EN_ATTENTE_VALIDATION_PATIENT) {
            throw new \LogicException('Ce rendez-vous ne peut pas être validé.');
        }

        $rendezVous->setStatut(StatutRendezVous::VALIDE);
        $this->rendezVousRepository->save($rendezVous, true);

        return $rendezVous;
    }

    /**
     * Refus du RDV par le patient
     */
    public function refuserParPatient(RendezVous $rendezVous): RendezVous
    {
        if ($rendezVous->getStatut() !== StatutRendezVous::EN_ATTENTE_VALIDATION_PATIENT) {
            throw new \LogicException('Ce rendez-vous ne peut pas être refusé.');
        }

        $rendezVous->setStatut(StatutRendezVous::REFUSE);
        $this->rendezVousRepository->save($rendezVous, true);

        return $rendezVous;
    }

    /**
     * Annulation d'un RDV
     */
    public function annuler(RendezVous $rendezVous): RendezVous
    {
        $rendezVous->setStatut(StatutRendezVous::ANNULE);
        $this->rendezVousRepository->save($rendezVous, true);

        return $rendezVous;
    }

    /**
     * Liste les RDV d'un patient
     */
    public function listerRendezVousPatient(Patient $patient): array
    {
        return $this->rendezVousRepository->findByPatient($patient);
    }

    /**
     * Liste les RDV en attente de validation pour un patient
     */
    public function listerRendezVousEnAttenteValidation(Patient $patient): array
    {
        return $this->rendezVousRepository->findEnAttenteValidationPatient($patient);
    }

    /**
     * Liste tous les RDV en attente (pour secrétaire)
     */
    public function listerRendezVousEnAttente(): array
    {
        return $this->rendezVousRepository->findAllEnAttente();
    }

    /**
     * Liste tous les RDV validés
     */
    public function listerRendezVousValides(): array
    {
        return $this->rendezVousRepository->findAllValides();
    }

    /**
     * Liste tous les RDV
     */
    public function listerTousRendezVous(): array
    {
        return $this->rendezVousRepository->findAllWithPatient();
    }

    /**
     * Statistiques des RDV
     */
    public function getStatistiques(): array
    {
        return [
            'en_attente' => $this->rendezVousRepository->countByStatut(StatutRendezVous::EN_ATTENTE),
            'en_attente_validation' => $this->rendezVousRepository->countByStatut(StatutRendezVous::EN_ATTENTE_VALIDATION_PATIENT),
            'valides' => $this->rendezVousRepository->countByStatut(StatutRendezVous::VALIDE),
            'refuses' => $this->rendezVousRepository->countByStatut(StatutRendezVous::REFUSE),
            'annules' => $this->rendezVousRepository->countByStatut(StatutRendezVous::ANNULE),
        ];
    }
}
