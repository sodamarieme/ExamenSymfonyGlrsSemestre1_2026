<?php

namespace App\Repository;

use App\Entity\Patient;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\Security\Core\Exception\UnsupportedUserException;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\PasswordUpgraderInterface;

/**
 * @extends ServiceEntityRepository<Patient>
 */
class PatientRepository extends ServiceEntityRepository implements PasswordUpgraderInterface
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Patient::class);
    }

    /**
     * Sauvegarde un patient
     */
    public function save(Patient $patient, bool $flush = false): void
    {
        $this->getEntityManager()->persist($patient);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    /**
     * Supprime un patient
     */
    public function remove(Patient $patient, bool $flush = false): void
    {
        $this->getEntityManager()->remove($patient);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    /**
     * Upgrade le password hash
     */
    public function upgradePassword(PasswordAuthenticatedUserInterface $user, string $newHashedPassword): void
    {
        if (!$user instanceof Patient) {
            throw new UnsupportedUserException(sprintf('Instances of "%s" are not supported.', $user::class));
        }

        $user->setPassword($newHashedPassword);
        $this->getEntityManager()->persist($user);
        $this->getEntityManager()->flush();
    }

    /**
     * Trouve un patient par son login
     */
    public function findByLogin(string $login): ?Patient
    {
        return $this->createQueryBuilder('p')
            ->andWhere('p.login = :login')
            ->setParameter('login', $login)
            ->getQuery()
            ->getOneOrNullResult();
    }

    /**
     * Trouve tous les patients actifs
     */
    public function findAllActive(): array
    {
        return $this->createQueryBuilder('p')
            ->orderBy('p.nom', 'ASC')
            ->addOrderBy('p.prenom', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Recherche par nom ou prénom
     */
    public function searchByName(string $search): array
    {
        return $this->createQueryBuilder('p')
            ->where('p.nom LIKE :search OR p.prenom LIKE :search')
            ->setParameter('search', '%' . $search . '%')
            ->orderBy('p.nom', 'ASC')
            ->getQuery()
            ->getResult();
    }
}
