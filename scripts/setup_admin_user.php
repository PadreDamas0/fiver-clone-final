<?php
require_once '../client/classes/Database.php';
require_once '../client/classes/User.php';

class AdminSetupHelper extends Database {
    public function checkAdminExists($email) {
        $sql = "SELECT COUNT(*) as count FROM fiverr_clone_users WHERE email = ?";
        return $this->executeQuerySingle($sql, [$email]);
    }
    
    public function updateAdminPassword($email, $password) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $sql = "UPDATE fiverr_clone_users SET password = ?, user_role = 'fiverr_administrator' WHERE email = ?";
        return $this->executeNonQuery($sql, [$hashed_password, $email]);
    }
    
    public function checkCategoriesCount() {
        $sql = "SELECT COUNT(*) as count FROM fiverr_clone_categories";
        return $this->executeQuerySingle($sql, []);
    }
    
    public function createCategory($name, $description) {
        $sql = "INSERT INTO fiverr_clone_categories (category_name, category_description) VALUES (?, ?)";
        return $this->executeNonQuery($sql, [$name, $description]);
    }
}

$helper = new AdminSetupHelper();
$userObj = new User();

echo "Setting up admin user...\n";

// Check if admin user already exists
$result = $helper->checkAdminExists('admin@casilfiverr.com');

if ($result['count'] > 0) {
    echo "Admin user already exists. Updating password...\n";
    
    // Update existing admin user with new hashed password
    $helper->updateAdminPassword('admin@casilfiverr.com', 'admin123');
    echo "Admin user updated successfully!\n";
} else {
    echo "Creating new admin user...\n";
    
    // Create new admin user
    $success = $userObj->registerUser(
        'admin',                    // username
        'admin@casilfiverr.com',   // email
        'admin123',                // password (will be hashed)
        '1234567890',              // contact_number
        1,                         // is_client
        'fiverr_administrator'     // user_role
    );
    
    if ($success) {
        echo "Admin user created successfully!\n";
    } else {
        echo "Failed to create admin user.\n";
    }
}

// Verify the admin user exists and can authenticate
echo "\nVerifying admin login...\n";
$loginSuccess = $userObj->loginUser('admin@casilfiverr.com', 'admin123');

if ($loginSuccess) {
    echo "✓ Admin login verification successful!\n";
    echo "✓ Admin can now log in with:\n";
    echo "  Email: admin@casilfiverr.com\n";
    echo "  Password: admin123\n";
} else {
    echo "✗ Admin login verification failed!\n";
}

// Also create some sample categories if they don't exist
echo "\nSetting up sample categories...\n";

// Check if categories exist
$result = $helper->checkCategoriesCount();

if ($result['count'] == 0) {
    echo "Creating sample categories...\n";
    
    // Insert sample categories
    $categories = [
        ['Graphics & Design', 'Creative services for visual content'],
        ['Digital Marketing', 'Online marketing and promotion services'],
        ['Writing & Translation', 'Content creation and language services'],
        ['Video & Animation', 'Video production and motion graphics'],
        ['Programming & Tech', 'Software development and technical services']
    ];
    
    foreach ($categories as $cat) {
        $helper->createCategory($cat[0], $cat[1]);
    }
    
    echo "Sample categories created!\n";
} else {
    echo "Categories already exist.\n";
}

echo "\nSetup complete!\n";
?>
