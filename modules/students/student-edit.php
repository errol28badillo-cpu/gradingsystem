<?php
/**
 * Edit Student
 */

require_once '../../includes/db_connect.php';
require_once '../../includes/config.php';

requireAuth();

$pageTitle = 'Edit Student';
$activePage = 'students';

$studentId = $_GET['id'] ?? 0;
$student = getRow("SELECT * FROM students WHERE student_id = ?", [$studentId]);

if (!$student) {
    $_SESSION['error'] = 'Student not found.';
    redirect('modules/students/student-list.php');
}

// Get grade levels
$gradeLevels = getRows("SELECT * FROM grade_levels ORDER BY grade_order");

// Get sections
$sections = getRows("
    SELECT s.*, g.grade_name 
    FROM sections s 
    JOIN grade_levels g ON s.grade_id = g.grade_id 
    ORDER BY g.grade_order, s.section_name
");

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $lrn = sanitize($_POST['lrn'] ?? '');
    $firstName = sanitize($_POST['first_name'] ?? '');
    $lastName = sanitize($_POST['last_name'] ?? '');
    $middleName = sanitize($_POST['middle_name'] ?? '');
    $gender = $_POST['gender'] ?? '';
    $birthdate = $_POST['birthdate'] ?? null;
    $address = sanitize($_POST['address'] ?? '');
    $contactNumber = sanitize($_POST['contact_number'] ?? '');
    $parentName = sanitize($_POST['parent_name'] ?? '');
    $parentContact = sanitize($_POST['parent_contact'] ?? '');
    $gradeId = $_POST['grade_id'] ?? 0;
    $sectionId = $_POST['section_id'] ?? 0;
    $status = $_POST['status'] ?? 'enrolled';
    
    // Calculate age
    $age = null;
    if ($birthdate) {
        $age = date_diff(date_create($birthdate), date_create('today'))->y;
    }
    
    // Validation
    if (empty($firstName)) $errors[] = 'First name is required.';
    if (empty($lastName)) $errors[] = 'Last name is required.';
    if (empty($gender)) $errors[] = 'Gender is required.';
    if (empty($gradeId)) $errors[] = 'Grade level is required.';
    if (empty($sectionId)) $errors[] = 'Section is required.';
    
    if (empty($errors)) {
        // Handle profile image upload
        $profileImage = $student['profile_image'];
        if (!empty($_FILES['profile_image']['name'])) {
            $uploadDir = PROFILE_PATH;
            $fileName = time() . '_' . basename($_FILES['profile_image']['name']);
            $uploadFile = $uploadDir . $fileName;
            
            $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
            if (in_array($_FILES['profile_image']['type'], $allowedTypes)) {
                if (move_uploaded_file($_FILES['profile_image']['tmp_name'], $uploadFile)) {
                    if ($profileImage != 'default-student.png' && file_exists($uploadDir . $profileImage)) {
                        unlink($uploadDir . $profileImage);
                    }
                    $profileImage = $fileName;
                }
            }
        }
        
        $sql = "UPDATE students SET lrn = ?, first_name = ?, last_name = ?, middle_name = ?, 
                gender = ?, birthdate = ?, age = ?, address = ?, contact_number = ?, 
                parent_name = ?, parent_contact = ?, grade_id = ?, section_id = ?, status = ?, profile_image = ? 
                WHERE student_id = ?";
        
        $params = [$lrn, $firstName, $lastName, $middleName, $gender, $birthdate, $age,
                   $address, $contactNumber, $parentName, $parentContact, $gradeId, $sectionId, $status, $profileImage, $studentId];
        
        if (executeQuery($sql, $params)) {
            logActivity($_SESSION['user_id'], 'Edit Student', "Updated student: $firstName $lastName");
            $_SESSION['success'] = 'Student updated successfully!';
            redirect('modules/students/student-list.php');
        } else {
            $errors[] = 'Failed to update student.';
        }
    }
}

