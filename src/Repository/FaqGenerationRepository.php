<?php

namespace App\Repository;

use App\Entity\FaqGeneration;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<FaqGeneration>
 *
 * @method FaqGeneration|null find($id, $lockMode = null, $lockVersion = null)
 * @method FaqGeneration|null findOneBy(array $criteria, array $orderBy = null)
 * @method FaqGeneration[]    findAll()
 * @method FaqGeneration[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class FaqGenerationRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, FaqGeneration::class);
    }

//    /**
//     * @return FaqGeneration[] Returns an array of FaqGeneration objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('f')
//            ->andWhere('f.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('f.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?FaqGeneration
//    {
//        return $this->createQueryBuilder('f')
//            ->andWhere('f.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
