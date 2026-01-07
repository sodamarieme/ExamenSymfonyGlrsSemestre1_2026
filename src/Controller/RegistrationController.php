<?php

namespace App\Controller;

use App\Entity\Patient;
use App\Form\PatientRegistrationType;
use App\Service\PatientService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class RegistrationController extends AbstractController
{
    #[Route('/inscription', name: 'app_register')]
    public function register(Request $request, PatientService $patientService): Response
    {
        if ($this->getUser()) {
            return $this->redirectToRoute('app_patient_dashboard');
        }

        $patient = new Patient();
        $form = $this->createForm(PatientRegistrationType::class, $patient);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $plainPassword = $form->get('plainPassword')->getData();

            $patientService->creerPatient(
                $patient->getNom(),
                $patient->getPrenom(),
                $patient->getAdresse(),
                $patient->getTelephone(),
                $patient->getLogin(),
                $plainPassword
            );

            $this->addFlash('success', 'Votre compte a été créé avec succès ! Vous pouvez maintenant vous connecter.');

            return $this->redirectToRoute('app_login');
        }

        return $this->render('registration/register.html.twig', [
            'registrationForm' => $form,
        ]);
    }
}