include '../../includes/header.php';
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1">Edit Student</h4>
            <p class="text-muted mb-0">Update student information</p>
        </div>
        <a href="student-list.php" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-2"></i>Back to List
        </a>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ($errors as $error): ?>
                    <li><?php echo $error; ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" action="" enctype="multipart/form-data">
        <div class="row">
            <div class="col-lg-8">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-user me-2"></i>Personal Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">LRN</label>
                                <input type="text" class="form-control" name="lrn" value="<?php echo $student['lrn']; ?>">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">First Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="first_name" required value="<?php echo htmlspecialchars($student['first_name']); ?>">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Last Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="last_name" required value="<?php echo htmlspecialchars($student['last_name']); ?>">
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Middle Name</label>
                                <input type="text" class="form-control" name="middle_name" value="<?php echo htmlspecialchars($student['middle_name']); ?>">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Gender <span class="text-danger">*</span></label>
                                <select class="form-select" name="gender" required>
                                    <option value="Male" <?php echo $student['gender'] === 'Male' ? 'selected' : ''; ?>>Male</option>
                                    <option value="Female" <?php echo $student['gender'] === 'Female' ? 'selected' : ''; ?>>Female</option>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Birthdate</label>
                                <input type="date" class="form-control" name="birthdate" value="<?php echo $student['birthdate']; ?>">
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Address</label>
                            <textarea class="form-control" name="address" rows="2"><?php echo htmlspecialchars($student['address']); ?></textarea>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Contact Number</label>
                                <input type="text" class="form-control" name="contact_number" value="<?php echo $student['contact_number']; ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Parent/Guardian Name</label>
                                <input type="text" class="form-control" name="parent_name" value="<?php echo htmlspecialchars($student['parent_name']); ?>">
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Parent Contact</label>
                                <input type="text" class="form-control" name="parent_contact" value="<?php echo $student['parent_contact']; ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Status</label>
                                <select class="form-select" name="status">
                                    <option value="enrolled" <?php echo $student['status'] === 'enrolled' ? 'selected' : ''; ?>>Enrolled</option>
                                    <option value="dropped" <?php echo $student['status'] === 'dropped' ? 'selected' : ''; ?>>Dropped</option>
                                    <option value="transferred" <?php echo $student['status'] === 'transferred' ? 'selected' : ''; ?>>Transferred</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-school me-2"></i>Academic Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Grade Level <span class="text-danger">*</span></label>
                                <select class="form-select" name="grade_id" id="gradeSelect" required>
                                    <?php foreach ($gradeLevels as $grade): ?>
                                        <option value="<?php echo $grade['grade_id']; ?>" <?php echo $student['grade_id'] == $grade['grade_id'] ? 'selected' : ''; ?>>
                                            <?php echo $grade['grade_name']; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Section <span class="text-danger">*</span></label>
                                <select class="form-select" name="section_id" id="sectionSelect" required>
                                    <?php foreach ($sections as $section): ?>
                                        <option value="<?php echo $section['section_id']; ?>" 
                                                data-grade="<?php echo $section['grade_id']; ?>"
                                                <?php echo $student['section_id'] == $section['section_id'] ? 'selected' : ''; ?>>
                                            <?php echo $section['grade_name'] . ' - ' . $section['section_name']; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-image me-2"></i>Profile Image</h5>
                    </div>
                    <div class="card-body text-center">
                        <img src="<?php echo BASE_URL . 'uploads/profiles/' . $student['profile_image']; ?>" 
                             alt="Profile Preview" id="profilePreview" class="rounded-circle mb-3"
                             width="150" height="150" style="object-fit: cover;">
                        <input type="file" class="form-control image-input" name="profile_image" 
                               accept="image/*" data-preview="#profilePreview">
                    </div>
                </div>
                
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="fas fa-save me-2"></i>Update Student
                    </button>
                    <a href="student-list.php" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
document.getElementById('gradeSelect').addEventListener('change', function() {
    const gradeId = this.value;
    const sectionSelect = document.getElementById('sectionSelect');
    const options = sectionSelect.querySelectorAll('option');
    
    options.forEach(function(option) {
        if (option.value === '') {
            option.style.display = '';
        } else if (option.dataset.grade === gradeId) {
            option.style.display = '';
        } else {
            option.style.display = 'none';
        }
    });
});
</script>

<?php include '../../includes/footer.php'; ?>
