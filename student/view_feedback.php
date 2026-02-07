<?php
require_once '../config/database.php';
require_once '../config/session.php';
requireUserType('student');

$conn = getDBConnection();
$studentId = getCurrentUserId();
$courseId = $_GET['course_id'] ?? 0;

// Get feedback details
$feedbackQuery = "SELECT f.*, c.course_code, c.course_name, u.full_name as lecturer_name 
                  FROM feedback f
                  JOIN courses c ON f.course_id = c.course_id 
                  JOIN users u ON f.lecturer_id = u.user_id 
                  WHERE f.student_id = ? AND f.course_id = ?";
$stmt = $conn->prepare($feedbackQuery);
$stmt->bind_param("ii", $studentId, $courseId);
$stmt->execute();
$feedback = $stmt->get_result()->fetch_assoc();

if (!$feedback) {
    header('Location: dashboard.php');
    exit();
}

closeDBConnection($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Feedback - Feedback System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include '../includes/navbar.php'; ?>
    
    <div class="container-fluid">
        <div class="row">
            <?php include '../includes/sidebar.php'; ?>
            
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">View Feedback</h1>
                    <a href="dashboard.php" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Dashboard
                    </a>
                </div>
                
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Course Information</h5>
                    </div>
                    <div class="card-body">
                        <p><strong>Course Code:</strong> <?php echo htmlspecialchars($feedback['course_code']); ?></p>
                        <p><strong>Course Name:</strong> <?php echo htmlspecialchars($feedback['course_name']); ?></p>
                        <p><strong>Lecturer:</strong> <?php echo htmlspecialchars($feedback['lecturer_name']); ?></p>
                        <p><strong>Submitted On:</strong> <?php echo date('F d, Y h:i A', strtotime($feedback['submitted_at'])); ?></p>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Your Feedback</h5>
                    </div>
                    <div class="card-body">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Criteria</th>
                                    <th>Rating</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Subject Knowledge and Expertise</td>
                                    <td>
                                        <span class="rating">
                                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                                <i class="fas fa-star <?php echo $i <= $feedback['rating_1'] ? 'text-warning' : 'text-secondary'; ?>"></i>
                                            <?php endfor; ?>
                                        </span>
                                        <strong>(<?php echo $feedback['rating_1']; ?>/5)</strong>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Communication and Clarity</td>
                                    <td>
                                        <span class="rating">
                                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                                <i class="fas fa-star <?php echo $i <= $feedback['rating_2'] ? 'text-warning' : 'text-secondary'; ?>"></i>
                                            <?php endfor; ?>
                                        </span>
                                        <strong>(<?php echo $feedback['rating_2']; ?>/5)</strong>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Teaching Methodology</td>
                                    <td>
                                        <span class="rating">
                                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                                <i class="fas fa-star <?php echo $i <= $feedback['rating_3'] ? 'text-warning' : 'text-secondary'; ?>"></i>
                                            <?php endfor; ?>
                                        </span>
                                        <strong>(<?php echo $feedback['rating_3']; ?>/5)</strong>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Punctuality and Regularity</td>
                                    <td>
                                        <span class="rating">
                                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                                <i class="fas fa-star <?php echo $i <= $feedback['rating_4'] ? 'text-warning' : 'text-secondary'; ?>"></i>
                                            <?php endfor; ?>
                                        </span>
                                        <strong>(<?php echo $feedback['rating_4']; ?>/5)</strong>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Overall Performance</td>
                                    <td>
                                        <span class="rating">
                                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                                <i class="fas fa-star <?php echo $i <= $feedback['rating_5'] ? 'text-warning' : 'text-secondary'; ?>"></i>
                                            <?php endfor; ?>
                                        </span>
                                        <strong>(<?php echo $feedback['rating_5']; ?>/5)</strong>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        
                        <?php if (!empty($feedback['comments'])): ?>
                            <div class="mt-3">
                                <h6>Additional Comments:</h6>
                                <p class="border p-3 rounded"><?php echo nl2br(htmlspecialchars($feedback['comments'])); ?></p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </main>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
