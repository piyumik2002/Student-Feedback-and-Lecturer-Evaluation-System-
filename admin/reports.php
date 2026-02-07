<?php
require_once '../config/database.php';
require_once '../config/session.php';
requireUserType('admin');

$conn = getDBConnection();

// Get overall statistics
$overallStatsQuery = "SELECT 
                     COUNT(DISTINCT f.lecturer_id) as total_lecturers_with_feedback,
                     COUNT(DISTINCT f.course_id) as total_courses_with_feedback,
                     COUNT(f.feedback_id) as total_feedback,
                     AVG((f.rating_1 + f.rating_2 + f.rating_3 + f.rating_4 + f.rating_5) / 5.0) as overall_avg,
                     AVG(f.rating_1) as avg_r1,
                     AVG(f.rating_2) as avg_r2,
                     AVG(f.rating_3) as avg_r3,
                     AVG(f.rating_4) as avg_r4,
                     AVG(f.rating_5) as avg_r5
                     FROM feedback f";
$overallStats = $conn->query($overallStatsQuery)->fetch_assoc();

// Get lecturer performance
$lecturerPerfQuery = "SELECT 
                      u.user_id,
                      u.full_name,
                      COUNT(DISTINCT c.course_id) as total_courses,
                      COUNT(f.feedback_id) as total_feedback,
                      AVG((f.rating_1 + f.rating_2 + f.rating_3 + f.rating_4 + f.rating_5) / 5.0) as avg_rating
                      FROM users u
                      LEFT JOIN courses c ON u.user_id = c.lecturer_id
                      LEFT JOIN feedback f ON c.course_id = f.course_id
                      WHERE u.user_type = 'lecturer'
                      GROUP BY u.user_id
                      ORDER BY avg_rating DESC";
$lecturerPerformance = $conn->query($lecturerPerfQuery);

// Get course performance
$coursePerfQuery = "SELECT 
                    c.course_code,
                    c.course_name,
                    u.full_name as lecturer_name,
                    COUNT(f.feedback_id) as feedback_count,
                    AVG((f.rating_1 + f.rating_2 + f.rating_3 + f.rating_4 + f.rating_5) / 5.0) as avg_rating
                    FROM courses c
                    LEFT JOIN users u ON c.lecturer_id = u.user_id
                    LEFT JOIN feedback f ON c.course_id = f.course_id
                    GROUP BY c.course_id
                    HAVING feedback_count > 0
                    ORDER BY avg_rating DESC";
$coursePerformance = $conn->query($coursePerfQuery);

closeDBConnection($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports & Analytics - Feedback System</title>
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
                    <h1 class="h2">Reports & Analytics</h1>
                </div>
                
                <!-- Overall Statistics -->
                <div class="row mb-4">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">Overall Statistics</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-3">
                                        <h6>Total Feedback</h6>
                                        <h3><?php echo $overallStats['total_feedback']; ?></h3>
                                    </div>
                                    <div class="col-md-3">
                                        <h6>Lecturers with Feedback</h6>
                                        <h3><?php echo $overallStats['total_lecturers_with_feedback']; ?></h3>
                                    </div>
                                    <div class="col-md-3">
                                        <h6>Courses with Feedback</h6>
                                        <h3><?php echo $overallStats['total_courses_with_feedback']; ?></h3>
                                    </div>
                                    <div class="col-md-3">
                                        <h6>Overall Average Rating</h6>
                                        <h3><?php echo $overallStats['overall_avg'] ? number_format($overallStats['overall_avg'], 2) : 'N/A'; ?>/5</h3>
                                    </div>
                                </div>
                                
                                <!-- Rating Distribution Chart -->
                                <div class="chart-container mt-4">
                                    <canvas id="ratingDistributionChart"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Lecturer Performance -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Lecturer Performance</h5>
                    </div>
                    <div class="card-body">
                        <?php if ($lecturerPerformance->num_rows > 0): ?>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Lecturer</th>
                                            <th>Total Courses</th>
                                            <th>Total Feedback</th>
                                            <th>Average Rating</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($lecturer = $lecturerPerformance->fetch_assoc()): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($lecturer['full_name']); ?></td>
                                                <td><?php echo $lecturer['total_courses']; ?></td>
                                                <td><?php echo $lecturer['total_feedback']; ?></td>
                                                <td>
                                                    <strong>
                                                        <?php echo $lecturer['avg_rating'] ? number_format($lecturer['avg_rating'], 2) : 'N/A'; ?>/5
                                                    </strong>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle"></i> No lecturer performance data available.
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Course Performance -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Course Performance</h5>
                    </div>
                    <div class="card-body">
                        <?php if ($coursePerformance->num_rows > 0): ?>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Course Code</th>
                                            <th>Course Name</th>
                                            <th>Lecturer</th>
                                            <th>Feedback Count</th>
                                            <th>Average Rating</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($course = $coursePerformance->fetch_assoc()): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($course['course_code']); ?></td>
                                                <td><?php echo htmlspecialchars($course['course_name']); ?></td>
                                                <td><?php echo htmlspecialchars($course['lecturer_name']); ?></td>
                                                <td><?php echo $course['feedback_count']; ?></td>
                                                <td>
                                                    <strong><?php echo number_format($course['avg_rating'], 2); ?>/5</strong>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle"></i> No course performance data available.
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </main>
        </div>
    </div>
    
    <script>
        // Rating Distribution Chart
        const ctx = document.getElementById('ratingDistributionChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Subject Knowledge', 'Communication', 'Teaching Method', 'Punctuality', 'Overall'],
                datasets: [{
                    label: 'Average Rating',
                    data: [
                        <?php echo number_format($overallStats['avg_r1'], 2); ?>,
                        <?php echo number_format($overallStats['avg_r2'], 2); ?>,
                        <?php echo number_format($overallStats['avg_r3'], 2); ?>,
                        <?php echo number_format($overallStats['avg_r4'], 2); ?>,
                        <?php echo number_format($overallStats['avg_r5'], 2); ?>
                    ],
                    backgroundColor: [
                        'rgba(78, 115, 223, 0.8)',
                        'rgba(28, 200, 138, 0.8)',
                        'rgba(54, 185, 204, 0.8)',
                        'rgba(246, 194, 62, 0.8)',
                        'rgba(231, 74, 59, 0.8)'
                    ],
                    borderColor: [
                        'rgba(78, 115, 223, 1)',
                        'rgba(28, 200, 138, 1)',
                        'rgba(54, 185, 204, 1)',
                        'rgba(246, 194, 62, 1)',
                        'rgba(231, 74, 59, 1)'
                    ],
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
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
