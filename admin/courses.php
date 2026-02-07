<?php
require_once '../config/database.php';
require_once '../config/session.php';
requireUserType('admin');

$conn = getDBConnection();
$success = '';
$error = '';

// Handle course actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'add') {
        $courseCode = $_POST['course_code'] ?? '';
        $courseName = $_POST['course_name'] ?? '';
        $lecturerId = intval($_POST['lecturer_id'] ?? 0);
        $semester = $_POST['semester'] ?? '';
        $academicYear = $_POST['academic_year'] ?? '';
        
        $stmt = $conn->prepare("INSERT INTO courses (course_code, course_name, lecturer_id, semester, academic_year) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssiss", $courseCode, $courseName, $lecturerId, $semester, $academicYear);
        
        if ($stmt->execute()) {
            $success = 'Course added successfully!';
        } else {
            $error = 'Error adding course: ' . $conn->error;
        }
    } elseif ($action === 'delete') {
        $courseId = intval($_POST['course_id'] ?? 0);
        if ($courseId > 0) {
            $stmt = $conn->prepare("DELETE FROM courses WHERE course_id = ?");
            $stmt->bind_param("i", $courseId);
            if ($stmt->execute()) {
                $success = 'Course deleted successfully!';
            } else {
                $error = 'Error deleting course.';
            }
        }
    } elseif ($action === 'enroll') {
        $studentId = intval($_POST['student_id'] ?? 0);
        $courseId = intval($_POST['course_id'] ?? 0);
        if ($studentId > 0 && $courseId > 0) {
            $stmt = $conn->prepare("INSERT IGNORE INTO enrollments (student_id, course_id) VALUES (?, ?)");
            $stmt->bind_param("ii", $studentId, $courseId);
            if ($stmt->execute()) {
                $success = 'Student enrolled successfully!';
            } else {
                $error = 'Error enrolling student.';
            }
        }
    }
}

// Get all courses
$coursesQuery = "SELECT c.*, u.full_name as lecturer_name, 
                 COUNT(DISTINCT e.student_id) as enrolled_students,
                 COUNT(DISTINCT f.feedback_id) as feedback_count
                 FROM courses c
                 LEFT JOIN users u ON c.lecturer_id = u.user_id
                 LEFT JOIN enrollments e ON c.course_id = e.course_id
                 LEFT JOIN feedback f ON c.course_id = f.course_id
                 GROUP BY c.course_id
                 ORDER BY c.course_code";
$courses = $conn->query($coursesQuery);

// Get lecturers for dropdown
$lecturersQuery = "SELECT user_id, full_name FROM users WHERE user_type = 'lecturer' AND status = 'active' ORDER BY full_name";
$lecturers = $conn->query($lecturersQuery);

// Get students for enrollment
$studentsQuery = "SELECT user_id, full_name, student_id FROM users WHERE user_type = 'student' AND status = 'active' ORDER BY full_name";
$students = $conn->query($studentsQuery);

closeDBConnection($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Courses - Feedback System</title>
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
                    <h1 class="h2">Manage Courses</h1>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCourseModal">
                        <i class="fas fa-plus"></i> Add New Course
                    </button>
                </div>
                
                <?php if ($success): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?php echo htmlspecialchars($success); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <?php if ($error): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?php echo htmlspecialchars($error); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">All Courses</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Course Code</th>
                                        <th>Course Name</th>
                                        <th>Lecturer</th>
                                        <th>Semester</th>
                                        <th>Academic Year</th>
                                        <th>Enrolled</th>
                                        <th>Feedback</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($course = $courses->fetch_assoc()): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($course['course_code']); ?></td>
                                            <td><?php echo htmlspecialchars($course['course_name']); ?></td>
                                            <td><?php echo htmlspecialchars($course['lecturer_name']); ?></td>
                                            <td><?php echo htmlspecialchars($course['semester']); ?></td>
                                            <td><?php echo htmlspecialchars($course['academic_year']); ?></td>
                                            <td><?php echo $course['enrolled_students']; ?></td>
                                            <td><?php echo $course['feedback_count']; ?></td>
                                            <td>
                                                <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#enrollModal<?php echo $course['course_id']; ?>">
                                                    <i class="fas fa-user-plus"></i> Enroll
                                                </button>
                                                <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this course?');">
                                                    <input type="hidden" name="action" value="delete">
                                                    <input type="hidden" name="course_id" value="<?php echo $course['course_id']; ?>">
                                                    <button type="submit" class="btn btn-sm btn-danger">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                        
                                        <!-- Enroll Modal -->
                                        <div class="modal fade" id="enrollModal<?php echo $course['course_id']; ?>" tabindex="-1">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Enroll Student in <?php echo htmlspecialchars($course['course_code']); ?></h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <form method="POST" action="">
                                                        <div class="modal-body">
                                                            <input type="hidden" name="action" value="enroll">
                                                            <input type="hidden" name="course_id" value="<?php echo $course['course_id']; ?>">
                                                            
                                                            <div class="mb-3">
                                                                <label class="form-label">Select Student</label>
                                                                <select class="form-select" name="student_id" required>
                                                                    <option value="">-- Select Student --</option>
                                                                    <?php 
                                                                    $students->data_seek(0);
                                                                    while ($student = $students->fetch_assoc()): 
                                                                    ?>
                                                                        <option value="<?php echo $student['user_id']; ?>">
                                                                            <?php echo htmlspecialchars($student['full_name'] . ' (' . $student['student_id'] . ')'); ?>
                                                                        </option>
                                                                    <?php endwhile; ?>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                            <button type="submit" class="btn btn-primary">Enroll</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
    
    <!-- Add Course Modal -->
    <div class="modal fade" id="addCourseModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Course</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="add">
                        
                        <div class="mb-3">
                            <label class="form-label">Course Code</label>
                            <input type="text" class="form-control" name="course_code" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Course Name</label>
                            <input type="text" class="form-control" name="course_name" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Lecturer</label>
                            <select class="form-select" name="lecturer_id" required>
                                <option value="">-- Select Lecturer --</option>
                                <?php 
                                $lecturers->data_seek(0);
                                while ($lecturer = $lecturers->fetch_assoc()): 
                                ?>
                                    <option value="<?php echo $lecturer['user_id']; ?>">
                                        <?php echo htmlspecialchars($lecturer['full_name']); ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Semester</label>
                            <input type="text" class="form-control" name="semester" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Academic Year</label>
                            <input type="text" class="form-control" name="academic_year" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Add Course</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
