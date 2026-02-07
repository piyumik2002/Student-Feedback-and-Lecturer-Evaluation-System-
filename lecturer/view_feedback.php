<?php
require_once '../config/database.php';
require_once '../config/session.php';
requireUserType('lecturer');

$conn = getDBConnection();
$lecturerId = getCurrentUserId();
$courseId = $_GET['course_id'] ?? 0;

// Verify course ownership
if ($courseId > 0) {
    $checkCourse = $conn->prepare("SELECT course_id, course_code, course_name FROM courses WHERE lecturer_id = ? AND course_id = ?");
    $checkCourse->bind_param("ii", $lecturerId, $courseId);
    $checkCourse->execute();
    $course = $checkCourse->get_result()->fetch_assoc();
} else {
    $course = null;
}

// Get all courses for dropdown
$allCoursesQuery = "SELECT course_id, course_code, course_name FROM courses WHERE lecturer_id = ? ORDER BY course_code";
$stmt = $conn->prepare($allCoursesQuery);
$stmt->bind_param("i", $lecturerId);
$stmt->execute();
$allCourses = $stmt->get_result();

// Get feedback for selected course
$feedbacks = [];
$courseStats = null;

if ($course) {
    $feedbackQuery = "SELECT f.*, u.full_name as student_name, u.student_id, c.course_code, c.course_name
                      FROM feedback f
                      JOIN users u ON f.student_id = u.user_id
                      JOIN courses c ON f.course_id = c.course_id
                      WHERE f.lecturer_id = ? AND f.course_id = ?
                      ORDER BY f.submitted_at DESC";
    $stmt2 = $conn->prepare($feedbackQuery);
    $stmt2->bind_param("ii", $lecturerId, $courseId);
    $stmt2->execute();
    $feedbacks = $stmt2->get_result();
    
    // Calculate statistics
    $statsQuery = "SELECT 
                   COUNT(*) as total_feedback,
                   AVG(rating_1) as avg_rating_1,
                   AVG(rating_2) as avg_rating_2,
                   AVG(rating_3) as avg_rating_3,
                   AVG(rating_4) as avg_rating_4,
                   AVG(rating_5) as avg_rating_5,
                   AVG((rating_1 + rating_2 + rating_3 + rating_4 + rating_5) / 5.0) as overall_avg
                   FROM feedback
                   WHERE lecturer_id = ? AND course_id = ?";
    $stmt3 = $conn->prepare($statsQuery);
    $stmt3->bind_param("ii", $lecturerId, $courseId);
    $stmt3->execute();
    $courseStats = $stmt3->get_result()->fetch_assoc();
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
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <?php include '../includes/navbar.php'; ?>
    
    <div class="container-fluid">
        <div class="row">
            <?php include '../includes/sidebar.php'; ?>
            
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">View Feedback</h1>
                </div>
                
                <div class="card mb-4">
                    <div class="card-body">
                        <form method="GET" action="">
                            <div class="row">
                                <div class="col-md-6">
                                    <label class="form-label">Select Course</label>
                                    <select name="course_id" class="form-select" onchange="this.form.submit()">
                                        <option value="">-- Select a Course --</option>
                                        <?php while ($c = $allCourses->fetch_assoc()): ?>
                                            <option value="<?php echo $c['course_id']; ?>" <?php echo ($courseId == $c['course_id']) ? 'selected' : ''; ?>>
                                                <?php echo htmlspecialchars($c['course_code'] . ' - ' . $c['course_name']); ?>
                                            </option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                
                <?php if ($course && $courseStats): ?>
                    <!-- Statistics -->
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0">Course: <?php echo htmlspecialchars($course['course_code'] . ' - ' . $course['course_name']); ?></h5>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-3">
                                            <h6>Total Feedback</h6>
                                            <h3><?php echo $courseStats['total_feedback']; ?></h3>
                                        </div>
                                        <div class="col-md-3">
                                            <h6>Overall Average</h6>
                                            <h3><?php echo number_format($courseStats['overall_avg'], 2); ?>/5</h3>
                                        </div>
                                    </div>
                                    
                                    <!-- Chart -->
                                    <div class="chart-container mt-4">
                                        <canvas id="ratingChart"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Feedback List -->
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">Individual Feedback</h5>
                        </div>
                        <div class="card-body">
                            <?php if ($feedbacks->num_rows > 0): ?>
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Student</th>
                                                <th>Student ID</th>
                                                <th>Subject Knowledge</th>
                                                <th>Communication</th>
                                                <th>Teaching Method</th>
                                                <th>Punctuality</th>
                                                <th>Overall</th>
                                                <th>Average</th>
                                                <th>Submitted</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php while ($feedback = $feedbacks->fetch_assoc()): 
                                                $avg = ($feedback['rating_1'] + $feedback['rating_2'] + $feedback['rating_3'] + $feedback['rating_4'] + $feedback['rating_5']) / 5;
                                            ?>
                                                <tr>
                                                    <td><?php echo htmlspecialchars($feedback['student_name']); ?></td>
                                                    <td><?php echo htmlspecialchars($feedback['student_id']); ?></td>
                                                    <td><?php echo $feedback['rating_1']; ?>/5</td>
                                                    <td><?php echo $feedback['rating_2']; ?>/5</td>
                                                    <td><?php echo $feedback['rating_3']; ?>/5</td>
                                                    <td><?php echo $feedback['rating_4']; ?>/5</td>
                                                    <td><?php echo $feedback['rating_5']; ?>/5</td>
                                                    <td><strong><?php echo number_format($avg, 2); ?>/5</strong></td>
                                                    <td><?php echo date('M d, Y', strtotime($feedback['submitted_at'])); ?></td>
                                                    <td>
                                                        <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#feedbackModal<?php echo $feedback['feedback_id']; ?>">
                                                            <i class="fas fa-eye"></i> View
                                                        </button>
                                                    </td>
                                                </tr>
                                                
                                                <!-- Modal -->
                                                <div class="modal fade" id="feedbackModal<?php echo $feedback['feedback_id']; ?>" tabindex="-1">
                                                    <div class="modal-dialog">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title">Feedback Details</h5>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <p><strong>Student:</strong> <?php echo htmlspecialchars($feedback['student_name']); ?></p>
                                                                <p><strong>Student ID:</strong> <?php echo htmlspecialchars($feedback['student_id']); ?></p>
                                                                <hr>
                                                                <p><strong>Subject Knowledge:</strong> <?php echo $feedback['rating_1']; ?>/5</p>
                                                                <p><strong>Communication:</strong> <?php echo $feedback['rating_2']; ?>/5</p>
                                                                <p><strong>Teaching Method:</strong> <?php echo $feedback['rating_3']; ?>/5</p>
                                                                <p><strong>Punctuality:</strong> <?php echo $feedback['rating_4']; ?>/5</p>
                                                                <p><strong>Overall:</strong> <?php echo $feedback['rating_5']; ?>/5</p>
                                                                <?php if (!empty($feedback['comments'])): ?>
                                                                    <hr>
                                                                    <p><strong>Comments:</strong></p>
                                                                    <p><?php echo nl2br(htmlspecialchars($feedback['comments'])); ?></p>
                                                                <?php endif; ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php endwhile; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php else: ?>
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle"></i> No feedback received for this course yet.
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <script>
                        // Rating Chart
                        const ctx = document.getElementById('ratingChart').getContext('2d');
                        new Chart(ctx, {
                            type: 'bar',
                            data: {
                                labels: ['Subject Knowledge', 'Communication', 'Teaching Method', 'Punctuality', 'Overall'],
                                datasets: [{
                                    label: 'Average Rating',
                                    data: [
                                        <?php echo number_format($courseStats['avg_rating_1'], 2); ?>,
                                        <?php echo number_format($courseStats['avg_rating_2'], 2); ?>,
                                        <?php echo number_format($courseStats['avg_rating_3'], 2); ?>,
                                        <?php echo number_format($courseStats['avg_rating_4'], 2); ?>,
                                        <?php echo number_format($courseStats['avg_rating_5'], 2); ?>
                                    ],
                                    backgroundColor: 'rgba(78, 115, 223, 0.8)',
                                    borderColor: 'rgba(78, 115, 223, 1)',
                                    borderWidth: 1
                                }]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                scales: {
                                    y: {
                                        beginAtZero: true,
                                        max: 5
                                    }
                                }
                            }
                        });
                    </script>
                <?php elseif ($courseId > 0): ?>
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle"></i> No feedback available for this course yet.
                    </div>
                <?php else: ?>
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i> Please select a course to view feedback.
                    </div>
                <?php endif; ?>
            </main>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
