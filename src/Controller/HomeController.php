<?php

namespace App\Controller;

use App\Entity\Patient;
use App\Entity\RendezVous;
use App\Entity\StatutRendezVous;
use App\Entity\TypeRendezVous;
use App\Repository\PatientRepository;
use App\Repository\RendezVousRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(): Response
    {
        return $this->render('home/index.html.twig');
    }

    /**
     * PAGE SECRETAIRE : Enregistrer un rendez-vous
     */
    #[Route('/secretaire-rdv', name: 'app_secretaire_rdv')]
    public function secretaireRdv(
        Request $request, 
        PatientRepository $patientRepository,
        RendezVousRepository $rdvRepository,
        EntityManagerInterface $em
    ): Response {
        $patients = $patientRepository->findAll();
        $demandesEnAttente = $rdvRepository->findAllEnAttente();
        $message = null;

        if ($request->isMethod('POST')) {
            $patientId = $request->request->get('patient_id');
            $date = $request->request->get('date');
            $heure = $request->request->get('heure');
            $type = $request->request->get('type');
            $medecin = $request->request->get('medecin');

            $patient = $patientRepository->find($patientId);

            if ($patient) {
                $rdv = new RendezVous();
                $rdv->setPatient($patient);
                $rdv->setDate(new \DateTime($date));
                $rdv->setHeure(new \DateTime($heure));
                $rdv->setType(TypeRendezVous::from($type));
                $rdv->setMedecin($medecin);
                $rdv->setStatut(StatutRendezVous::EN_ATTENTE_VALIDATION_PATIENT);

                $em->persist($rdv);
                $em->flush();

                $message = '✅ Rendez-vous enregistré avec succès ! Statut : EN_ATTENTE_VALIDATION_PATIENT';
            }
        }

        return $this->render('home/secretaire_rdv.html.twig', [
            'patients' => $patients,
            'demandes' => $demandesEnAttente,
            'types' => TypeRendezVous::cases(),
            'message' => $message,
        ]);
    }

    /**
     * PAGE PATIENT : Valider ou refuser un rendez-vous
     */
    #[Route('/patient-validation', name: 'app_patient_validation')]
    public function patientValidation(
        Request $request,
        PatientRepository $patientRepository,
        RendezVousRepository $rdvRepository,
        EntityManagerInterface $em
    ): Response {
        $patients = $patientRepository->findAll();
        $selectedPatient = null;
        $rdvEnAttente = [];
        $message = null;

        // Sélection du patient
        $patientId = $request->query->get('patient_id') ?? $request->request->get('patient_id');
        if ($patientId) {
            $selectedPatient = $patientRepository->find($patientId);
            if ($selectedPatient) {
                $rdvEnAttente = $rdvRepository->findEnAttenteValidationPatient($selectedPatient);
            }
        }

        // Action de validation/refus
        if ($request->isMethod('POST') && $request->request->has('action')) {
            $rdvId = $request->request->get('rdv_id');
            $action = $request->request->get('action');
            $rdv = $rdvRepository->find($rdvId);

            if ($rdv) {
                if ($action === 'valider') {
                    $rdv->setStatut(StatutRendezVous::VALIDE);
                    $message = '✅ Rendez-vous VALIDÉ avec succès !';
                } elseif ($action === 'refuser') {
                    $rdv->setStatut(StatutRendezVous::REFUSE);
                    $message = '❌ Rendez-vous REFUSÉ.';
                }
                $em->flush();

                // Rafraîchir la liste
                $rdvEnAttente = $rdvRepository->findEnAttenteValidationPatient($selectedPatient);
            }
        }

        return $this->render('home/patient_validation.html.twig', [
            'patients' => $patients,
            'selectedPatient' => $selectedPatient,
            'rdvEnAttente' => $rdvEnAttente,
            'message' => $message,
        ]);
    }
}
