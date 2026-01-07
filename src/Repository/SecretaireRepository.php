<?php

namespace App\Repository;

use App\Entity\Secretaire;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\Security\Core\Exception\UnsupportedUserException;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\PasswordUpgraderInterface;

/**
 * @extends ServiceEntityRepository<Secretaire>
 */
class SecretaireRepository extends ServiceEntityRepository implements PasswordUpgraderInterface
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Secretaire::class);
    }

    /**
     * Sauvegarde une secrétaire
     */
    public function save(Secretaire $secretaire, bool $flush = false): void
    {
        $this->getEntityManager()->persist($secretaire);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    /**
     * Supprime une secrétaire
     */
    public function remove(Secretaire $secretaire, bool $flush = false): void
    {
        $this->getEntityManager()->remove($secretaire);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    /**
     * Upgrade le password hash
     */
    public function upgradePassword(PasswordAuthenticatedUserInterface $user, string $newHashedPassword): void
    {
        if (!$user instanceof Secretaire) {
            throw new UnsupportedUserException(sprintf('Instances of "%s" are not supported.', $user::class));
        }

        $user->setPassword($newHashedPassword);
        $this->getEntityManager()->persist($user);
        $this->getEntityManager()->flush();
    }

    /**
     * Trouve une secrétaire par son login
     */
    public function findByLogin(string $login): ?Secretaire
    {
        return $this->createQueryBuilder('s')
            ->andWhere('s.login = :login')
            ->setParameter('login', $login)
            ->getQuery()
            ->getOneOrNullResult();
    }
}
