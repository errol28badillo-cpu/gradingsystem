<?php
/**
 * Add New Student
 */

require_once '../../includes/db_connect.php';
require_once '../../includes/config.php';

requireAuth();

$pageTitle = 'Add New Student';
$activePage = 'students';

// Get current school year
$currentSY = getRow("SELECT * FROM school_years WHERE status = 'active' LIMIT 1");
$syId = $currentSY['sy_id'] ?? 0;

// Get grade levels
$gradeLevels = getRows("SELECT * FROM grade_levels ORDER BY grade_order");

// Get sections
$sections = getRows("
    SELECT s.*, g.grade_name 
    FROM sections s 
    JOIN grade_levels g ON s.grade_id = g.grade_id 
    WHERE s.status = 'active'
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
    
    // Check LRN uniqueness
    if ($lrn && getRow("SELECT student_id FROM students WHERE lrn = ?", [$lrn])) {
        $errors[] = 'LRN already exists.';
    }
    
    if (empty($errors)) {
        // Handle profile image upload
        $profileImage = 'default-student.png';
        if (!empty($_FILES['profile_image']['name'])) {
            $uploadDir = PROFILE_PATH;
            $fileName = time() . '_' . basename($_FILES['profile_image']['name']);
            $uploadFile = $uploadDir . $fileName;
            
            $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
            if (in_array($_FILES['profile_image']['type'], $allowedTypes)) {
                if (move_uploaded_file($_FILES['profile_image']['tmp_name'], $uploadFile)) {
                    $profileImage = $fileName;
                }
            }
        }
        
        $sql = "INSERT INTO students (lrn, first_name, last_name, middle_name, gender, birthdate, age, 
                address, contact_number, parent_name, parent_contact, grade_id, section_id, sy_id, profile_image) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $params = [$lrn, $firstName, $lastName, $middleName, $gender, $birthdate, $age,
                   $address, $contactNumber, $parentName, $parentContact, $gradeId, $sectionId, $syId, $profileImage];
        
        if (executeQuery($sql, $params)) {
            $newStudentId = lastInsertId();
            logActivity($_SESSION['user_id'], 'Add Student', "Added new student: $firstName $lastName");
            
            $_SESSION['success'] = 'Student added successfully!';
            redirect('modules/students/student-list.php');
        } else {
            $errors[] = 'Failed to add student. Please try again.';
        }
    }
}

include '../../includes/header.php';
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1">Add New Student</h4>
            <p class="text-muted mb-0">Create a new student record</p>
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

    <form method="POST" action="" enctype="multipart/form-data" class="needs-validation" novalidate>
        <div class="row">
            <!-- Personal Information -->
            <div class="col-lg-8">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-user me-2"></i>Personal Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">LRN</label>
                                <input type="text" class="form-control" name="lrn" placeholder="Learner Reference Number">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">First Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="first_name" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Last Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="last_name" required>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Middle Name</label>
                                <input type="text" class="form-control" name="middle_name">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Gender <span class="text-danger">*</span></label>
                                <select class="form-select" name="gender" required>
                                    <option value="">Select Gender</option>
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Birthdate</label>
                                <input type="date" class="form-control" name="birthdate">
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Address</label>
                            <textarea class="form-control" name="address" rows="2"></textarea>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Contact Number</label>
                                <input type="text" class="form-control" name="contact_number">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Parent/Guardian Name</label>
                                <input type="text" class="form-control" name="parent_name">
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Parent Contact</label>
                                <input type="text" class="form-control" name="parent_contact">
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Academic Information -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-school me-2"></i>Academic Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Grade Level <span class="text-danger">*</span></label>
                                <select class="form-select" name="grade_id" id="gradeSelect" required>
                                    <option value="">Select Grade Level</option>
                                    <?php foreach ($gradeLevels as $grade): ?>
                                        <option value="<?php echo $grade['grade_id']; ?>"><?php echo $grade['grade_name']; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Section <span class="text-danger">*</span></label>
                                <select class="form-select" name="section_id" id="sectionSelect" required>
                                    <option value="">Select Section</option>
                                    <?php foreach ($sections as $section): ?>
                                        <option value="<?php echo $section['section_id']; ?>" data-grade="<?php echo $section['grade_id']; ?>">
                                            <?php echo $section['grade_name'] . ' - ' . $section['section_name']; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">School Year</label>
                                <input type="text" class="form-control" value="<?php echo $currentSY['school_year']; ?>" disabled>
                                <input type="hidden" name="sy_id" value="<?php echo $syId; ?>">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Profile Image -->
            <div class="col-lg-4">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-image me-2"></i>Profile Image</h5>
                    </div>
                    <div class="card-body text-center">
                        <img src="<?php echo BASE_URL; ?>uploads/profiles/default-student.png" 
                             alt="Profile Preview" id="profilePreview" class="rounded-circle mb-3"
                             width="150" height="150" style="object-fit: cover;">
                        <input type="file" class="form-control image-input" name="profile_image" 
                               accept="image/*" data-preview="#profilePreview">
                    </div>
                </div>
                
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="fas fa-save me-2"></i>Save Student
                    </button>
                    <a href="student-list.php" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
// Filter sections by grade level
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
    
    sectionSelect.value = '';
});
</script>

<?php include '../../includes/footer.php'; ?>
