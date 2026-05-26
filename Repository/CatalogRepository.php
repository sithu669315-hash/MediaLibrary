<?php

/**
 * Handles catalog database operations using PDO
 * and communicates with stored procedures.
 */

class CatalogRepository implements CatalogRepositoryInterface
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        // Store database connection
        $this->db = $db;
    }

    // Get total catalog item count
    function getcatalog_count($category = null, $search = null)
    {
        $search = !empty($search) ? $search : null;
        $category = !empty($category) ? $category : null;

        $result = $this->db->prepare(" SELECT COUNT(DISTINCT vc.media_id) AS total FROM view_catalog vc WHERE (:search IS NULL OR :search = '' OR vc.title LIKE CONCAT('%', :search, '%') OR EXISTS (SELECT 1 FROM Media_People mp JOIN People p ON p.people_id = mp.people_id WHERE mp.media_id = vc.media_id AND p.fullname LIKE CONCAT('%', :search, '%'))) AND (:category IS NULL OR LOWER(vc.category) = LOWER(:category))"); // prepare for sql injection 

        $result->bindValue(
            ':search',
            $search,
            $search === null ? PDO::PARAM_NULL : PDO::PARAM_STR
        );

        $result->bindValue(
            ':category',
            $category,
            $category === null ? PDO::PARAM_NULL : PDO::PARAM_STR
        );

        $result->execute();

        $count = $result->fetchColumn();

        $result->nextRowset();
        $result->closeCursor();

        return $count;
    }

    // Get complete catalog list with pagination
    function get_full_catalog($limit = null, $offset = 0)
    {
        $result = $this->db->prepare(" SELECT media_id, title, category, img FROM view_catalog ORDER BY REPLACE(REPLACE(REPLACE(title, 'The ', ''), 'An ', ''), 'A ', '') LIMIT ? OFFSET ?");

        $result->bindParam(
            1,
            $limit,
            $limit === null ? PDO::PARAM_NULL : PDO::PARAM_INT
        );

        $result->bindParam(2, $offset, PDO::PARAM_INT);

        $result->execute();

        $catalog = $result->fetchAll();

        $result->closeCursor();

        return $catalog;
    }

    // Get catalog items by category
    function get_category_catalog($category, $limit = null, $offset = 0)
    {
        $result = $this->db->prepare(" SELECT media_id, title, category, img FROM view_catalog WHERE LOWER(category) = LOWER(?) ORDER BY REPLACE(REPLACE(REPLACE(title, 'The ', ''), 'An ', ''), 'A ', '') LIMIT ? OFFSET ?");

        $result->bindParam(1, $category, PDO::PARAM_STR);

        $result->bindParam(
            2,
            $limit,
            $limit === null ? PDO::PARAM_NULL : PDO::PARAM_INT
        );

        $result->bindParam(3, $offset, PDO::PARAM_INT);

        $result->execute();

        $catalog = $result->fetchAll();

        $result->closeCursor();

        return $catalog;
    }


    // Search catalog items by keyword and category
    function get_search_catalog($search, $category = null, $limit = null, $offset = 0)
    {
        $search = ($search === '' ? null : $search);
        $category = ($category === '' ? null : $category);

        $result = $this->db->prepare(" SELECT DISTINCT vc.media_id, vc.title, vc.category, vc.img FROM view_catalog vc WHERE (? IS NULL OR ? = '' OR vc.title LIKE CONCAT('%', ?, '%') OR EXISTS (SELECT 1 FROM Media_People mp JOIN People p ON p.people_id = mp.people_id WHERE mp.media_id = vc.media_id AND p.fullname LIKE CONCAT('%', ?, '%'))) AND (? IS NULL OR LOWER(vc.category) = LOWER(?)) ORDER BY REPLACE(REPLACE(REPLACE(vc.title, 'The ', ''), 'An ', ''), 'A ', '') LIMIT ? OFFSET ?");

        $searchType = $search === null ? PDO::PARAM_NULL : PDO::PARAM_STR;
        $categoryType = $category === null ? PDO::PARAM_NULL : PDO::PARAM_STR;

        $result->bindValue(1, $search, $searchType);
        $result->bindValue(2, $search, $searchType);
        $result->bindValue(3, $search, $searchType);
        $result->bindValue(4, $search, $searchType);
        $result->bindValue(5, $category, $categoryType);
        $result->bindValue(6, $category, $categoryType);
        $result->bindValue(7, $limit, PDO::PARAM_INT);
        $result->bindValue(8, $offset, PDO::PARAM_INT);

        $result->execute();

        $catalog = $result->fetchAll();

        $result->nextRowset();
        $result->closeCursor();

        return $catalog;
    }

    // Get random catalog items
    function get_random_catalog()
    {
        $result = $this->db->query(" SELECT * FROM view_random ");

        $catalog = $result->fetchAll();

        return $catalog;
    }

    // Get detailed information for a single item
    function get_single_item($id)
    {
        $result = $this->db->prepare("CALL sp_get_item_full_detail (?)");

        $result->bindParam(1, $id, PDO::PARAM_INT);

        $result->execute();

        $item = $result->fetch(PDO::FETCH_ASSOC);

        // Return null if item does not exist
        if ($item === false) {
            $result->closeCursor();
            return null;
        }

        $result->nextRowset();

        // Load related people data (actors, authors, etc.)
        while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
            $item[strtolower($row['role'])][] = $row['fullname'];
        }

        $result->closeCursor();

        return $item;
    }
}
