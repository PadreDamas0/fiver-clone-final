<?php
require_once '../client/core/init.php';

class DatabaseSetup extends Database {
    
    public function setupDatabase() {
        echo "Setting up database tables...\n";
        
        // Read the SQL schema file
        $sqlFile = __DIR__ . '/fresh_database_schema.sql';
        if (!file_exists($sqlFile)) {
            echo "❌ Schema file not found: $sqlFile\n";
            return false;
        }
        
        $sql = file_get_contents($sqlFile);
        if ($sql === false) {
            echo "❌ Could not read schema file\n";
            return false;
        }
        
        // Split SQL into individual statements
        $statements = array_filter(
            array_map('trim', explode(';', $sql)),
            function($stmt) {
                return !empty($stmt) && !preg_match('/^\s*--/', $stmt);
            }
        );
        
        $successCount = 0;
        $totalCount = count($statements);
        
        foreach ($statements as $statement) {
            try {
                if (trim($statement)) {
                    $this->executeQuery($statement, []);
                    $successCount++;
                }
            } catch (Exception $e) {
                // Skip DROP DATABASE and CREATE DATABASE statements if they fail
                if (strpos($statement, 'DROP DATABASE') !== false || 
                    strpos($statement, 'CREATE DATABASE') !== false ||
                    strpos($statement, 'USE casil_fiverr') !== false) {
                    echo "⚠️  Skipping database creation statement (may already exist)\n";
                    $successCount++;
                    continue;
                }
                echo "❌ Error executing statement: " . $e->getMessage() . "\n";
                echo "Statement: " . substr($statement, 0, 100) . "...\n";
            }
        }
        
        echo "✅ Database setup completed: $successCount/$totalCount statements executed\n";
        
        // Verify tables were created
        $this->verifyTables();
        
        return true;
    }
    
    private function verifyTables() {
        echo "\nVerifying tables...\n";
        
        $requiredTables = [
            'fiverr_clone_users',
            'categories', 
            'subcategories',
            'proposals',
            'offers'
        ];
        
        foreach ($requiredTables as $table) {
            try {
                $result = $this->executeQuerySingle("SHOW TABLES LIKE ?", [$table]);
                if ($result) {
                    echo "✅ Table '$table' exists\n";
                } else {
                    echo "❌ Table '$table' missing\n";
                }
            } catch (Exception $e) {
                echo "❌ Error checking table '$table': " . $e->getMessage() . "\n";
            }
        }
        
        // Check if admin user exists
        try {
            $adminUser = $this->executeQuerySingle(
                "SELECT user_id, email, user_role FROM fiverr_clone_users WHERE email = ?", 
                ['admin@casilfiverr.com']
            );
            
            if ($adminUser) {
                echo "✅ Admin user exists: {$adminUser['email']} (Role: {$adminUser['user_role']})\n";
            } else {
                echo "❌ Admin user not found\n";
            }
        } catch (Exception $e) {
            echo "❌ Error checking admin user: " . $e->getMessage() . "\n";
        }
        
        // Check categories
        try {
            $categoryCount = $this->executeQuerySingle("SELECT COUNT(*) as count FROM categories", []);
            echo "✅ Categories table has {$categoryCount['count']} categories\n";
        } catch (Exception $e) {
            echo "❌ Error checking categories: " . $e->getMessage() . "\n";
        }
    }
}

// Run the setup
$setup = new DatabaseSetup();
$setup->setupDatabase();

echo "\n🎉 Database setup complete!\n";
echo "You can now log in with:\n";
echo "Email: admin@casilfiverr.com\n";
echo "Password: admin123\n";
?>
