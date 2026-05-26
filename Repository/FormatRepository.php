<?php

/**
 * Handles database operations related to formats,
 * categories, and genres using PDO.
 */

class FormatRepository implements FormatRepositoryInterface
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        // Store database connection
        $this->db = $db;
    }

    // Get formats based on selected category
    function get_format_drop_down($category = null)
    {
        $result = $this->db->prepare(" SELECT DISTINCT LOWER(category) AS category, format FROM view_catalog WHERE (:category IS NULL OR LOWER(category) = LOWER(:category)) ORDER BY category, format");

        $result->bindValue(
            ':category',
            $category,
            $category === null ? PDO::PARAM_NULL : PDO::PARAM_STR
        );

        $result->execute();

        $format = array();

        while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
            $format[$row["category"]][] = $row["format"];
        }

        $result->closeCursor();

        return $format;
    }

    // Get all unique categories
    function get_category_drop_down()
    {
        $sql = " SELECT DISTINCT category FROM view_catalog ORDER BY category";

        $result = $this->db->prepare($sql);
        $result->execute();

        return $result->fetchAll(PDO::FETCH_COLUMN);
    }

    // Get genres based on selected category
    function get_genres_drop_down($category = null)
    {
        $result = $this->db->prepare(" SELECT DISTINCT LOWER(category) AS category, genre FROM view_catalog WHERE (:category IS NULL OR LOWER(category) = LOWER(:category)) ORDER BY category, genre");

        $result->bindValue(
            ':category',
            $category,
            $category === null ? PDO::PARAM_NULL : PDO::PARAM_STR
        );

        $result->execute();

        $genre = array();

        while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
            $genre[$row["category"]][] = $row["genre"];
        }

        $result->closeCursor();

        return $genre;
    }
}