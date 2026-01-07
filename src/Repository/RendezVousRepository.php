<?php

namespace App\Repository;

use App\Entity\Patient;
use App\Entity\RendezVous;
use App\Entity\StatutRendezVous;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<RendezVous>
 */
class RendezVousRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, RendezVous::class);
    }

    /**
     * Sauvegarde un rendez-vous
     */
    public function save(RendezVous $rendezVous, bool $flush = false): void
    {
        $this->getEntityManager()->persist($rendezVous);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    /**
     * Supprime un rendez-vous
     */
    public function remove(RendezVous $rendezVous, bool $flush = false): void
    {
        $this->getEntityManager()->remove($rendezVous);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    /**
     * Trouve tous les RDV d'un patient
     */
    public function findByPatient(Patient $patient): array
    {
        return $this->createQueryBuilder('r')
            ->andWhere('r.patient = :patient')
            ->setParameter('patient', $patient)
            ->orderBy('r.date', 'DESC')
            ->addOrderBy('r.heure', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Trouve les RDV en attente de validation par le patient
     */
    public function findEnAttenteValidationPatient(Patient $patient): array
    {
        return $this->createQueryBuilder('r')
            ->andWhere('r.patient = :patient')
            ->andWhere('r.statut = :statut')
            ->setParameter('patient', $patient)
            ->setParameter('statut', StatutRendezVous::EN_ATTENTE_VALIDATION_PATIENT)
            ->orderBy('r.date', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Trouve tous les RDV en attente (pour la secrétaire)
     */
    public function findAllEnAttente(): array
    {
        return $this->createQueryBuilder('r')
            ->andWhere('r.statut = :statut')
            ->setParameter('statut', StatutRendezVous::EN_ATTENTE)
            ->join('r.patient', 'p')
            ->addSelect('p')
            ->orderBy('r.createdAt', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Trouve tous les RDV validés
     */
    public function findAllValides(): array
    {
        return $this->createQueryBuilder('r')
            ->andWhere('r.statut = :statut')
            ->setParameter('statut', StatutRendezVous::VALIDE)
            ->join('r.patient', 'p')
            ->addSelect('p')
            ->orderBy('r.date', 'ASC')
            ->addOrderBy('r.heure', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Trouve les RDV par date
     */
    public function findByDate(\DateTimeInterface $date): array
    {
        return $this->createQueryBuilder('r')
            ->andWhere('r.date = :date')
            ->setParameter('date', $date)
            ->join('r.patient', 'p')
            ->addSelect('p')
            ->orderBy('r.heure', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Trouve tous les RDV avec pagination
     */
    public function findAllWithPatient(): array
    {
        return $this->createQueryBuilder('r')
            ->join('r.patient', 'p')
            ->addSelect('p')
            ->orderBy('r.date', 'DESC')
            ->addOrderBy('r.heure', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Compte les RDV par statut
     */
    public function countByStatut(StatutRendezVous $statut): int
    {
        return $this->createQueryBuilder('r')
            ->select('COUNT(r.id)')
            ->andWhere('r.statut = :statut')
            ->setParameter('statut', $statut)
            ->getQuery()
            ->getSingleScalarResult();
    }
}
