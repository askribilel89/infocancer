<?php

namespace App\Repository;

use App\Entity\RedirectionAuto;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<RedirectionAuto>
 *
 * @method RedirectionAuto|null find($id, $lockMode = null, $lockVersion = null)
 * @method RedirectionAuto|null findOneBy(array $criteria, array $orderBy = null)
 * @method RedirectionAuto[]    findAll()
 * @method RedirectionAuto[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class RedirectionsAutoRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, RedirectionAuto::class);
    }

    public function save(RedirectionAuto $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(RedirectionAuto $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function findRedirection($firstUrl)
    {
        return $this->createQueryBuilder('r')
            ->where('r.newUrl = :firstUrl')
            ->setParameter('firstUrl', $firstUrl)
            ->getQuery()
            ->getResult();
    }

    public function findFailedRedirection($url)
    {
        return $this->createQueryBuilder('r')
            ->where('r.oldUrl = :url')
            ->setParameter('url', $url)
            ->getQuery()
            ->getResult();
    }

    //    /**
    //     * @return Redirections[] Returns an array of Redirections objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('r')
    //            ->andWhere('r.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('r.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Redirections
    //    {
    //        return $this->createQueryBuilder('r')
    //            ->andWhere('r.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
