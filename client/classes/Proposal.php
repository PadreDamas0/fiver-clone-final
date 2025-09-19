<?php  
/**
 * Class for handling Proposal-related operations.
 * Inherits CRUD methods from the Database class.
 */
class Proposal extends Database {
    /**
     * Creates a new Proposal.
     * @param int $user_id The user ID creating the proposal.
     * @param string $description The proposal description.
     * @param string $image The proposal image.
     * @param int $min_price The minimum price.
     * @param int $max_price The maximum price.
     * @param int|null $category_id The category ID.
     * @param int|null $subcategory_id The subcategory ID.
     * @return int The ID of the newly created Proposal.
     */
    public function createProposal($user_id, $description, $image, $min_price, $max_price, $category_id = null, $subcategory_id = null) {
        $sql = "INSERT INTO proposals (user_id, description, image, min_price, max_price, category_id, subcategory_id) VALUES (?, ?, ?, ?, ?, ?, ?)";
        return $this->executeNonQuery($sql, [$user_id, $description, $image, $min_price, $max_price, $category_id, $subcategory_id]);
    }

    /**
     * Retrieves Proposals from the database.
     * @param int|null $id The Proposal ID to retrieve, or null for all Proposals.
     * @return array
     */
    public function getProposals($id = null) {
        if ($id) {
            $sql = "SELECT p.*, u.*, c.category_name, s.subcategory_name,
                    p.date_added AS proposals_date_added
                    FROM proposals p 
                    JOIN fiverr_clone_users u ON p.user_id = u.user_id 
                    LEFT JOIN categories c ON p.category_id = c.category_id
                    LEFT JOIN subcategories s ON p.subcategory_id = s.subcategory_id
                    WHERE p.proposal_id = ?";
            return $this->executeQuerySingle($sql, [$id]);
        }
        $sql = "SELECT p.*, u.*, c.category_name, s.subcategory_name,
                p.date_added AS proposals_date_added
                FROM proposals p 
                JOIN fiverr_clone_users u ON p.user_id = u.user_id
                LEFT JOIN categories c ON p.category_id = c.category_id
                LEFT JOIN subcategories s ON p.subcategory_id = s.subcategory_id
                ORDER BY p.date_added DESC";
        return $this->executeQuery($sql);
    }

    /**
     * Retrieves proposals by category.
     * @param int $category_id The category ID.
     * @param int|null $subcategory_id Optional subcategory ID for filtering.
     * @return array
     */
    public function getProposalsByCategory($category_id, $subcategory_id = null) {
        if ($subcategory_id) {
            $sql = "SELECT p.*, u.*, c.category_name, s.subcategory_name,
                    p.date_added AS proposals_date_added
                    FROM proposals p 
                    JOIN fiverr_clone_users u ON p.user_id = u.user_id
                    LEFT JOIN categories c ON p.category_id = c.category_id
                    LEFT JOIN subcategories s ON p.subcategory_id = s.subcategory_id
                    WHERE p.category_id = ? AND p.subcategory_id = ?
                    ORDER BY p.date_added DESC";
            return $this->executeQuery($sql, [$category_id, $subcategory_id]);
        } else {
            $sql = "SELECT p.*, u.*, c.category_name, s.subcategory_name,
                    p.date_added AS proposals_date_added
                    FROM proposals p 
                    JOIN fiverr_clone_users u ON p.user_id = u.user_id
                    LEFT JOIN categories c ON p.category_id = c.category_id
                    LEFT JOIN subcategories s ON p.subcategory_id = s.subcategory_id
                    WHERE p.category_id = ?
                    ORDER BY p.date_added DESC";
            return $this->executeQuery($sql, [$category_id]);
        }
    }

    public function getProposalsByUserID($user_id) {
        $sql = "SELECT p.*, u.*, c.category_name, s.subcategory_name,
                p.date_added AS proposals_date_added
                FROM proposals p 
                JOIN fiverr_clone_users u ON p.user_id = u.user_id
                LEFT JOIN categories c ON p.category_id = c.category_id
                LEFT JOIN subcategories s ON p.subcategory_id = s.subcategory_id
                WHERE p.user_id = ?
                ORDER BY p.date_added DESC";
        return $this->executeQuery($sql, [$user_id]);
    }

    /**
     * Updates a Proposal.
     * @param string $description The new description.
     * @param int $min_price The new minimum price.
     * @param int $max_price The new maximum price.
     * @param int $proposal_id The proposal ID to update.
     * @param string $image The new image (optional).
     * @param int|null $category_id The new category ID (optional).
     * @param int|null $subcategory_id The new subcategory ID (optional).
     * @return int The number of affected rows.
     */
    public function updateProposal($description, $min_price, $max_price, $proposal_id, $image="", $category_id = null, $subcategory_id = null) {
        if (!empty($image)) {
            $sql = "UPDATE proposals SET description = ?, image = ?, min_price = ?, max_price = ?, category_id = ?, subcategory_id = ? WHERE proposal_id = ?";
            return $this->executeNonQuery($sql, [$description, $image, $min_price, $max_price, $category_id, $subcategory_id, $proposal_id]);
        }
        else {
            $sql = "UPDATE proposals SET description = ?, min_price = ?, max_price = ?, category_id = ?, subcategory_id = ? WHERE proposal_id = ?";
            return $this->executeNonQuery($sql, [$description, $min_price, $max_price, $category_id, $subcategory_id, $proposal_id]);  
        }
    }

    public function addViewCount($proposal_id) {
        $sql = "UPDATE proposals SET view_count = view_count + 1 WHERE proposal_id = ?";
        return $this->executeNonQuery($sql, [$proposal_id]);
    }

    
    /**
     * Deletes a Proposal.
     * @param int $id The Proposal ID to delete.
     * @return int The number of affected rows.
     */
    public function deleteProposal($id) {
        $sql = "DELETE FROM proposals WHERE proposal_id = ?";
        return $this->executeNonQuery($sql, [$id]);
    }
}
?>
