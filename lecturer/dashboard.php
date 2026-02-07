<?php
require_once '../config/database.php';
require_once '../config/session.php';
requireUserType('lecturer');

$conn = getDBConnection();
$lecturerId = getCurrentUserId();

// Get courses taught by lecturer
$coursesQuery = "SELECT c.*, 
                 COUNT(DISTINCT e.student_id) as total_students,
                 COUNT(DISTINCT f.feedback_id) as feedback_count
                 FROM courses c
                 LEFT JOIN enrollments e ON c.course_id = e.course_id
                 LEFT JOIN feedback f ON c.course_id = f.course_id
                 WHERE c.lecturer_id = ?
                 GROUP BY c.course_id";
$stmt = $conn->prepare($coursesQuery);
$stmt->bind_param("i", $lecturerId);
$stmt->execute();
$courses = $stmt->get_result();

// Get overall statistics
$statsQuery = "SELECT 
               COUNT(DISTINCT c.course_id) as total_courses,
               COUNT(DISTINCT f.feedback_id) as total_feedback,
               AVG((f.rating_1 + f.rating_2 + f.rating_3 + f.rating_4 + f.rating_5) / 5.0) as avg_rating
               FROM courses c
               LEFT JOIN feedback f ON c.course_id = f.course_id
               WHERE c.lecturer_id = ?";
$stmt2 = $conn->prepare($statsQuery);
$stmt2->bind_param("i", $lecturerId);
$stmt2->execute();
$stats = $stmt2->get_result()->fetch_assoc();

closeDBConnection($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lecturer Dashboard - Feedback System</title>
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
                    <h1 class="h2">Lecturer Dashboard</h1>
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
                                            Total Courses
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                                            <?php echo $stats['total_courses'] ?? 0; ?>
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
                                            Total Feedback
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                                            <?php echo $stats['total_feedback'] ?? 0; ?>
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-comments fa-2x text-success"></i>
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
                                            Average Rating
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                                            <?php echo $stats['avg_rating'] ? number_format($stats['avg_rating'], 2) : 'N/A'; ?>/5
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-star fa-2x text-info"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Courses Table -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-book"></i> My Courses</h5>
                    </div>
                    <div class="card-body">
                        <?php if ($courses->num_rows > 0): ?>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Course Code</th>
                                            <th>Course Name</th>
                                            <th>Semester</th>
                                            <th>Academic Year</th>
                                            <th>Students</th>
                                            <th>Feedback Received</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($course = $courses->fetch_assoc()): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($course['course_code']); ?></td>
                                                <td><?php echo htmlspecialchars($course['course_name']); ?></td>
                                                <td><?php echo htmlspecialchars($course['semester']); ?></td>
                                                <td><?php echo htmlspecialchars($course['academic_year']); ?></td>
                                                <td><?php echo $course['total_students']; ?></td>
                                                <td>
                                                    <span class="badge bg-<?php echo $course['feedback_count'] > 0 ? 'success' : 'warning'; ?>">
                                                        <?php echo $course['feedback_count']; ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <a href="view_feedback.php?course_id=<?php echo $course['course_id']; ?>" class="btn btn-sm btn-primary">
                                                        <i class="fas fa-eye"></i> View Feedback
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle"></i> You are not assigned to any courses yet.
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
