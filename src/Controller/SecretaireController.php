<?php

namespace App\Controller;

use App\Entity\RendezVous;
use App\Entity\StatutRendezVous;
use App\Form\RendezVousEnregistrementType;
use App\Form\RendezVousSecretaireType;
use App\Repository\PatientRepository;
use App\Service\RendezVousService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/secretaire')]
#[IsGranted('ROLE_SECRETAIRE')]
class SecretaireController extends AbstractController
{
    public function __construct(
        private RendezVousService $rendezVousService,
        private PatientRepository $patientRepository
    ) {
    }

    #[Route('/dashboard', name: 'app_secretaire_dashboard')]
    public function dashboard(): Response
    {
        $statistiques = $this->rendezVousService->getStatistiques();
        $enAttente = $this->rendezVousService->listerRendezVousEnAttente();
        $patients = $this->patientRepository->findAllActive();

        return $this->render('secretaire/dashboard.html.twig', [
            'statistiques' => $statistiques,
            'enAttente' => $enAttente,
            'patients' => $patients,
        ]);
    }

    #[Route('/demandes', name: 'app_secretaire_demandes')]
    public function demandesEnAttente(): Response
    {
        $demandes = $this->rendezVousService->listerRendezVousEnAttente();

        return $this->render('secretaire/demandes.html.twig', [
            'demandes' => $demandes,
        ]);
    }

    #[Route('/rdv/{id}/enregistrer', name: 'app_secretaire_enregistrer_rdv')]
    public function enregistrerRendezVous(Request $request, RendezVous $rendezVous): Response
    {
        $form = $this->createForm(RendezVousEnregistrementType::class, $rendezVous);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->rendezVousService->enregistrerRendezVousParSecretaire(
                $rendezVous,
                $rendezVous->getDate(),
                $rendezVous->getHeure(),
                $rendezVous->getMedecin()
            );

            $this->addFlash('success', '✅ Rendez-vous enregistré ! En attente de validation patient.');

            return $this->redirectToRoute('app_secretaire_demandes');
        }

        return $this->render('secretaire/enregistrer_rdv.html.twig', [
            'form' => $form,
            'rendezVous' => $rendezVous,
        ]);
    }

    #[Route('/nouveau-rdv', name: 'app_secretaire_nouveau_rdv')]
    public function nouveauRendezVous(Request $request): Response
    {
        $rendezVous = new RendezVous();
        $form = $this->createForm(RendezVousSecretaireType::class, $rendezVous);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->rendezVousService->creerRendezVousParSecretaire(
                $rendezVous->getPatient(),
                $rendezVous->getDate(),
                $rendezVous->getHeure(),
                $rendezVous->getType(),
                $rendezVous->getMedecin(),
                $rendezVous->getNotes()
            );

            $this->addFlash('success', '✅ Rendez-vous créé ! En attente de validation par le patient.');

            return $this->redirectToRoute('app_secretaire_dashboard');
        }

        return $this->render('secretaire/nouveau_rdv.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('/tous-rdv', name: 'app_secretaire_tous_rdv')]
    public function tousRendezVous(): Response
    {
        $rendezVous = $this->rendezVousService->listerTousRendezVous();

        return $this->render('secretaire/tous_rdv.html.twig', [
            'rendezVous' => $rendezVous,
        ]);
    }

    #[Route('/rdv-valides', name: 'app_secretaire_rdv_valides')]
    public function rendezVousValides(): Response
    {
        $rendezVous = $this->rendezVousService->listerRendezVousValides();

        return $this->render('secretaire/rdv_valides.html.twig', [
            'rendezVous' => $rendezVous,
        ]);
    }

    #[Route('/patients', name: 'app_secretaire_patients')]
    public function listePatients(Request $request): Response
    {
        $search = $request->query->get('search', '');
        
        if ($search) {
            $patients = $this->patientRepository->searchByName($search);
        } else {
            $patients = $this->patientRepository->findAllActive();
        }

        return $this->render('secretaire/patients.html.twig', [
            'patients' => $patients,
            'search' => $search,
        ]);
    }

    #[Route('/rdv/{id}/annuler', name: 'app_secretaire_annuler_rdv')]
    public function annulerRendezVous(RendezVous $rendezVous): Response
    {
        $this->rendezVousService->annuler($rendezVous);
        $this->addFlash('warning', 'Rendez-vous annulé.');

        return $this->redirectToRoute('app_secretaire_tous_rdv');
    }
}
