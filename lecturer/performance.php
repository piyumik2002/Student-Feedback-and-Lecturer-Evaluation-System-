<?php
require_once '../config/database.php';
require_once '../config/session.php';
requireUserType('lecturer');

$conn = getDBConnection();
$lecturerId = getCurrentUserId();

// Get performance data across all courses
$performanceQuery = "SELECT 
                     c.course_code,
                     c.course_name,
                     COUNT(f.feedback_id) as feedback_count,
                     AVG((f.rating_1 + f.rating_2 + f.rating_3 + f.rating_4 + f.rating_5) / 5.0) as avg_rating,
                     AVG(f.rating_1) as avg_r1,
                     AVG(f.rating_2) as avg_r2,
                     AVG(f.rating_3) as avg_r3,
                     AVG(f.rating_4) as avg_r4,
                     AVG(f.rating_5) as avg_r5
                     FROM courses c
                     LEFT JOIN feedback f ON c.course_id = f.course_id
                     WHERE c.lecturer_id = ?
                     GROUP BY c.course_id
                     ORDER BY avg_rating DESC";
$stmt = $conn->prepare($performanceQuery);
$stmt->bind_param("i", $lecturerId);
$stmt->execute();
$performance = $stmt->get_result();

// Get overall statistics
$overallQuery = "SELECT 
                 COUNT(DISTINCT c.course_id) as total_courses,
                 COUNT(f.feedback_id) as total_feedback,
                 AVG((f.rating_1 + f.rating_2 + f.rating_3 + f.rating_4 + f.rating_5) / 5.0) as overall_avg
                 FROM courses c
                 LEFT JOIN feedback f ON c.course_id = f.course_id
                 WHERE c.lecturer_id = ?";
$stmt2 = $conn->prepare($overallQuery);
$stmt2->bind_param("i", $lecturerId);
$stmt2->execute();
$overall = $stmt2->get_result()->fetch_assoc();

closeDBConnection($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Performance Analysis - Feedback System</title>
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
                    <h1 class="h2">Performance Analysis</h1>
                </div>
                
                <!-- Overall Statistics -->
                <div class="row mb-4">
                    <div class="col-md-4">
                        <div class="card stat-card primary">
                            <div class="card-body text-center">
                                <h3><?php echo $overall['total_courses']; ?></h3>
                                <p class="mb-0">Total Courses</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card stat-card success">
                            <div class="card-body text-center">
                                <h3><?php echo $overall['total_feedback']; ?></h3>
                                <p class="mb-0">Total Feedback</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card stat-card info">
                            <div class="card-body text-center">
                                <h3><?php echo $overall['overall_avg'] ? number_format($overall['overall_avg'], 2) : 'N/A'; ?>/5</h3>
                                <p class="mb-0">Overall Average Rating</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Performance Chart -->
                <?php if ($performance->num_rows > 0): 
                    $performance->data_seek(0);
                    $courseLabels = [];
                    $avgRatings = [];
                    while ($row = $performance->fetch_assoc()) {
                        $courseLabels[] = $row['course_code'];
                        $avgRatings[] = $row['avg_rating'] ? number_format($row['avg_rating'], 2) : 0;
                    }
                ?>
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">Performance by Course</h5>
                        </div>
                        <div class="card-body">
                            <div class="chart-container">
                                <canvas id="performanceChart"></canvas>
                            </div>
                        </div>
                    </div>
                    
                    <script>
                        const ctx = document.getElementById('performanceChart').getContext('2d');
                        new Chart(ctx, {
                            type: 'line',
                            data: {
                                labels: <?php echo json_encode($courseLabels); ?>,
                                datasets: [{
                                    label: 'Average Rating',
                                    data: <?php echo json_encode($avgRatings); ?>,
                                    borderColor: 'rgba(78, 115, 223, 1)',
                                    backgroundColor: 'rgba(78, 115, 223, 0.1)',
                                    tension: 0.4,
                                    fill: true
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
                <?php endif; ?>
                
                <!-- Detailed Performance Table -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Detailed Performance by Course</h5>
                    </div>
                    <div class="card-body">
                        <?php 
                        $performance->data_seek(0);
                        if ($performance->num_rows > 0): ?>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Course Code</th>
                                            <th>Course Name</th>
                                            <th>Feedback Count</th>
                                            <th>Subject Knowledge</th>
                                            <th>Communication</th>
                                            <th>Teaching Method</th>
                                            <th>Punctuality</th>
                                            <th>Overall</th>
                                            <th>Average Rating</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($row = $performance->fetch_assoc()): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($row['course_code']); ?></td>
                                                <td><?php echo htmlspecialchars($row['course_name']); ?></td>
                                                <td><?php echo $row['feedback_count']; ?></td>
                                                <td><?php echo $row['avg_r1'] ? number_format($row['avg_r1'], 2) : 'N/A'; ?></td>
                                                <td><?php echo $row['avg_r2'] ? number_format($row['avg_r2'], 2) : 'N/A'; ?></td>
                                                <td><?php echo $row['avg_r3'] ? number_format($row['avg_r3'], 2) : 'N/A'; ?></td>
                                                <td><?php echo $row['avg_r4'] ? number_format($row['avg_r4'], 2) : 'N/A'; ?></td>
                                                <td><?php echo $row['avg_r5'] ? number_format($row['avg_r5'], 2) : 'N/A'; ?></td>
                                                <td>
                                                    <strong><?php echo $row['avg_rating'] ? number_format($row['avg_rating'], 2) : 'N/A'; ?>/5</strong>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle"></i> No performance data available yet.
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
