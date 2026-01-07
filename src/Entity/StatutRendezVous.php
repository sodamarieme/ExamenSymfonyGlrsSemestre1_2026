<?php

namespace App\Entity;

enum StatutRendezVous: string
{
    case EN_ATTENTE = 'en_attente';
    case EN_ATTENTE_VALIDATION_PATIENT = 'en_attente_validation_patient';
    case VALIDE = 'valide';
    case REFUSE = 'refuse';
    case ANNULE = 'annule';

    public function getLabel(): string
    {
        return match($this) {
            self::EN_ATTENTE => 'En attente',
            self::EN_ATTENTE_VALIDATION_PATIENT => 'En attente de validation patient',
            self::VALIDE => 'Validé',
            self::REFUSE => 'Refusé',
            self::ANNULE => 'Annulé',
        };
    }

    public function getBadgeClass(): string
    {
        return match($this) {
            self::EN_ATTENTE => 'bg-warning',
            self::EN_ATTENTE_VALIDATION_PATIENT => 'bg-info',
            self::VALIDE => 'bg-success',
            self::REFUSE => 'bg-danger',
            self::ANNULE => 'bg-secondary',
        };
    }
}
