<?php require_once __DIR__ . '/../layout/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3 class="fw-bold mb-0">
                        <i class="fas fa-user-edit text-primary"></i> Edit Student
                    </h3>
                    <a href="index.php?page=student&action=index" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left"></i> Back
                    </a>
                </div>

                <?php if(isset($_GET['error'])): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle"></i> Error updating student. Please try again.
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <!-- Display current profile picture -->
                <?php if(!empty($student['profile_pic'])): ?>
                <div class="text-center mb-4">
                    <img src="uploads/<?php echo htmlspecialchars($student['profile_pic']); ?>" 
                         class="avatar-large" 
                         alt="Current Profile">
                    <p class="small text-muted mt-2">Current Profile Picture</p>
                </div>
                <?php endif; ?>

                <form action="index.php?page=student&action=update" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="id" value="<?php echo htmlspecialchars($student['id']); ?>">
                    <input type="hidden" name="current_pic" value="<?php echo htmlspecialchars($student['profile_pic'] ?? ''); ?>">

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">
                                <i class="fas fa-user"></i> First Name <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="fname" class="form-control" 
                                   value="<?php echo htmlspecialchars($student['fname']); ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">
                                <i class="fas fa-user"></i> Last Name <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="lname" class="form-control" 
                                   value="<?php echo htmlspecialchars($student['lname']); ?>" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">
                                <i class="fas fa-building"></i> Section
                            </label>
                            <input type="text" name="section" class="form-control" 
                                   value="<?php echo htmlspecialchars($student['section'] ?? ''); ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">
                                <i class="fas fa-calendar"></i> Date of Birth
                            </label>
                            <input type="date" name="dob" class="form-control" 
                                   value="<?php echo htmlspecialchars($student['dob'] ?? ''); ?>">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">
                                <i class="fas fa-phone"></i> Phone Number
                            </label>
                            <input type="tel" name="phone" class="form-control" 
                                   value="<?php echo htmlspecialchars($student['phone'] ?? ''); ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">
                                <i class="fas fa-venus-mars"></i> Gender
                            </label>
                            <select name="gender" class="form-select">
                                <option value="">Select Gender</option>
                                <option value="Male" <?php echo ($student['gender'] ?? '') == 'Male' ? 'selected' : ''; ?>>Male</option>
                                <option value="Female" <?php echo ($student['gender'] ?? '') == 'Female' ? 'selected' : ''; ?>>Female</option>
                                <option value="Other" <?php echo ($student['gender'] ?? '') == 'Other' ? 'selected' : ''; ?>>Other</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            <i class="fas fa-heart"></i> Hobby
                        </label>
                        <input type="text" name="hobby" class="form-control" 
                               value="<?php echo htmlspecialchars($student['hobby'] ?? ''); ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            <i class="fas fa-map-marker-alt"></i> Address
                        </label>
                        <textarea name="address" class="form-control" rows="3"><?php echo htmlspecialchars($student['address'] ?? ''); ?></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">
                            <i class="fas fa-image"></i> Change Profile Picture
                        </label>
                        <input type="file" name="profile_pic" class="form-control" accept="image/*">
                        <small class="text-muted">Leave empty to keep current picture. Accepted formats: JPG, PNG, GIF (Max 5MB)</small>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="fas fa-save"></i> Update Student
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>