<?php  
/**
 * Class for handling Subcategory-related operations.
 * Inherits CRUD methods from the Database class.
 */
class Subcategory extends Database {

    /**
     * Creates a new subcategory.
     * @param int $category_id The parent category ID.
     * @param string $subcategory_name The subcategory name.
     * @param string $description The subcategory description.
     * @return bool True on success, false on failure.
     */
    public function createSubcategory($category_id, $subcategory_name, $description = '') {
        $sql = "INSERT INTO subcategories (category_id, subcategory_name, description) VALUES (?, ?, ?)";
        try {
            return $this->executeNonQuery($sql, [$category_id, $subcategory_name, $description]);
        } catch (\PDOException $e) {
            return false;
        }
    }

    /**
     * Retrieves subcategories from the database.
     * @param int|null $subcategory_id The subcategory ID to retrieve, or null for all.
     * @param int|null $category_id Filter by category ID.
     * @return array
     */
    public function getSubcategories($subcategory_id = null, $category_id = null) {
        if ($subcategory_id) {
            $sql = "SELECT s.*, c.category_name 
                    FROM subcategories s 
                    JOIN categories c ON s.category_id = c.category_id 
                    WHERE s.subcategory_id = ?";
            return $this->executeQuerySingle($sql, [$subcategory_id]);
        }
        
        if ($category_id) {
            $sql = "SELECT s.*, c.category_name 
                    FROM subcategories s 
                    JOIN categories c ON s.category_id = c.category_id 
                    WHERE s.category_id = ? 
                    ORDER BY s.subcategory_name ASC";
            return $this->executeQuery($sql, [$category_id]);
        }
        
        $sql = "SELECT s.*, c.category_name 
                FROM subcategories s 
                JOIN categories c ON s.category_id = c.category_id 
                ORDER BY c.category_name ASC, s.subcategory_name ASC";
        return $this->executeQuery($sql);
    }

    /**
     * Updates a subcategory.
     * @param int $subcategory_id The subcategory ID to update.
     * @param int $category_id The parent category ID.
     * @param string $subcategory_name The new subcategory name.
     * @param string $description The new description.
     * @return bool True on success, false on failure.
     */
    public function updateSubcategory($subcategory_id, $category_id, $subcategory_name, $description = '') {
        $sql = "UPDATE subcategories SET category_id = ?, subcategory_name = ?, description = ? WHERE subcategory_id = ?";
        return $this->executeNonQuery($sql, [$category_id, $subcategory_name, $description, $subcategory_id]);
    }

    /**
     * Deletes a subcategory.
     * @param int $subcategory_id The subcategory ID to delete.
     * @return bool True on success, false on failure.
     */
    public function deleteSubcategory($subcategory_id) {
        $sql = "DELETE FROM subcategories WHERE subcategory_id = ?";
        return $this->executeNonQuery($sql, [$subcategory_id]);
    }

    /**
     * Checks if a subcategory name already exists within a category.
     * @param int $category_id The category ID.
     * @param string $subcategory_name The subcategory name to check.
     * @param int|null $exclude_id Subcategory ID to exclude from check (for updates).
     * @return bool True if exists, false otherwise.
     */
    public function subcategoryExists($category_id, $subcategory_name, $exclude_id = null) {
        if ($exclude_id) {
            $sql = "SELECT COUNT(*) as count FROM subcategories WHERE category_id = ? AND subcategory_name = ? AND subcategory_id != ?";
            $result = $this->executeQuerySingle($sql, [$category_id, $subcategory_name, $exclude_id]);
        } else {
            $sql = "SELECT COUNT(*) as count FROM subcategories WHERE category_id = ? AND subcategory_name = ?";
            $result = $this->executeQuerySingle($sql, [$category_id, $subcategory_name]);
        }
        return $result['count'] > 0;
    }
}
?>
