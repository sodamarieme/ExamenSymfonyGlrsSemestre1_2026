<?php

namespace App\DataFixtures;

use App\Entity\Patient;
use App\Entity\RendezVous;
use App\Entity\Secretaire;
use App\Entity\StatutRendezVous;
use App\Entity\TypeRendezVous;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public function __construct(
        private UserPasswordHasherInterface $passwordHasher
    ) {
    }

    public function load(ObjectManager $manager): void
    {
        // Créer une secrétaire
        $secretaire = new Secretaire();
        $secretaire->setNom('DIOP');
        $secretaire->setPrenom('Fatou');
        $secretaire->setLogin('secretaire');
        $secretaire->setPassword($this->passwordHasher->hashPassword($secretaire, 'secretaire123'));
        $manager->persist($secretaire);

        // Créer des patients
        $patients = [];

        $patient1 = new Patient();
        $patient1->setNom('BEYE');
        $patient1->setPrenom('Marieme');
        $patient1->setAdresse('123 Rue de Dakar');
        $patient1->setTelephone('77 123 45 67');
        $patient1->setLogin('marieme');
        $patient1->setPassword($this->passwordHasher->hashPassword($patient1, 'patient123'));
        $manager->persist($patient1);
        $patients[] = $patient1;

        $patient2 = new Patient();
        $patient2->setNom('FALL');
        $patient2->setPrenom('Moussa');
        $patient2->setAdresse('456 Avenue de Thies');
        $patient2->setTelephone('76 234 56 78');
        $patient2->setLogin('moussa');
        $patient2->setPassword($this->passwordHasher->hashPassword($patient2, 'patient123'));
        $manager->persist($patient2);
        $patients[] = $patient2;

        $patient3 = new Patient();
        $patient3->setNom('NDIAYE');
        $patient3->setPrenom('Awa');
        $patient3->setAdresse('789 Boulevard de Saint-Louis');
        $patient3->setTelephone('78 345 67 89');
        $patient3->setLogin('awa');
        $patient3->setPassword($this->passwordHasher->hashPassword($patient3, 'patient123'));
        $manager->persist($patient3);
        $patients[] = $patient3;

        // Créer des rendez-vous de test
        $types = TypeRendezVous::cases();
        $statuts = [
            StatutRendezVous::EN_ATTENTE,
            StatutRendezVous::EN_ATTENTE_VALIDATION_PATIENT,
            StatutRendezVous::VALIDE,
        ];

        // RDV en attente pour patient1
        $rdv1 = new RendezVous();
        $rdv1->setPatient($patient1);
        $rdv1->setDate(new \DateTime('+3 days'));
        $rdv1->setHeure(new \DateTime('09:30'));
        $rdv1->setType(TypeRendezVous::CONSULTATION);
        $rdv1->setStatut(StatutRendezVous::EN_ATTENTE);
        $rdv1->setNotes('Consultation générale');
        $manager->persist($rdv1);

        // RDV en attente de validation patient pour patient1
        $rdv2 = new RendezVous();
        $rdv2->setPatient($patient1);
        $rdv2->setDate(new \DateTime('+5 days'));
        $rdv2->setHeure(new \DateTime('14:00'));
        $rdv2->setType(TypeRendezVous::OPHTALMOLOGUE);
        $rdv2->setStatut(StatutRendezVous::EN_ATTENTE_VALIDATION_PATIENT);
        $rdv2->setMedecin('Dr. FALL');
        $manager->persist($rdv2);

        // RDV validé pour patient1
        $rdv3 = new RendezVous();
        $rdv3->setPatient($patient1);
        $rdv3->setDate(new \DateTime('+7 days'));
        $rdv3->setHeure(new \DateTime('10:30'));
        $rdv3->setType(TypeRendezVous::CARDIOLOGUE);
        $rdv3->setStatut(StatutRendezVous::VALIDE);
        $rdv3->setMedecin('Dr. DIALLO');
        $manager->persist($rdv3);

        // RDV pour patient2
        $rdv4 = new RendezVous();
        $rdv4->setPatient($patient2);
        $rdv4->setDate(new \DateTime('+2 days'));
        $rdv4->setHeure(new \DateTime('11:00'));
        $rdv4->setType(TypeRendezVous::ANALYSE);
        $rdv4->setStatut(StatutRendezVous::EN_ATTENTE);
        $rdv4->setNotes('Analyse de sang complète');
        $manager->persist($rdv4);

        // RDV pour patient3
        $rdv5 = new RendezVous();
        $rdv5->setPatient($patient3);
        $rdv5->setDate(new \DateTime('+4 days'));
        $rdv5->setHeure(new \DateTime('15:30'));
        $rdv5->setType(TypeRendezVous::ECHOGRAPHIE);
        $rdv5->setStatut(StatutRendezVous::EN_ATTENTE_VALIDATION_PATIENT);
        $rdv5->setMedecin('Dr. SARR');
        $manager->persist($rdv5);

        $manager->flush();
    }
}
