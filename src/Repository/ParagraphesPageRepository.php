<?php

namespace App\Repository;

use App\Entity\ParagraphesPage;
use Doctrine\ORM\Query\ResultSetMapping;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\EntityManagerInterface;

/**
 * @extends ServiceEntityRepository<ParagraphesPage>
 *
 * @method ParagraphesPage|null find($id, $lockMode = null, $lockVersion = null)
 * @method ParagraphesPage|null findOneBy(array $criteria, array $orderBy = null)
 * @method ParagraphesPage[]    findAll()
 * @method ParagraphesPage[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class ParagraphesPageRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry, private EntityManagerInterface $em)
    {
        parent::__construct($registry, ParagraphesPage::class);
    }

    public function save(ParagraphesPage $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(ParagraphesPage $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }


    public function RemoveParagraphesByIds($ids)
    {
        $query =  $this->createQueryBuilder('i')
            ->delete()
            ->where('i.id IN (:ids)')
            ->setParameter('ids', $ids)
            ->getQuery();
        return $query->execute();
    }

    public function countOccurrencesOfTerm($searchTerm, $table)
    {
        $sql = "SELECT title,
        CAST((LENGTH(title) - LENGTH(REPLACE(title, ':searchTerm', ''))) / LENGTH(':searchTerm') AS SIGNED) AS occurrence_count_titre,
        CAST((LENGTH(text) - LENGTH(REPLACE(text, ':searchTerm', ''))) / LENGTH(':searchTerm') AS SIGNED) AS occurrence_count_texte,
        (CAST((LENGTH(title) - LENGTH(REPLACE(title, ':searchTerm', ''))) / LENGTH(':searchTerm') AS SIGNED) + 
         CAST((LENGTH(text) - LENGTH(REPLACE(text, ':searchTerm', ''))) / LENGTH(':searchTerm') AS SIGNED)) AS total_occurrences
 FROM paragraphes_page";


        $em = $this->getEntityManager();
        $stmt = $em->getConnection()->executeQuery($sql, ['searchTerm' => $searchTerm]);

        return $stmt->fetchAllAssociative();
    }

    public function findPageIsOnlineAndHasContenuAndWherePerIdNotNullAndOrderByNomberOccurenceOrLastModif($query)
    {
        $sql = "
    
    SELECT subquery.*, i.* , p.* ,    
    i.parent_id AS page_parent_id,
    i_parent.libelle AS parent_libelle,
    i_parent.url AS parent_url
    FROM (
        SELECT 
            i.id AS i_id, 
            p.id AS p_id, 
            CAST((LENGTH(p.title) - LENGTH(REPLACE(LOWER(p.title), ':query', ''))) / LENGTH(':query') AS SIGNED) AS occurrence_count_titre,
            CAST((LENGTH(p.text) - LENGTH(REPLACE(LOWER(p.text), ':query', ''))) / LENGTH(':query') AS SIGNED) AS occurrence_count_texte,
            (CAST((LENGTH(p.title) - LENGTH(REPLACE(LOWER(p.title), ':query', ''))) / LENGTH(':query') AS SIGNED) + 
            CAST((LENGTH(p.text) - LENGTH(REPLACE(LOWER(p.text), ':query', ''))) / LENGTH(':query') AS SIGNED)) AS total_occurrences
        FROM paragraphes_page AS p
        LEFT JOIN page AS i ON i.id = p.id_page
        WHERE i.online = true
        AND i.parent_id != 0
        AND p.id_page IN ( 
            SELECT sub_i.id
            FROM page AS sub_i
            WHERE sub_i.online = true
            AND sub_i.parent_id != 0
            AND sub_i.last_modif IS NOT NULL)
        AND p.title LIKE CONCAT('%', ':query', '%') OR p.text LIKE CONCAT('%', ':query', '%') -- Add LIKE condition here
    ) AS subquery
    LEFT JOIN paragraphes_page AS p ON subquery.p_id = p.id
    LEFT JOIN page AS i ON subquery.i_id = i.id
    LEFT JOIN page AS i_parent ON i.parent_id = i_parent.id -- Join to get parent page
    WHERE total_occurrences != 0
    ORDER BY total_occurrences DESC, i.last_modif DESC;
        ";

        $em = $this->getEntityManager();
        try {
            $finalSql = str_replace(':query', $query, $sql);
            $stmt = $em->getConnection()->executeQuery($finalSql);
            return $stmt->fetchAllAssociative();
        } catch (\Exception $e) {
            echo "Query Error: " . $e->getMessage();
        }
    }

    public function matchTexte($pattern)
    {
        $sql = 'SELECT ip.id, ip.id_page, ip.title, ip.text, m.parent_id, m.url FROM paragraphes_page ip
         LEFT JOIN page m ON ip.id_page = m.id 
         WHERE ip.text REGEXP  :pattern';
        $em = $this->getEntityManager();
        $stmt = $em->getConnection()->executeQuery($sql, ['pattern' => $pattern]);
        return
            $stmt->fetchAllAssociative();
    }
}
