<?php require_once __DIR__ . '/../layout/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold text-dark">Student Directory</h2>
        <p class="text-muted">Manage your students and their details.</p>
    </div>
    <a href="index.php?page=student&action=create" class="btn btn-primary px-4 shadow-sm">
        <i class="fas fa-plus"></i> Add Student
    </a>
</div>

<?php if(isset($_GET['msg'])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle"></i>
        <?php 
        if($_GET['msg'] == 'created') echo 'Student created successfully!';
        elseif($_GET['msg'] == 'updated') echo 'Student updated successfully!';
        elseif($_GET['msg'] == 'deleted') echo 'Student deleted successfully!';
        else echo 'Operation completed successfully!';
        ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if(isset($_GET['error'])): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-circle"></i> An error occurred. Please try again.
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="card p-3">
    <?php if(count($students) > 0): ?>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Student</th>
                    <th>Contact</th>
                    <th>Section</th>
                    <th>Gender</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($students as $student): ?>
                <tr>
                    <td>
                        <div class="d-flex align-items-center">
                            <?php 
                            if (!empty($student['profile_pic'])) {
                                $img = "uploads/" . htmlspecialchars($student['profile_pic']);
                            } else {
                                $img = "https://via.placeholder.com/150";
                            }
                            ?>
                            <img src="<?php echo $img; ?>" class="avatar-small me-3" alt="Profile">
                            <div>
                                <div class="fw-bold">
                                    <?php echo htmlspecialchars($student['fname'] . " " . $student['lname']); ?>
                                </div>
                                <div class="small text-muted">
                                    <?php echo htmlspecialchars($student['hobby'] ?? 'No hobby'); ?>
                                </div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="small">
                            <i class="fas fa-phone text-muted me-1"></i> 
                            <?php echo htmlspecialchars($student['phone'] ?? 'N/A'); ?>
                        </div>
                        <div class="small text-muted">
                            <i class="fas fa-calendar text-muted me-1"></i>
                            <?php echo htmlspecialchars($student['dob'] ?? 'N/A'); ?>
                        </div>
                    </td>
                    <td>
                        <span class="badge bg-light text-dark border">
                            <?php echo htmlspecialchars($student['section'] ?? 'N/A'); ?>
                        </span>
                    </td>
                    <td>
                        <?php 
                        $gender = $student['gender'] ?? 'Other';
                        $badgeClass = ($gender == 'Male') ? 'bg-info' : (($gender == 'Female') ? 'bg-danger' : 'bg-secondary');
                        ?>
                        <span class="badge <?php echo $badgeClass; ?>">
                            <?php echo htmlspecialchars($gender); ?>
                        </span>
                    </td>
                    <td>
                        <a href="index.php?page=student&action=edit&id=<?php echo $student['id']; ?>" 
                           class="btn btn-sm btn-outline-primary" 
                           title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>
                        <a href="index.php?page=student&action=delete&id=<?php echo $student['id']; ?>" 
                           class="btn btn-sm btn-outline-danger" 
                           onclick="return confirm('Are you sure you want to delete this student?')"
                           title="Delete">
                            <i class="fas fa-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php else: ?>
    <div class="text-center py-5">
        <i class="fas fa-users fa-3x text-muted mb-3"></i>
        <h5 class="text-muted">No students found</h5>
        <p class="text-muted">Click "Add Student" to create your first student record.</p>
    </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>