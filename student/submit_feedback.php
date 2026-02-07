<?php
require_once '../config/database.php';
require_once '../config/session.php';
requireUserType('student');

$conn = getDBConnection();
$studentId = getCurrentUserId();
$courseId = $_GET['course_id'] ?? 0;

// Verify enrollment
$checkEnrollment = $conn->prepare("SELECT e.*, c.course_code, c.course_name, c.lecturer_id, u.full_name as lecturer_name 
                                   FROM enrollments e 
                                   JOIN courses c ON e.course_id = c.course_id 
                                   JOIN users u ON c.lecturer_id = u.user_id 
                                   WHERE e.student_id = ? AND e.course_id = ?");
$checkEnrollment->bind_param("ii", $studentId, $courseId);
$checkEnrollment->execute();
$enrollment = $checkEnrollment->get_result()->fetch_assoc();

if (!$enrollment) {
    header('Location: dashboard.php');
    exit();
}

// Check if feedback already submitted
$checkFeedback = $conn->prepare("SELECT feedback_id FROM feedback WHERE student_id = ? AND course_id = ?");
$checkFeedback->bind_param("ii", $studentId, $courseId);
$checkFeedback->execute();
if ($checkFeedback->get_result()->num_rows > 0) {
    header('Location: dashboard.php');
    exit();
}

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rating1 = intval($_POST['rating_1'] ?? 0);
    $rating2 = intval($_POST['rating_2'] ?? 0);
    $rating3 = intval($_POST['rating_3'] ?? 0);
    $rating4 = intval($_POST['rating_4'] ?? 0);
    $rating5 = intval($_POST['rating_5'] ?? 0);
    $comments = $_POST['comments'] ?? '';
    $lecturerId = $enrollment['lecturer_id'];
    
    // Validate ratings
    if ($rating1 >= 1 && $rating1 <= 5 && $rating2 >= 1 && $rating2 <= 5 && 
        $rating3 >= 1 && $rating3 <= 5 && $rating4 >= 1 && $rating4 <= 5 && 
        $rating5 >= 1 && $rating5 <= 5) {
        
        $insertFeedback = $conn->prepare("INSERT INTO feedback (student_id, course_id, lecturer_id, rating_1, rating_2, rating_3, rating_4, rating_5, comments) 
                                         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $insertFeedback->bind_param("iiiiiiiss", $studentId, $courseId, $lecturerId, $rating1, $rating2, $rating3, $rating4, $rating5, $comments);
        
        if ($insertFeedback->execute()) {
            $success = 'Feedback submitted successfully!';
            header('Location: dashboard.php?success=1');
            exit();
        } else {
            $error = 'Error submitting feedback. Please try again.';
        }
    } else {
        $error = 'Please provide valid ratings (1-5) for all criteria.';
    }
}

closeDBConnection($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Feedback - Feedback System</title>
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
                    <h1 class="h2">Submit Feedback</h1>
                    <a href="dashboard.php" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Dashboard
                    </a>
                </div>
                
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Course Information</h5>
                    </div>
                    <div class="card-body">
                        <p><strong>Course Code:</strong> <?php echo htmlspecialchars($enrollment['course_code']); ?></p>
                        <p><strong>Course Name:</strong> <?php echo htmlspecialchars($enrollment['course_name']); ?></p>
                        <p><strong>Lecturer:</strong> <?php echo htmlspecialchars($enrollment['lecturer_name']); ?></p>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Feedback Form</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="">
                            <div class="mb-4">
                                <label class="form-label"><strong>1. Subject Knowledge and Expertise</strong></label>
                                <div class="rating-input">
                                    <select name="rating_1" class="form-select" required>
                                        <option value="">Select Rating</option>
                                        <option value="5">5 - Excellent</option>
                                        <option value="4">4 - Very Good</option>
                                        <option value="3">3 - Good</option>
                                        <option value="2">2 - Fair</option>
                                        <option value="1">1 - Poor</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <label class="form-label"><strong>2. Communication and Clarity</strong></label>
                                <div class="rating-input">
                                    <select name="rating_2" class="form-select" required>
                                        <option value="">Select Rating</option>
                                        <option value="5">5 - Excellent</option>
                                        <option value="4">4 - Very Good</option>
                                        <option value="3">3 - Good</option>
                                        <option value="2">2 - Fair</option>
                                        <option value="1">1 - Poor</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <label class="form-label"><strong>3. Teaching Methodology</strong></label>
                                <div class="rating-input">
                                    <select name="rating_3" class="form-select" required>
                                        <option value="">Select Rating</option>
                                        <option value="5">5 - Excellent</option>
                                        <option value="4">4 - Very Good</option>
                                        <option value="3">3 - Good</option>
                                        <option value="2">2 - Fair</option>
                                        <option value="1">1 - Poor</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <label class="form-label"><strong>4. Punctuality and Regularity</strong></label>
                                <div class="rating-input">
                                    <select name="rating_4" class="form-select" required>
                                        <option value="">Select Rating</option>
                                        <option value="5">5 - Excellent</option>
                                        <option value="4">4 - Very Good</option>
                                        <option value="3">3 - Good</option>
                                        <option value="2">2 - Fair</option>
                                        <option value="1">1 - Poor</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <label class="form-label"><strong>5. Overall Performance</strong></label>
                                <div class="rating-input">
                                    <select name="rating_5" class="form-select" required>
                                        <option value="">Select Rating</option>
                                        <option value="5">5 - Excellent</option>
                                        <option value="4">4 - Very Good</option>
                                        <option value="3">3 - Good</option>
                                        <option value="2">2 - Fair</option>
                                        <option value="1">1 - Poor</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <label class="form-label"><strong>Additional Comments (Optional)</strong></label>
                                <textarea name="comments" class="form-control" rows="5" placeholder="Enter your comments here..."></textarea>
                            </div>
                            
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="fas fa-paper-plane"></i> Submit Feedback
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </main>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
