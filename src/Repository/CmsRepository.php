<?php

namespace App\Repository;

use App\Entity\Cms;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Cms>
 *
 * @method Cms|null find($id, $lockMode = null, $lockVersion = null)
 * @method Cms|null findOneBy(array $criteria, array $orderBy = null)
 * @method Cms[]    findAll()
 * @method Cms[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class CmsRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Cms::class);
    }

    public function save(Cms $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(Cms $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function findCmsIsOnlineAndByLibelleAndByOrderContent($online)
    {
        return $this->createQueryBuilder('c')
            ->select('c', 'content')
            ->leftJoin('c.contents', 'content')
            ->where('c.online = :online')
            //  ->andWhere('c.url IN (:criteres)')
            ->setParameter('online', $online)
            ->orderBy('content.ordre', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function findCmsByCritereAndGetContents($criter, $value)
    {
        return $this->createQueryBuilder('c')
            ->select('c', 'content')
            ->leftJoin('c.contents', 'content')
            ->where('c.' . $criter . ' = :' . $criter)
            ->setParameter($criter, $value)
            ->orderBy('content.ordre', 'ASC')
            ->getQuery()
            ->getArrayResult();
    }

    public function getSeoPageCms($criter, $value)
    {
        return $this->createQueryBuilder('c')
            ->select('c.metaTitle', 'c.metaDescription', 'c.pathImage', 'c.url', 'c.libelle', 'c.online')
            ->where('c.' . $criter . ' = :' . $criter)
            ->setParameter($criter, $value)
            ->getQuery()
            ->getOneOrNullResult();
    }



    //    /**
    //     * @return Cms[] Returns an array of Cms objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('c')
    //            ->andWhere('c.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('c.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Cms
    //    {
    //        return $this->createQueryBuilder('c')
    //            ->andWhere('c.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
