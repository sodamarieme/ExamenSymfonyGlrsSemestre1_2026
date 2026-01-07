<?php

namespace App\Controller;

use App\Entity\Patient;
use App\Entity\RendezVous;
use App\Form\RendezVousDemandeType;
use App\Service\RendezVousService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/patient')]
#[IsGranted('ROLE_PATIENT')]
class PatientController extends AbstractController
{
    public function __construct(
        private RendezVousService $rendezVousService
    ) {
    }

    #[Route('/dashboard', name: 'app_patient_dashboard')]
    public function dashboard(): Response
    {
        /** @var Patient $patient */
        $patient = $this->getUser();

        $rendezVous = $this->rendezVousService->listerRendezVousPatient($patient);
        $enAttenteValidation = $this->rendezVousService->listerRendezVousEnAttenteValidation($patient);

        return $this->render('patient/dashboard.html.twig', [
            'patient' => $patient,
            'rendezVous' => $rendezVous,
            'enAttenteValidation' => $enAttenteValidation,
        ]);
    }

    #[Route('/demande-rdv', name: 'app_patient_demande_rdv')]
    public function demandeRendezVous(Request $request): Response
    {
        /** @var Patient $patient */
        $patient = $this->getUser();

        $rendezVous = new RendezVous();
        $form = $this->createForm(RendezVousDemandeType::class, $rendezVous);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->rendezVousService->creerDemandeRendezVous(
                $patient,
                $rendezVous->getDate(),
                $rendezVous->getHeure(),
                $rendezVous->getType(),
                $rendezVous->getNotes()
            );

            $this->addFlash('success', '✅ Votre demande de rendez-vous a été créée avec succès !');

            return $this->redirectToRoute('app_patient_dashboard');
        }

        return $this->render('patient/demande_rdv.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('/mes-rdv', name: 'app_patient_mes_rdv')]
    public function mesRendezVous(): Response
    {
        /** @var Patient $patient */
        $patient = $this->getUser();

        $rendezVous = $this->rendezVousService->listerRendezVousPatient($patient);

        return $this->render('patient/mes_rdv.html.twig', [
            'rendezVous' => $rendezVous,
        ]);
    }

    #[Route('/rdv/{id}/valider', name: 'app_patient_valider_rdv')]
    public function validerRendezVous(RendezVous $rendezVous): Response
    {
        /** @var Patient $patient */
        $patient = $this->getUser();

        // Vérifier que le RDV appartient au patient
        if ($rendezVous->getPatient()->getId() !== $patient->getId()) {
            throw $this->createAccessDeniedException('Ce rendez-vous ne vous appartient pas.');
        }

        try {
            $this->rendezVousService->validerParPatient($rendezVous);
            $this->addFlash('success', '✅ Rendez-vous validé avec succès !');
        } catch (\LogicException $e) {
            $this->addFlash('error', $e->getMessage());
        }

        return $this->redirectToRoute('app_patient_dashboard');
    }

    #[Route('/rdv/{id}/refuser', name: 'app_patient_refuser_rdv')]
    public function refuserRendezVous(RendezVous $rendezVous): Response
    {
        /** @var Patient $patient */
        $patient = $this->getUser();

        // Vérifier que le RDV appartient au patient
        if ($rendezVous->getPatient()->getId() !== $patient->getId()) {
            throw $this->createAccessDeniedException('Ce rendez-vous ne vous appartient pas.');
        }

        try {
            $this->rendezVousService->refuserParPatient($rendezVous);
            $this->addFlash('warning', '❌ Rendez-vous refusé.');
        } catch (\LogicException $e) {
            $this->addFlash('error', $e->getMessage());
        }

        return $this->redirectToRoute('app_patient_dashboard');
    }
}
