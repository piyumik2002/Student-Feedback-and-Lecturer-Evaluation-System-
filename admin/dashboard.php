<?php
require_once '../config/database.php';
require_once '../config/session.php';
requireUserType('admin');

$conn = getDBConnection();

// Get statistics
$statsQuery = "SELECT 
               (SELECT COUNT(*) FROM users WHERE user_type = 'student' AND status = 'active') as total_students,
               (SELECT COUNT(*) FROM users WHERE user_type = 'lecturer' AND status = 'active') as total_lecturers,
               (SELECT COUNT(*) FROM courses) as total_courses,
               (SELECT COUNT(*) FROM feedback) as total_feedback,
               (SELECT AVG((rating_1 + rating_2 + rating_3 + rating_4 + rating_5) / 5.0) FROM feedback) as overall_avg_rating";
$stats = $conn->query($statsQuery)->fetch_assoc();

// Get recent feedback
$recentFeedbackQuery = "SELECT f.*, u1.full_name as student_name, u2.full_name as lecturer_name, c.course_code
                        FROM feedback f
                        JOIN users u1 ON f.student_id = u1.user_id
                        JOIN users u2 ON f.lecturer_id = u2.user_id
                        JOIN courses c ON f.course_id = c.course_id
                        ORDER BY f.submitted_at DESC
                        LIMIT 10";
$recentFeedback = $conn->query($recentFeedbackQuery);

closeDBConnection($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Feedback System</title>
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
                    <h1 class="h2">Admin Dashboard</h1>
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
                                            Total Students
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                                            <?php echo $stats['total_students']; ?>
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-user-graduate fa-2x text-primary"></i>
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
                                            Total Lecturers
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                                            <?php echo $stats['total_lecturers']; ?>
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-chalkboard-teacher fa-2x text-success"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card stat-card info">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col">
                                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                            Total Courses
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                                            <?php echo $stats['total_courses']; ?>
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-book fa-2x text-info"></i>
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
                                            Total Feedback
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                                            <?php echo $stats['total_feedback']; ?>
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-comments fa-2x text-warning"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Overall Rating -->
                <div class="row mb-4">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-body text-center">
                                <h3>Overall Average Rating</h3>
                                <h1 class="display-4 text-primary">
                                    <?php echo $stats['overall_avg_rating'] ? number_format($stats['overall_avg_rating'], 2) : 'N/A'; ?>/5
                                </h1>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Recent Feedback -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-clock"></i> Recent Feedback Submissions</h5>
                    </div>
                    <div class="card-body">
                        <?php if ($recentFeedback->num_rows > 0): ?>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Student</th>
                                            <th>Lecturer</th>
                                            <th>Course</th>
                                            <th>Average Rating</th>
                                            <th>Submitted</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($feedback = $recentFeedback->fetch_assoc()): 
                                            $avg = ($feedback['rating_1'] + $feedback['rating_2'] + $feedback['rating_3'] + $feedback['rating_4'] + $feedback['rating_5']) / 5;
                                        ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($feedback['student_name']); ?></td>
                                                <td><?php echo htmlspecialchars($feedback['lecturer_name']); ?></td>
                                                <td><?php echo htmlspecialchars($feedback['course_code']); ?></td>
                                                <td>
                                                    <span class="badge bg-<?php echo $avg >= 4 ? 'success' : ($avg >= 3 ? 'warning' : 'danger'); ?>">
                                                        <?php echo number_format($avg, 2); ?>/5
                                                    </span>
                                                </td>
                                                <td><?php echo date('M d, Y h:i A', strtotime($feedback['submitted_at'])); ?></td>
                                            </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle"></i> No feedback submissions yet.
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
