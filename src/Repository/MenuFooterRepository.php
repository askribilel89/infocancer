<?php

namespace App\Repository;

use App\Entity\MenuFooter;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<MenuFooter>
 *
 * @method MenuFooter|null find($id, $lockMode = null, $lockVersion = null)
 * @method MenuFooter|null findOneBy(array $criteria, array $orderBy = null)
 * @method MenuFooter[]    findAll()
 * @method MenuFooter[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class MenuFooterRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, MenuFooter::class);
    }

    public function getNextPosition(): int
    {
        $maxPosition = $this->createQueryBuilder('m')
            ->select('MAX(m.position)')
            ->getQuery()
            ->getSingleScalarResult();

        return ((int) $maxPosition) + 1;
    }

    public function isPageUsedAsMenuFooterPage(int $pageId, ?int $excludeMenuFooterId = null): bool
    {
        $qb = $this->createQueryBuilder('mf')
            ->select('COUNT(mf.id)')
            ->where('mf.page = :pageId')
            ->setParameter('pageId', $pageId);

        if (null !== $excludeMenuFooterId) {
            $qb->andWhere('mf.id != :excludeId')
                ->setParameter('excludeId', $excludeMenuFooterId);
        }

        return (int) $qb->getQuery()->getSingleScalarResult() > 0;
    }

    public function isPageUsedAsSubPageFooter(int $pageId, ?int $excludeSubPageFooterId = null): bool
    {
        $qb = $this->getEntityManager()->createQueryBuilder()
            ->select('COUNT(sp.id)')
            ->from('App\Entity\SubPageFooter', 'sp')
            ->where('sp.page = :pageId')
            ->setParameter('pageId', $pageId);

        if (null !== $excludeSubPageFooterId) {
            $qb->andWhere('sp.id != :excludeId')
                ->setParameter('excludeId', $excludeSubPageFooterId);
        }

        return (int) $qb->getQuery()->getSingleScalarResult() > 0;
    }

    public function save(MenuFooter $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(MenuFooter $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

//    /**
//     * @return MenuFooter[] Returns an array of MenuFooter objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('m')
//            ->andWhere('m.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('m.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?MenuFooter
//    {
//        return $this->createQueryBuilder('m')
//            ->andWhere('m.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
