<?php
require_once '../config/database.php';
require_once '../config/session.php';
requireUserType('student');

$conn = getDBConnection();
$studentId = getCurrentUserId();

// Get enrolled courses
$coursesQuery = "SELECT c.*, u.full_name as lecturer_name 
                 FROM enrollments e 
                 JOIN courses c ON e.course_id = c.course_id 
                 JOIN users u ON c.lecturer_id = u.user_id 
                 WHERE e.student_id = ?";
$stmt = $conn->prepare($coursesQuery);
$stmt->bind_param("i", $studentId);
$stmt->execute();
$courses = $stmt->get_result();

// Get feedback count
$feedbackQuery = "SELECT COUNT(*) as total, 
                  SUM(CASE WHEN f.feedback_id IS NOT NULL THEN 1 ELSE 0 END) as submitted
                  FROM enrollments e
                  LEFT JOIN feedback f ON e.student_id = f.student_id AND e.course_id = f.course_id
                  WHERE e.student_id = ?";
$stmt2 = $conn->prepare($feedbackQuery);
$stmt2->bind_param("i", $studentId);
$stmt2->execute();
$feedbackStats = $stmt2->get_result()->fetch_assoc();

closeDBConnection($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - Feedback System</title>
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
                    <h1 class="h2">Student Dashboard</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <span class="text-muted">Welcome, <?php echo htmlspecialchars(getCurrentUserFullName()); ?></span>
                    </div>
                </div>
                
                <!-- Statistics Cards -->
                <div class="row mb-4">
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card stat-card primary">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col">
                                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                            Enrolled Courses
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                                            <?php echo $courses->num_rows; ?>
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-book fa-2x text-primary"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card stat-card success">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col">
                                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                            Feedback Submitted
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                                            <?php echo $feedbackStats['submitted']; ?>
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-check-circle fa-2x text-success"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card stat-card warning">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col">
                                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                            Pending Feedback
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                                            <?php echo $feedbackStats['total'] - $feedbackStats['submitted']; ?>
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-clock fa-2x text-warning"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Courses Table -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-book"></i> My Enrolled Courses</h5>
                    </div>
                    <div class="card-body">
                        <?php if ($courses->num_rows > 0): ?>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Course Code</th>
                                            <th>Course Name</th>
                                            <th>Lecturer</th>
                                            <th>Semester</th>
                                            <th>Academic Year</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($course = $courses->fetch_assoc()): 
                                            // Check if feedback already submitted
                                            $conn2 = getDBConnection();
                                            $checkFeedback = $conn2->prepare("SELECT feedback_id FROM feedback WHERE student_id = ? AND course_id = ?");
                                            $checkFeedback->bind_param("ii", $studentId, $course['course_id']);
                                            $checkFeedback->execute();
                                            $hasFeedback = $checkFeedback->get_result()->num_rows > 0;
                                            closeDBConnection($conn2);
                                        ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($course['course_code']); ?></td>
                                                <td><?php echo htmlspecialchars($course['course_name']); ?></td>
                                                <td><?php echo htmlspecialchars($course['lecturer_name']); ?></td>
                                                <td><?php echo htmlspecialchars($course['semester']); ?></td>
                                                <td><?php echo htmlspecialchars($course['academic_year']); ?></td>
                                                <td>
                                                    <?php if ($hasFeedback): ?>
                                                        <span class="badge bg-success">Submitted</span>
                                                    <?php else: ?>
                                                        <span class="badge bg-warning">Pending</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <?php if ($hasFeedback): ?>
                                                        <a href="view_feedback.php?course_id=<?php echo $course['course_id']; ?>" class="btn btn-sm btn-info">
                                                            <i class="fas fa-eye"></i> View
                                                        </a>
                                                    <?php else: ?>
                                                        <a href="submit_feedback.php?course_id=<?php echo $course['course_id']; ?>" class="btn btn-sm btn-primary">
                                                            <i class="fas fa-edit"></i> Submit Feedback
                                                        </a>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle"></i> You are not enrolled in any courses yet.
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
