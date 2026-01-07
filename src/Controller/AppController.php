<?php

namespace App\Controller;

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

class AppController extends AbstractController
{
    #[Route('/', name: 'app_enregistrement')]
    public function enregistrement(
        Request $request,
        PatientRepository $patientRepository,
        EntityManagerInterface $em
    ): Response {
        $patients = $patientRepository->findAll();
        $message = null;

        if ($request->isMethod('POST')) {
            $patientId = $request->request->get('patient_id');
            $date = $request->request->get('date');
            $heure = $request->request->get('heure');
            $type = $request->request->get('type');
            $medecin = $request->request->get('medecin');

            $patient = $patientRepository->find($patientId);

            if ($patient && $date && $heure && $type) {
                $rdv = new RendezVous();
                $rdv->setPatient($patient);
                $rdv->setDate(new \DateTime($date));
                $rdv->setHeure(new \DateTime($heure));
                $rdv->setType(TypeRendezVous::from($type));
                $rdv->setMedecin($medecin);
                $rdv->setStatut(StatutRendezVous::EN_ATTENTE_VALIDATION_PATIENT);

                $em->persist($rdv);
                $em->flush();

                $message = 'Rendez-vous enregistré avec succès !';
            }
        }

        return $this->render('app/enregistrement.html.twig', [
            'patients' => $patients,
            'types' => TypeRendezVous::cases(),
            'message' => $message,
        ]);
    }

    #[Route('/validation', name: 'app_validation')]
    public function validation(
        Request $request,
        PatientRepository $patientRepository,
        RendezVousRepository $rdvRepository,
        EntityManagerInterface $em
    ): Response {
        $patients = $patientRepository->findAll();
        $rendezvous = [];
        $selectedPatientId = null;
        $message = null;

        // Récupérer le patient sélectionné
        $patientId = $request->query->get('patient_id') ?? $request->request->get('patient_id_select');
        if ($patientId) {
            $selectedPatientId = (int) $patientId;
            $patient = $patientRepository->find($patientId);
            if ($patient) {
                $rendezvous = $rdvRepository->findBy(['patient' => $patient]);
            }
        } else {
            // Afficher tous les RDV
            $rendezvous = $rdvRepository->findAll();
        }

        // Action valider/refuser
        if ($request->isMethod('POST') && $request->request->has('action')) {
            $rdvId = $request->request->get('rdv_id');
            $action = $request->request->get('action');
            $rdv = $rdvRepository->find($rdvId);

            if ($rdv) {
                if ($action === 'valider') {
                    $rdv->setStatut(StatutRendezVous::VALIDE);
                    $message = 'Rendez-vous validé !';
                } elseif ($action === 'refuser') {
                    $rdv->setStatut(StatutRendezVous::REFUSE);
                    $message = 'Rendez-vous refusé !';
                }
                $em->flush();

                // Recharger la liste
                if ($selectedPatientId) {
                    $patient = $patientRepository->find($selectedPatientId);
                    $rendezvous = $rdvRepository->findBy(['patient' => $patient]);
                } else {
                    $rendezvous = $rdvRepository->findAll();
                }
            }
        }

        return $this->render('app/validation.html.twig', [
            'patients' => $patients,
            'rendezvous' => $rendezvous,
            'selectedPatientId' => $selectedPatientId,
            'message' => $message,
        ]);
    }
}
