<?php

namespace App\Repository;

use App\Entity\Redirection;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Redirection>
 *
 * @method Redirection|null find($id, $lockMode = null, $lockVersion = null)
 * @method Redirection|null findOneBy(array $criteria, array $orderBy = null)
 * @method Redirection[]    findAll()
 * @method Redirection[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class RedirectionRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Redirection::class);
    }

    public function save(Redirection $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(Redirection $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function redirectionExist($url)
    {
        return $this->createQueryBuilder('r')
            ->where("r.sourceUrl = '$url' OR r.destinationUrl = '$url'")
            ->getQuery()
            ->getResult()
            ;
    }

    public function redirectionExistWithLik($url)
    {
        return $this->createQueryBuilder('r')
            ->where("r.sourceUrl LIKE :url OR r.destinationUrl LIKE :url")
            ->setParameter('url', '%' . $url . '%')
            ->getQuery()
            ->getResult();
    }

    public function checkCorrectUrl($url)
    {
        return $this->createQueryBuilder('r')
            ->where("r.sourceUrl = '$url'")
            ->getQuery()
            ->getResult()
            ;
    }

    public function checkAncientExistInNouvelle($url)
    {
        return $this->createQueryBuilder('r')
            ->where("r.destinationUrl = '$url'")
            ->getQuery()
            ->getResult()
            ;
    }

    public function getLastId()
    {
        $query = $this->createQueryBuilder('r')
            ->select('MAX(r.id) as lastId')
        ;
        $result = $query->getQuery()->getOneOrNullResult();
        $lastId = $result['lastId'];
        return $lastId;

    }

}
