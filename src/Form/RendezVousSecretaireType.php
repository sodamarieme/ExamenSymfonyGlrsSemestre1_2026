<?php

namespace App\Form;

use App\Entity\Patient;
use App\Entity\RendezVous;
use App\Entity\TypeRendezVous;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\EnumType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\TimeType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\NotBlank;

class RendezVousSecretaireType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('patient', EntityType::class, [
                'class' => Patient::class,
                'label' => 'Patient',
                'attr' => ['class' => 'form-select'],
                'choice_label' => fn(Patient $patient) => $patient->getNomComplet() . ' - ' . $patient->getTelephone(),
                'placeholder' => 'Sélectionnez un patient',
                'constraints' => [
                    new NotBlank(['message' => 'Veuillez sélectionner un patient']),
                ],
            ])
            ->add('date', DateType::class, [
                'label' => 'Date du rendez-vous',
                'widget' => 'single_text',
                'attr' => ['class' => 'form-control'],
                'constraints' => [
                    new NotBlank(['message' => 'Veuillez sélectionner une date']),
                ],
            ])
            ->add('heure', TimeType::class, [
                'label' => 'Heure',
                'widget' => 'single_text',
                'attr' => ['class' => 'form-control'],
                'constraints' => [
                    new NotBlank(['message' => 'Veuillez sélectionner une heure']),
                ],
            ])
            ->add('type', EnumType::class, [
                'class' => TypeRendezVous::class,
                'label' => 'Type de rendez-vous',
                'attr' => ['class' => 'form-select'],
                'choice_label' => fn(TypeRendezVous $type) => $type->getLabel(),
                'constraints' => [
                    new NotBlank(['message' => 'Veuillez sélectionner un type']),
                ],
            ])
            ->add('medecin', TextType::class, [
                'label' => 'Médecin',
                'required' => false,
                'attr' => ['class' => 'form-control', 'placeholder' => 'Dr. ...'],
            ])
            ->add('notes', TextareaType::class, [
                'label' => 'Notes',
                'required' => false,
                'attr' => [
                    'class' => 'form-control',
                    'rows' => 3,
                ],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => RendezVous::class,
        ]);
    }
}
