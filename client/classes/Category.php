<?php  
/**
 * Class for handling Category-related operations.
 * Inherits CRUD methods from the Database class.
 */
class Category extends Database {

    /**
     * Creates a new category.
     * @param string $category_name The category name.
     * @param string $description The category description.
     * @return bool True on success, false on failure.
     */
    public function createCategory($category_name, $description = '') {
        $sql = "INSERT INTO categories (category_name, description) VALUES (?, ?)";
        try {
            return $this->executeNonQuery($sql, [$category_name, $description]);
        } catch (\PDOException $e) {
            return false;
        }
    }

    /**
     * Retrieves categories from the database.
     * @param int|null $category_id The category ID to retrieve, or null for all categories.
     * @return array
     */
    public function getCategories($category_id = null) {
        if ($category_id) {
            $sql = "SELECT * FROM categories WHERE category_id = ?";
            return $this->executeQuerySingle($sql, [$category_id]);
        }
        $sql = "SELECT * FROM categories ORDER BY category_name ASC";
        return $this->executeQuery($sql);
    }

    /**
     * Updates a category.
     * @param int $category_id The category ID to update.
     * @param string $category_name The new category name.
     * @param string $description The new description.
     * @return bool True on success, false on failure.
     */
    public function updateCategory($category_id, $category_name, $description = '') {
        $sql = "UPDATE categories SET category_name = ?, description = ? WHERE category_id = ?";
        return $this->executeNonQuery($sql, [$category_name, $description, $category_id]);
    }

    /**
     * Deletes a category.
     * @param int $category_id The category ID to delete.
     * @return bool True on success, false on failure.
     */
    public function deleteCategory($category_id) {
        $sql = "DELETE FROM categories WHERE category_id = ?";
        return $this->executeNonQuery($sql, [$category_id]);
    }

    /**
     * Checks if a category name already exists.
     * @param string $category_name The category name to check.
     * @param int|null $exclude_id Category ID to exclude from check (for updates).
     * @return bool True if exists, false otherwise.
     */
    public function categoryExists($category_name, $exclude_id = null) {
        if ($exclude_id) {
            $sql = "SELECT COUNT(*) as count FROM categories WHERE category_name = ? AND category_id != ?";
            $result = $this->executeQuerySingle($sql, [$category_name, $exclude_id]);
        } else {
            $sql = "SELECT COUNT(*) as count FROM categories WHERE category_name = ?";
            $result = $this->executeQuerySingle($sql, [$category_name]);
        }
        return $result['count'] > 0;
    }
}
?>
