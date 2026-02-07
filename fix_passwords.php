<?php
// Script to fix passwords in the database
require_once 'config/database.php';

$conn = getDBConnection();

// Update passwords with proper hashes
$passwords = [
    'admin' => 'admin123',
    'lecturer1' => 'lecturer123',
    'student1' => 'student123',
    'student2' => 'student123',
    'student3' => 'student123',
    'student4' => 'student123'
];

$results = [];
$success = true;

foreach ($passwords as $username => $password) {
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("UPDATE users SET password = ? WHERE username = ?");
    
    if ($stmt) {
        $stmt->bind_param("ss", $hashedPassword, $username);
        if ($stmt->execute()) {
            $results[] = "✓ Updated password for: $username";
        } else {
            $results[] = "✗ Error updating $username: " . $stmt->error;
            $success = false;
        }
        $stmt->close();
    } else {
        $results[] = "✗ Error preparing statement for $username: " . $conn->error;
        $success = false;
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fix Passwords</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h3>Password Fix Results</h3>
                    </div>
                    <div class="card-body">
                        <?php if ($success): ?>
                            <div class="alert alert-success">
                                <strong>Success!</strong> All passwords have been updated.
                            </div>
                        <?php else: ?>
                            <div class="alert alert-warning">
                                <strong>Warning!</strong> Some passwords may not have been updated. Check the results below.
                            </div>
                        <?php endif; ?>
                        
                        <h5>Update Results:</h5>
                        <ul>
                            <?php foreach ($results as $result): ?>
                                <li><?php echo htmlspecialchars($result); ?></li>
                            <?php endforeach; ?>
                        </ul>
                        
                        <hr>
                        
                        <h5>Login Credentials:</h5>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Role</th>
                                        <th>Username</th>
                                        <th>Password</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Admin</td>
                                        <td>admin</td>
                                        <td>admin123</td>
                                    </tr>
                                    <tr>
                                        <td>Lecturer</td>
                                        <td>lecturer1</td>
                                        <td>lecturer123</td>
                                    </tr>
                                    <tr>
                                        <td>Student</td>
                                        <td>student1</td>
                                        <td>student123</td>
                                    </tr>
                                    <tr>
                                        <td>Student</td>
                                        <td>student2</td>
                                        <td>student123</td>
                                    </tr>
                                    <tr>
                                        <td>Student</td>
                                        <td>student3</td>
                                        <td>student123</td>
                                    </tr>
                                    <tr>
                                        <td>Student</td>
                                        <td>student4</td>
                                        <td>student123</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="mt-3">
                            <a href="index.php" class="btn btn-primary">Go to Login Page</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
