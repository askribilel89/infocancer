<?php

namespace App\Repository;

use Doctrine\ORM\Query\Expr\Join;

use App\Entity\Page;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Page>
 *
 * @method Page|null find($id, $lockMode = null, $lockVersion = null)
 * @method Page|null findOneBy(array $criteria, array $orderBy = null)
 * @method Page[]    findAll()
 * @method Page[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class PageRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Page::class);
    }

    public function save(Page $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(Page $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function findByFirstSlugOrSecondSlug($newUrl, $id = null)
    {
        $qb = $this->createQueryBuilder('m');
        $qb->where('m.firstSlug = :newUrl')
            ->orWhere('m.secondSlug = :newUrl')
            ->setParameter('newUrl', $newUrl);
        if ($id !== null) {
            $qb->andWhere('m.id != :id')
                ->setParameter('id', $id);
        }


        return $qb->getQuery()->getResult();
    }



    /**
     * Get the menu if level different 6
     *
     * @return array
     */
    public function getKeyValuePage(): array
    {
        return $this->createQueryBuilder('i')
            ->select('i.id', 'i.libelle', 'i.parentId')
            ->where('i.level != 6')
            // ->andWhere('i.online = 1')
            ->orderBy('i.id', 'ASC')
            ->getQuery()
            ->getArrayResult();
    }

    public function getMenuByLibelle() //todo remove this
    {
        return $this->createQueryBuilder('i')
            ->andWhere('i.libelle = :libelle')
            ->setParameter('libelle', 'Accueil')
            ->getQuery()
            ->getOneOrNullResult();
    }

    public function findMenuByLevel($level)
    {
        return $this->createQueryBuilder('i')
            ->where('i.level = :level')
            ->setParameter('level', $level)
            ->orderBy('i.ordre', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function findMenuByLevelAndStatus($level, $online)
    {
        return $this->createQueryBuilder('i')
            ->where('i.level = :level')
            ->andWhere('i.online = :online')
            ->setParameter('level', $level)
            ->setParameter('online', $online)
            ->orderBy('i.ordre', 'ASC')
            ->getQuery()
            ->getArrayResult();
    }

    public function findMenuByLevelAndStatusAndParentId($level, $online, $parentId)
    {
        return $this->createQueryBuilder('i')
            ->where('i.level = :level')
            ->andWhere('i.online = :online')
            ->andWhere('i.parentId = :parentId')
            ->setParameter('level', $level)
            ->setParameter('online', $online)
            ->setParameter('parentId', $parentId)
            ->orderBy('i.ordre', 'ASC')
            ->getQuery()
            ->getArrayResult();
    }

    public function findById($id)
    {
        return $this->createQueryBuilder('i')
            ->where('i.id = :id')
            ->setParameter('id', $id)
            ->getQuery()
            ->getOneOrNullResult();
    }

    public function findLastOrderMenuByLevel($level)
    {
        $res = $this->createQueryBuilder('i')
            ->select('i.ordre')
            ->where('i.level = :level')
            ->setParameter('level', $level)
            ->orderBy('i.ordre', 'DESC')
            ->getQuery()
            ->getSingleColumnResult();
        if (!empty($res)) {
            return $res[0];
        }
        return null;
    }

    public function getAllMenus()
    {
        return $this->createQueryBuilder('i')
            ->getQuery()
            ->getArrayResult();
    }

    /**
     * Return array menus with  page not scientific
     *
     */
    public function getAllMenusWithoutPageNS()
    {
        return $this->createQueryBuilder('i')
            ->where('i.pageType != :type')
            ->andWhere('i.parentId is not null')
            ->setParameter('type', 'non_scientifique')
            ->getQuery()
            ->getArrayResult();
    }

    public function getMenuByLevelOne($level)
    {
        return $this->createQueryBuilder('i')
            ->where('i.pageType != :type')
            ->andWhere('i.parentId = :parentId')
            ->andWhere('i.level = :level')
            ->setParameter('level', $level)
            ->setParameter('parentId', 0)
            ->setParameter('type', 'non_scientifique')
            ->orderBy('i.ordre', 'ASC')
            ->getQuery()
            ->getArrayResult();
    }

    public function getMenuByLevelDiffOne($level)
    {
        return $this->createQueryBuilder('i')
            ->where('i.pageType != :type')
            ->andWhere('i.parentId is not null')->andWhere('i.level = :level')
            ->setParameter('level', $level)
            ->setParameter('type', 'non_scientifique')
            ->orderBy('i.ordre', 'ASC')
            ->getQuery()
            ->getArrayResult();
    }

    public function getAllMenusWithoutPageNSAndActive()
    {
        return $this->createQueryBuilder('i')
            ->where('i.pageType != :type')
            ->andWhere('i.online = true')
            ->andWhere('i.parentId is not null')
            ->setParameter('type', 'non_scientifique')
            ->getQuery()
            ->getArrayResult();
    }

    public function getAllMenusWithOrder()
    {
        return $this->createQueryBuilder('i')
            ->orderBy('i.ordre', 'ASC')
            ->getQuery()
            ->getArrayResult();
    }

    public function getNbrDuplicateMenu($id)
    {
        return $this->createQueryBuilder('i')
            ->select('i.nbrDuplicate')
            ->where('i.id = :id')
            ->setParameter('id', $id)
            ->getQuery()
            ->getOneOrNullResult();
    }

    public function findLastPosts()
    {
        return $this->createQueryBuilder('i')
            ->where('i.pageType = :typePage')
            ->setParameter(':typePage', 'simple')
            ->orderBy('i.lastModif', 'DESC')
            ->setMaxResults(3)
            ->getQuery()
            ->getArrayResult();
    }

    public function findLastPostsOfPageIsonlineOrderByLastModifDescAndOrderByPargs($limit)
    {

        $subquery = $this->createQueryBuilder('sub_i')
            ->select('sub_i.id')
            ->where('sub_i.online = true')
            ->andWhere('sub_i.parentId != 0')
            ->andWhere('sub_i.lastModif IS NOT NULL')
            ->orderBy('sub_i.lastModif', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getScalarResult();

        $menuIds = array_column($subquery, 'id');


        return $this->createQueryBuilder('i')
            ->select('i', 'paragraphes')
            ->leftJoin('i.paragraphes', 'paragraphes')
            ->where('i.online = true')
            ->andWhere('i.parentId != 0')
            ->andWhere('i.id IN (:menuIds)')
            ->setParameter('menuIds', $menuIds)
            ->orderBy('i.lastModif', 'DESC')
            ->addOrderBy('paragraphes.ordre', 'ASC')
            ->getQuery()
            ->getArrayResult();
    }

    public function findLastPostsOfPageIsonlineOrderByLastModifDescAndOrderByPargsAndInfoUser($limit)
    {

        $subquery = $this->createQueryBuilder('sub_i')
            ->select('sub_i.id')
            ->where('sub_i.online = true')
            ->andWhere('sub_i.parentId != 0')
            ->andWhere('sub_i.lastModif IS NOT NULL')
            ->orderBy('sub_i.lastModif', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getScalarResult();

        $menuIds = array_column($subquery, 'id');


        return $this->createQueryBuilder('i')
            ->select('i', 'paragraphes', 'user')
            ->leftJoin('i.paragraphes', 'paragraphes')
            ->leftJoin('i.actionBy', 'user')
            ->where('i.online = true')
            ->andWhere('i.parentId != 0')
            ->andWhere('i.id IN (:menuIds)')
            ->setParameter('menuIds', $menuIds)
            ->orderBy('i.lastModif', 'DESC')
            ->addOrderBy('paragraphes.ordre', 'ASC')
            ->getQuery()
            ->getArrayResult();
    }

    /**
     * *Get the menu from level 1 to limit level
     *
     */
    public function fetchMenuToMaxAnyLevel($parentId, $limit, ?string $from, $level = 1)
    {
        if ($from) {
            $sql = 'WITH RECURSIVE menus AS (
            SELECT id, libelle, url, parent_id, ordre,  :level AS level

            FROM page
            WHERE id = :parentId

            UNION ALL

            SELECT c.id, c.libelle, c.url, c.parent_id, c.ordre, ct.level + 1 AS level

            FROM menus AS ct
            INNER JOIN page AS c ON ct.id = c.parent_id
            WHERE ct.level < :limit
        )
        SELECT id, libelle, url, parent_id, ordre, level  FROM menus ORDER BY level ASC , ordre ASC

        ';
        } else {
            $sql = 'WITH RECURSIVE menus AS (
            SELECT id, libelle, url, parent_id, ordre,  :level AS level

            FROM page
            WHERE id = :parentId
          AND online = true

            UNION ALL

            SELECT c.id, c.libelle, c.url, c.parent_id, c.ordre, ct.level + 1 AS level

            FROM menus AS ct
            INNER JOIN page AS c ON ct.id = c.parent_id
            WHERE ct.level < :limit
            AND online = true
        )
        SELECT id, libelle, url, parent_id, ordre, level  FROM menus ORDER BY level ASC , ordre ASC

        ';
        }


        $em = $this->getEntityManager();
        $stmt = $em->getConnection()->executeQuery($sql, ['parentId' => $parentId, 'limit' => $limit, 'level' => $level]);

        return $stmt->fetchAllAssociative();
    }

    public function fetchStructureFromChildToParent($parentId, $url, ?string $from)
    {
        if ($from) {
            $sql = 'WITH RECURSIVE MenuHierarchy AS (
            SELECT  id, libelle, url, parent_id, ordre,  level
            FROM page
            WHERE url = :url AND parent_id = :parentId
            UNION ALL
            SELECT m.id, m.libelle, m.url, m.parent_id, m.ordre, m.level
            FROM page m
            JOIN MenuHierarchy mh ON m.id = mh.parent_id
          )
          SELECT id, libelle, url, parent_id, ordre, level
          FROM MenuHierarchy ORDER BY level ASC , ordre ASC;
        ';
        } else {
            $sql = 'WITH RECURSIVE MenuHierarchy AS (
            SELECT  id, libelle, url, parent_id, ordre,  level
            FROM page
            WHERE url = :url AND parent_id = :parentId
            AND online = true -- Start with the child with the given URL and perid
            UNION ALL
            SELECT m.id, m.libelle, m.url, m.parent_id, m.ordre, m.level
            FROM page m
            JOIN MenuHierarchy mh ON m.id = mh.parent_id
          )
          SELECT id, libelle, url, parent_id, ordre, level
          FROM MenuHierarchy ORDER BY level ASC , ordre ASC;
        ';
        }
        $em = $this->getEntityManager();
        $stmt = $em->getConnection()->executeQuery($sql, ['parentId' => $parentId, 'url' => $url]);

        return $stmt->fetchAllAssociative();
    }

    public function fetchStructureFromChildToParentOfBreadcrumb($parentId, $url, ?string $from)
    {
        if ($from) {
            $sql = 'WITH RECURSIVE MenuHierarchy AS (
    SELECT  id, libelle, url, parent_id, ordre, level, title_banner
    FROM page
    WHERE url = :url AND parent_id = :parentId
    UNION ALL
    SELECT m.id, m.libelle, m.url, m.parent_id, m.ordre, m.level, m.title_banner
    FROM page m
    JOIN MenuHierarchy mh ON m.id = mh.parent_id
)
SELECT mh.id, mh.libelle, mh.url, mh.parent_id, mh.ordre, mh.level,  mh.title_banner, COUNT(ip.id) AS paragraph_count
FROM MenuHierarchy mh
LEFT JOIN paragraphes_page ip ON mh.id = ip.id_page
GROUP BY mh.id, mh.libelle, mh.url, mh.parent_id, mh.ordre, mh.level ,  mh.title_banner
ORDER BY mh.level ASC, mh.ordre ASC;     ';
        } else {
            $sql = 'WITH RECURSIVE MenuHierarchy AS (
    SELECT  id, libelle, url, parent_id, ordre, level, title_banner
    FROM page
    WHERE url = :url AND parent_id = :parentId
    AND online = true -- Start with the child with the given URL and parent_id
    UNION ALL
    SELECT m.id, m.libelle, m.url, m.parent_id, m.ordre, m.level, m.title_banner
    FROM page m
    JOIN MenuHierarchy mh ON m.id = mh.parent_id
)
SELECT mh.id, mh.libelle, mh.url, mh.parent_id, mh.ordre, mh.level,  mh.title_banner, COUNT(ip.id) AS paragraph_count
FROM MenuHierarchy mh
LEFT JOIN paragraphes_page ip ON mh.id = ip.id_page
GROUP BY mh.id, mh.libelle, mh.url, mh.parent_id, mh.ordre, mh.level ,  mh.title_banner
ORDER BY mh.level ASC, mh.ordre ASC;     ';
        }
        $em = $this->getEntityManager();
        $stmt = $em->getConnection()->executeQuery($sql, ['parentId' => $parentId, 'url' => $url]);

        return $stmt->fetchAllAssociative();
    }

    public function fetchStructureFromChildToParentForBo($parentId, $url)
    {
        $sql = 'WITH RECURSIVE MenuHierarchy AS (
            SELECT  id, libelle, url, parent_id, ordre,  level
            FROM page
            WHERE url = :url AND parent_id = :parentId
            UNION ALL
            SELECT m.id, m.libelle, m.url, m.parent_id, m.ordre, m.level
            FROM page m
            JOIN MenuHierarchy mh ON m.id = mh.parent_id
          )
          SELECT id, libelle, url, parent_id, ordre, level
          FROM MenuHierarchy ORDER BY level ASC , ordre ASC;
        ';
        $em = $this->getEntityManager();
        $stmt = $em->getConnection()->executeQuery($sql, ['parentId' => $parentId, 'url' => $url]);

        return $stmt->fetchAllAssociative();
    }

    public function findOneMenuByCritere($criter, $value)
    {
        return $this->createQueryBuilder('c')
            ->where('c.' . $criter . ' = :' . $criter)
            ->setParameter($criter, $value)
            ->getQuery()
            ->getOneOrNullResult();
    }

    public function findMenusByUrl($url)
    {
        return $this->createQueryBuilder('c')
            ->where('c.url = :url')
            ->setParameter('url', $url)
            ->getQuery()
            ->getArrayResult();
    }

    public function findOneMenuByCritereAndGetInfosAndOrderByAscContent($criter, $value)
    {
        return $this->createQueryBuilder('i')
            ->select('i', 'paragraphes', 'metas', 'medias')
            ->leftJoin('i.paragraphes', 'paragraphes')
            ->leftJoin('i.metas', 'metas')
            ->leftJoin('paragraphes.images', 'medias')
            ->where('i.' . $criter . ' = :' . $criter)
            // ->andWhere('paragraphes.id IS NOT NULL OR metas.id IS NOT NULL')
            ->setParameter($criter, $value)
            ->orderBy('paragraphes.ordre', 'ASC')
            ->addOrderBy('medias.ordre', 'ASC')
            ->getQuery()
            ->getArrayResult();
    }

    //    public function findOneBySomeField($value): ?Page
    //    {
    //        return $this->createQueryBuilder('i')
    //            ->andWhere('i.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }

    public function updateManyPages($ids)
    {
        $queryBuilder = $this->createQueryBuilder('i');

        $queryBuilder
            ->update(Page::class, 'i')
            ->where('i.id IN (:ids)')
            ->set('i.parentId', ':parentId')
            ->set('i.level', ':level')
            ->set('i.ordre', ':ordre')
            ->setParameter('ids', $ids)
            ->setParameter('parentId', null)
            ->setParameter('level', null)
            ->setParameter('ordre', 0)
            ->getQuery()
            ->execute();

        return $queryBuilder;
    }

    public function findAllPrincipalePages()
    {
        return $this->createQueryBuilder('i')
            ->where('i.online = true')
            ->andWhere('i.parentId = 0')
            ->orderBy('i.ordre', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function findIdsParentsIsOnlineAndNotParentIdAndWithOrder()
    {
        $idsParents = [];
        $ids = $this->createQueryBuilder('i')
            ->select('i.id', )
            ->where('i.online = true')
            ->andWhere('i.parentId = 0')
            ->orderBy('i.ordre', 'ASC')
            ->getQuery()
            ->getResult();
        if (!empty($ids)) {
            foreach ($ids as $id) {
                $idsParents[] = $id['id'];
            }
        }

        return $idsParents;
    }

    public function findChildrenIsOnlineWithParentId($parentId)
    {
        return $this->createQueryBuilder('i')
            ->where('i.parentId = :parentId')
            ->andWhere('i.online = true')
            ->setParameter('parentId', $parentId)
            ->orderBy('i.ordre', 'ASC')
            ->getQuery()
            ->getArrayResult();
    }

    public function findChildrenIsNotOnlineWithParentId($parentId)
    {
        return $this->createQueryBuilder('i')
            ->where('i.parentId = :parentId')
            ->setParameter('parentId', $parentId)
            ->orderBy('i.ordre', 'ASC')
            ->getQuery()
            ->getArrayResult();
    }
}
/* ALTER TABLE your_entity_table
ADD FULLTEXT INDEX fulltext_index_name (title, text); */