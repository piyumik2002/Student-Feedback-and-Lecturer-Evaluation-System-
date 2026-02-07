<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'feedback_system');

// Fix passwords in database (updates placeholder hashes with correct ones)
function fixPasswords($conn) {
    // Old placeholder hash that needs to be replaced
    $oldHash = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';
    
    // Password mappings
    $passwords = [
        'admin' => 'admin123',
        'lecturer1' => 'lecturer123',
        'student1' => 'student123',
        'student2' => 'student123',
        'student3' => 'student123',
        'student4' => 'student123'
    ];
    
    foreach ($passwords as $username => $password) {
        // Check if user has the old placeholder hash
        $stmt = $conn->prepare("SELECT password FROM users WHERE username = ? AND password = ?");
        if ($stmt) {
            $stmt->bind_param("ss", $username, $oldHash);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows > 0) {
                // Update with correct hash
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                $updateStmt = $conn->prepare("UPDATE users SET password = ? WHERE username = ?");
                if ($updateStmt) {
                    $updateStmt->bind_param("ss", $hashedPassword, $username);
                    $updateStmt->execute();
                    $updateStmt->close();
                }
            }
            $stmt->close();
        }
    }
}

// Setup database schema
function setupDatabaseSchema($conn) {
    $schemaWasEmpty = false;
    
    // Check if users table exists
    $result = $conn->query("SHOW TABLES LIKE 'users'");
    if ($result->num_rows > 0) {
        // Check if we need to fix passwords
        fixPasswords($conn);
        return true; // Schema already exists
    }
    
    $schemaWasEmpty = true;
    
    // Read and execute schema file
    $schemaFile = __DIR__ . '/../database/schema.sql';
    if (!file_exists($schemaFile)) {
        die("Schema file not found: " . $schemaFile);
    }
    
    $schema = file_get_contents($schemaFile);
    
    // Remove CREATE DATABASE and USE statements as we're already connected
    $schema = preg_replace('/CREATE DATABASE IF NOT EXISTS.*?;/i', '', $schema);
    $schema = preg_replace('/USE.*?;/i', '', $schema);
    
    // Remove comments
    $schema = preg_replace('/--.*$/m', '', $schema);
    
    // Use multi_query for better handling of multiple statements
    if ($conn->multi_query($schema)) {
        // Flush all results
        do {
            if ($result = $conn->store_result()) {
                $result->free();
            }
        } while ($conn->next_result());
    } else {
        // If multi_query fails, try executing statements one by one
        $statements = array_filter(array_map('trim', explode(';', $schema)));
        
        foreach ($statements as $statement) {
            $statement = trim($statement);
            if (!empty($statement)) {
                if (!$conn->query($statement)) {
                    // Ignore duplicate key errors for INSERT statements
                    if (strpos($conn->error, 'Duplicate entry') === false && 
                        strpos($conn->error, 'already exists') === false) {
                        error_log("Schema setup error: " . $conn->error . " - Statement: " . substr($statement, 0, 100));
                    }
                }
            }
        }
    }
    
    // Fix passwords after schema setup
    if ($schemaWasEmpty) {
        fixPasswords($conn);
    }
    
    return true;
}

// Create database connection
function getDBConnection() {
    // First, try to connect without specifying database
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS);
    
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    $dbCreated = false;
    // Check if database exists, create if it doesn't
    $result = $conn->query("SHOW DATABASES LIKE '" . $conn->real_escape_string(DB_NAME) . "'");
    if ($result->num_rows == 0) {
        // Database doesn't exist, create it
        $createDbQuery = "CREATE DATABASE IF NOT EXISTS `" . $conn->real_escape_string(DB_NAME) . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci";
        if (!$conn->query($createDbQuery)) {
            die("Error creating database: " . $conn->error);
        }
        $dbCreated = true;
    }
    
    // Close the connection and reconnect with the database
    $conn->close();
    
    // Now connect to the specific database
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    // Set charset to utf8mb4 for proper character encoding
    $conn->set_charset("utf8mb4");
    
    // If database was just created or tables don't exist, set up schema
    if ($dbCreated) {
        setupDatabaseSchema($conn);
    } else {
        // Check if tables exist, if not, set up schema
        $result = $conn->query("SHOW TABLES LIKE 'users'");
        if ($result->num_rows == 0) {
            setupDatabaseSchema($conn);
        } else {
            // Tables exist, but check if passwords need fixing
            fixPasswords($conn);
        }
    }
    
    return $conn;
}

// Close database connection
function closeDBConnection($conn) {
    if ($conn) {
        $conn->close();
    }
}

// Sanitize input
function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}
?>
