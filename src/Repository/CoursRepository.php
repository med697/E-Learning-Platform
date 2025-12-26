<?php

namespace App\Repository;

use App\Entity\Cours;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Cours>
 */
class CoursRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Cours::class);
    }

    /**
     * Recherche des cours par mot-clé dans le titre.
     *
     * @param string $search
     * @return array
     */
    public function findBySearch(string $search): array
    {
        return $this->createQueryBuilder('c')
            ->where('c.titreCours LIKE :search')  
            ->setParameter('search', '%' . $search . '%') 
            ->getQuery()
            ->getResult();
    }

    /**
     * Tri des cours par prix (croissant ou décroissant).
     *
     * @param string $order 'ASC' pour croissant ou 'DESC' pour décroissant
     * @return array
     */
    public function findAllOrderedByPrice(string $order = 'ASC'): array
    {
        return $this->createQueryBuilder('c')
            ->orderBy('c.prix', $order) // Trier selon le champ "prix"
            ->getQuery()
            ->getResult();
    }

    /**
     * Recherche des cours par mot-clé et tri par prix.
     *
     * @param string $search
     * @param string $order 'ASC' pour croissant ou 'DESC' pour décroissant
     * @return array
     */
    public function findBySearchAndOrder(string $search, string $order = 'ASC'): array
    {
        return $this->createQueryBuilder('c')
            ->where('c.titreCours LIKE :search') // Recherche par titre
            ->setParameter('search', '%' . $search . '%')
            ->orderBy('c.prix', $order) // Tri par prix
            ->getQuery()
            ->getResult();
    }
}
