<?php

namespace App\Repository;

use App\Entity\SummaryConfigPrompt;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<SummaryConfigPrompt>
 *
 * @method SummaryConfigPrompt|null find($id, $lockMode = null, $lockVersion = null)
 * @method SummaryConfigPrompt|null findOneBy(array $criteria, array $orderBy = null)
 * @method SummaryConfigPrompt[]    findAll()
 * @method SummaryConfigPrompt[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class SummaryConfigPromptRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, SummaryConfigPrompt::class);
    }

//    /**
//     * @return SummaryConfigPrompt[] Returns an array of SummaryConfigPrompt objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('s')
//            ->andWhere('s.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('s.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?SummaryConfigPrompt
//    {
//        return $this->createQueryBuilder('s')
//            ->andWhere('s.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
