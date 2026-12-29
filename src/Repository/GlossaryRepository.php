<?php

namespace App\Repository;

use App\Entity\Glossary;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\Mapping\OrderBy;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Glossary>
 *
 * @method Glossary|null find($id, $lockMode = null, $lockVersion = null)
 * @method Glossary|null findOneBy(array $criteria, array $orderBy = null)
 * @method Glossary[]    findAll()
 * @method Glossary[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class GlossaryRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Glossary::class);
    }

    public function save(Glossary $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(Glossary $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function getGlossaryGlossaireWithOrderUrlAsc()
    {
        return $this->createQueryBuilder('g')
            ->where('g.online = true')
            ->orderBy('g.url', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function getSeoPageAndContent($criter, $value)
    {

        return $this->createQueryBuilder('g')
            ->select('g', 'contents')
            ->leftJoin('g.contents', 'contents')
            ->where('g.' . $criter . ' = :' . $criter)
            //            ->andWhere('g.id = contents.glossaries')
            ->andWhere('g.online = true')
            ->setParameter($criter, $value)
            ->orderBy('contents.ordre', 'ASC')
            ->getQuery()
            ->getArrayResult();
    }

    public function findGlossaireIsOnlineAndHasContenuAndOrderByNomberOccurenceOrLastModif($query)
    {
        $sql = "
        SELECT subquery.*, gol.* ,content_gol.*
        FROM (
                SELECT 
                gol.id AS gol_id, 
                content_gol.id AS content_gol_id, 
                CAST((LENGTH(content_gol.title) - LENGTH(REPLACE(LOWER(content_gol.title), ':query', ''))) / LENGTH(':query') AS SIGNED) AS occurrence_count_titre,
                CAST((LENGTH(content_gol.text) - LENGTH(REPLACE(LOWER(content_gol.text), ':query', ''))) / LENGTH(':query') AS SIGNED) AS occurrence_count_texte,
                (CAST((LENGTH(content_gol.title) - LENGTH(REPLACE(LOWER(content_gol.title), ':query', ''))) / LENGTH(':query') AS SIGNED) + 
                CAST((LENGTH(content_gol.text) - LENGTH(REPLACE(LOWER(content_gol.text), ':query', ''))) / LENGTH(':query') AS SIGNED)) AS total_occurrences
                FROM content_glossary AS content_gol
                LEFT JOIN glossary AS gol ON gol.id = content_gol.glossaries_id
                WHERE gol.online = true
                AND content_gol.glossaries_id IN ( 
                SELECT gol_sub_i.id
                FROM glossary AS gol_sub_i
                WHERE gol_sub_i.online = true
                AND gol_sub_i.last_modif IS NOT NULL)
                AND content_gol.title LIKE CONCAT('%', ':query', '%') OR content_gol.text LIKE CONCAT('%', ':query', '%') -- Add LIKE condition here
                )
             AS subquery
             LEFT JOIN content_glossary AS content_gol ON subquery.content_gol_id = content_gol.id
                LEFT JOIN glossary AS gol ON subquery.gol_id = gol.id
                WHERE total_occurrences != 0
                ORDER BY total_occurrences DESC, gol.last_modif DESC;";

        $em = $this->getEntityManager();
        try {
            $finalSql = str_replace(':query', $query, $sql);
            $stmt = $em->getConnection()->executeQuery($finalSql);
            return $stmt->fetchAllAssociative();
        } catch (\Exception $e) {
            echo "Query Error: " . $e->getMessage();
        }
    }
}
