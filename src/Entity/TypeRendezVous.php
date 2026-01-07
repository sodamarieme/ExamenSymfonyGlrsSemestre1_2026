<?php

namespace App\Entity;

enum TypeRendezVous: string
{
    case ANALYSE = 'Analyse';
    case ECHOGRAPHIE = 'Echographie';
    case CONSULTATION = 'Consultation';
    case GENERALISTE = 'Généraliste';
    case OPHTALMOLOGUE = 'Ophtalmologue';
    case CARDIOLOGUE = 'Cardiologue';

    public function getLabel(): string
    {
        return match($this) {
            self::ANALYSE => 'Analyse médicale',
            self::ECHOGRAPHIE => 'Echographie',
            self::CONSULTATION => 'Consultation générale',
            self::GENERALISTE => 'Médecin généraliste',
            self::OPHTALMOLOGUE => 'Ophtalmologue',
            self::CARDIOLOGUE => 'Cardiologue',
        };
    }
}
