<?php

namespace App\Repository;

use App\Entity\FAQConfigPrompt;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<FAQConfigPrompt>
 *
 * @method FAQConfigPrompt|null find($id, $lockMode = null, $lockVersion = null)
 * @method FAQConfigPrompt|null findOneBy(array $criteria, array $orderBy = null)
 * @method FAQConfigPrompt[]    findAll()
 * @method FAQConfigPrompt[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class FAQConfigPromptRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, FAQConfigPrompt::class);
    }

//    /**
//     * @return FAQConfigPrompt[] Returns an array of FAQConfigPrompt objects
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

//    public function findOneBySomeField($value): ?FAQConfigPrompt
//    {
//        return $this->createQueryBuilder('f')
//            ->andWhere('f.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
