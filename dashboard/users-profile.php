<?php include("includes/header.php");?>




<?php   
//edit user profile
    $error = [];
$success_messages = '';
$user_data = [];

$user_id = $_SESSION['user_id'] ?? null;

if (!$user_id) {
    die('Please log in to update your profile.');
}

// Fetch current user data for default values
try {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $user_data = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$user_data) {
        die('User not found.');
    }
} catch (PDOException $e) {
    die('Database error: Unable to fetch user data.');
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data with fallback to existing values
    $company = trim($_POST['company'] ?? '');
    $name = trim($_POST['name'] ?? '');
    $about = trim($_POST['about'] ?? '');
    $job = trim($_POST['job'] ?? '');
    $country = trim($_POST['country'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $phone_number = trim($_POST['phone_number'] ?? '');
    $facebook = trim($_POST['facebook'] ?? '');
    $linkedin = trim($_POST['linkedin'] ?? '');
    $instagram = trim($_POST['instagram'] ?? '');
    $twitter = trim($_POST['twitter'] ?? '');
    
    // Validation
    if (!empty($phone_number) && !preg_match('/^[\+]?[0-9\-\(\)\s]+$/', $phone_number)) {
        $errors[] = 'Please enter a valid phone number.';
    }
    
    // Validate social media URLs
    $social_fields = [
        'facebook' => $facebook,
        'linkedin' => $linkedin,
        'instagram' => $instagram,
        'twitter' => $twitter
    ];
    
    foreach ($social_fields as $field => $url) {
        if (!empty($url) && !filter_var($url, FILTER_VALIDATE_URL)) {
            $errors[] = ucfirst($field) . ' must be a valid URL.';
        }
    }
    
    // Handle profile image upload
    $image_path = $user_data['image']; // Keep existing image by default
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = 'uploads/profile_images/';
        
        // Create directory if it doesn't exist
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }
        
        $file_info = pathinfo($_FILES['image']['name']);
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
        $file_extension = strtolower($file_info['extension']);
        
        if (!in_array($file_extension, $allowed_extensions)) {
            $errors[] = 'Profile image must be JPG, JPEG, PNG, or GIF.';
        } elseif ($_FILES['image']['size'] > 5 * 1024 * 1024) { // 5MB limit
            $errors[] = 'Profile image must be less than 5MB.';
        } else {
            $new_filename = $user_id . '_' . time() . '.' . $file_extension;
            $new_filepath = $upload_dir . $new_filename;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $new_filepath)) {
                // Delete old image if exists
                if (!empty($user_data['image']) && file_exists($user_data['image'])) {
                    unlink($user_data['image']);
                }
                $image_path = $new_filepath;
            } else {
                $errors[] = 'Failed to upload profile image.';
            }
        }
    }
    
    // Handle ID photos upload (multiple files)
    $id_photos_json = $user_data['id_photos']; // Keep existing by default
    if (isset($_FILES['id_photos']) && !empty($_FILES['id_photos']['name'][0])) {
        $id_upload_dir = 'uploads/id_photos/';
        
        // Create directory if it doesn't exist
        if (!is_dir($id_upload_dir)) {
            mkdir($id_upload_dir, 0755, true);
        }
        
        $id_photos_array = [];
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'pdf'];
        
        for ($i = 0; $i < count($_FILES['id_photos']['name']); $i++) {
            if ($_FILES['id_photos']['error'][$i] === UPLOAD_ERR_OK) {
                $file_info = pathinfo($_FILES['id_photos']['name'][$i]);
                $file_extension = strtolower($file_info['extension']);
                
                if (!in_array($file_extension, $allowed_extensions)) {
                    $errors[] = 'ID photos must be JPG, JPEG, PNG, or PDF.';
                    break;
                } elseif ($_FILES['id_photos']['size'][$i] > 10 * 1024 * 1024) { // 10MB limit
                    $errors[] = 'Each ID photo must be less than 10MB.';
                    break;
                } else {
                    $new_filename = $user_id . '_id_' . $i . '_' . time() . '.' . $file_extension;
                    $new_filepath = $id_upload_dir . $new_filename;
                    
                    if (move_uploaded_file($_FILES['id_photos']['tmp_name'][$i], $new_filepath)) {
                        $id_photos_array[] = $new_filepath;
                    } else {
                        $errors[] = 'Failed to upload one or more ID photos.';
                        break;
                    }
                }
            }
        }
        
        if (!empty($id_photos_array) && empty($errors)) {
            // Delete old ID photos if they exist
            if (!empty($user_data['id_photos'])) {
                $old_photos = json_decode($user_data['id_photos'], true);
                if (is_array($old_photos)) {
                    foreach ($old_photos as $old_photo) {
                        if (file_exists($old_photo)) {
                            unlink($old_photo);
                        }
                    }
                }
            }
            $id_photos_json = json_encode($id_photos_array);
        }
    }
    
    // If no validation errors, update the database
    if (empty($errors)) {
        try {
            $sql = "UPDATE users SET 
                    company = ?, 
                    name = ?, 
                    about = ?, 
                    job = ?, 
                    country = ?, 
                    address = ?, 
                    phone_number = ?, 
                    image = ?, 
                    id_photos = ?, 
                    facebook = ?, 
                    linkedin = ?, 
                    instagram = ?, 
                    twitter = ?
                    WHERE id = ?";
            
            $stmt = $pdo->prepare($sql);
            $result = $stmt->execute([
                $company ?: null,
                $name ?: null,
                $about ?: null,
                $job ?: null,
                $country ?: null,
                $address ?: null,
                $phone_number ?: null,
                $image_path ?: null,
                $id_photos_json ?: null,
                $facebook ?: null,
                $linkedin ?: null,
                $instagram ?: null,
                $twitter ?: null,
                $user_id
            ]);
            
            if ($result) {
                $success_message = 'Profile updated successfully!';
                // Refresh user data
                $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
                $stmt->execute([$user_id]);
                $user_data = $stmt->fetch(PDO::FETCH_ASSOC);
            } else {
                $errors[] = 'Failed to update profile. Please try again.';
            }
        } catch (PDOException $e) {
            $errors[] = 'Database error occurred. Please try again.';
            error_log("Profile update error: " . $e->getMessage());
        }
    }
}

// Decode ID photos for display
$id_photos_display = [];
if (!empty($user_data['id_photos'])) {
    $id_photos_display = json_decode($user_data['id_photos'], true) ?: [];
}
?>



<?php
 // password update section
 $errors = [];
$success_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $current_password = $_POST['current_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $user_id = $_SESSION['user_id'] ?? null;
    
    // Basic validation
    if (empty($current_password)) {
        $errors[] = 'Current password is required.';
    }
    
    if (empty($new_password)) {
        $errors[] = 'New password is required.';
    } elseif (strlen($new_password) < 8) {
        $errors[] = 'New password must be at least 8 characters long.';
    }
    
    if (empty($confirm_password)) {
        $errors[] = 'Please confirm your new password.';
    } elseif ($new_password !== $confirm_password) {
        $errors[] = 'New password and confirmation do not match.';
    }
    
    if (!$user_id) {
        $errors[] = 'User not logged in.';
    }
    
    // If no validation errors, proceed with password update
    if (empty($errors)) {
        try {
            // Get current password hash from database
            $stmt = $pdo->prepare("SELECT password FROM users WHERE id = ?");
            $stmt->execute([$user_id]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$user) {
                $errors[] = 'User not found.';
            } elseif (!password_verify($current_password, $user['password'])) {
                $errors[] = 'Current password is incorrect.';
            } else {
                // Current password is correct, update to new password
                $new_password_hash = password_hash($new_password, PASSWORD_DEFAULT);
                
                $update_stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
                $update_result = $update_stmt->execute([$new_password_hash, $user_id]);
                
                if ($update_result) {
                    $success_message = 'Password updated successfully!';
                    // Clear form data
                    $_POST = [];
                } else {
                    $errors[] = 'Failed to update password. Please try again.';
                }
            }
        } catch (PDOException $e) {
            $errors[] = 'Database error occurred. Please try again.';
            // Log the actual error for debugging
            error_log("Password update error: " . $e->getMessage());
        }
    }
}

?>

?>

  <main id="main" class="main">

    <div class="pagetitle">
      <h1>Profile</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.html">Home</a></li>
          <li class="breadcrumb-item">Users</li>
          <li class="breadcrumb-item active">Profile</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <section class="section profile">
      <div class="row">
        <div class="col-xl-4">

          <div class="card">
            <div class="card-body profile-card pt-4 d-flex flex-column align-items-center">

              <img src="<?php echo !empty($user_data['image']) && file_exists($user_data['image']) ? htmlspecialchars($user_data['image']) : 'assets/img/profile-img2.jpg'; ?>" alt="Profile" class="rounded-circle">
              <h2><?php echo htmlspecialchars($user_data['name'] ?? ''); ?></h2>
              <h3><?php echo htmlspecialchars($user_data['job'] ?? ''); ?></h3>
              <div class="social-links mt-2">
                <a href="<?php echo htmlspecialchars($user_data['twitter'] ?? ''); ?>" class="twitter"><i class="bi bi-twitter"></i></a>
                <a href="<?php echo htmlspecialchars($user_data['facebook'] ?? ''); ?>" class="facebook"><i class="bi bi-facebook"></i></a>
                <a href="<?php echo htmlspecialchars($user_data['instagram'] ?? ''); ?>" class="instagram"><i class="bi bi-instagram"></i></a>
                <a href="<?php echo htmlspecialchars($user_data['linkedin'] ?? ''); ?>" class="linkedin"><i class="bi bi-linkedin"></i></a>
              </div>
            </div>
          </div>

        </div>

        <div class="col-xl-8">

          <div class="card">
            <div class="card-body pt-3">
              <!-- Bordered Tabs -->
              <ul class="nav nav-tabs nav-tabs-bordered">

                <li class="nav-item">
                  <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#profile-overview">Overview</button>
                </li>

                <li class="nav-item">
                  <a class="nav-link" href="#profile-edit" data-bs-toggle="tab" data-bs-target="#profile-edit">Edit Profile</a>
                </li>

                <li class="nav-item">
                  <a class="nav-link"  data-bs-toggle="tab" data-bs-target="#profile-settings" href="#profile-settings">Settings</a>
                </li>

                <li class="nav-item">
                  <a class="nav-link" href="#profile-change-password" data-bs-toggle="tab" data-bs-target="#profile-change-password">Change Password</a>
                </li>

              </ul>
              <div class="tab-content pt-2">

                <div class="tab-pane fade show active profile-overview" id="profile-overview">
                  <h5 class="card-title">About Me</h5>
                  <p class="small fst-italic"><?php echo htmlspecialchars($user_data['about'] ?? ''); ?></p>

                  <h5 class="card-title">Profile Details</h5>

                  <div class="row">
                    <div class="col-lg-3 col-md-4 label ">Full Name</div>
                    <div class="col-lg-9 col-md-8"><?php echo htmlspecialchars($user_data['name'] ?? ''); ?></div>
                  </div>

                  <div class="row">
                    <div class="col-lg-3 col-md-4 label">Company</div>
                    <div class="col-lg-9 col-md-8"><?php echo htmlspecialchars($user_data['company'] ?? ''); ?></div>
                  </div>

                  <div class="row">
                    <div class="col-lg-3 col-md-4 label">Job</div>
                    <div class="col-lg-9 col-md-8"><?php echo htmlspecialchars($user_data['job'] ?? ''); ?></div>
                  </div>

                  <div class="row">
                    <div class="col-lg-3 col-md-4 label">Country</div>
                    <div class="col-lg-9 col-md-8"><?php echo ($user_data['country'] ?? ''); ?></div>
                  </div>

                  <div class="row">
                    <div class="col-lg-3 col-md-4 label">Address</div>
                    <div class="col-lg-9 col-md-8"><?php echo htmlspecialchars($user_data['address'] ?? ''); ?></div>
                  </div>

                  <div class="row">
                    <div class="col-lg-3 col-md-4 label">Phone</div>
                    <div class="col-lg-9 col-md-8"><?php echo htmlspecialchars($user_data['phone_number'] ?? ''); ?></div>
                  </div>

                  <div class="row">
                    <div class="col-lg-3 col-md-4 label">Email</div>
                    <div class="col-lg-9 col-md-8"><?php echo $_SESSION['email']; ?></div>
                  </div>

                </div>

                <div class="tab-pane fade profile-edit pt-3" id="profile-edit">

                  <!-- Profile Edit Form -->

                      <?php if (!empty($error)): ?>
                          <div class="error">
                              <ul style="margin: 0; padding-left: 20px;">
                                  <?php foreach ($errors as $error): ?>
                                      <li><?php echo htmlspecialchars($error); ?></li>
                                  <?php endforeach; ?>
                              </ul>
                          </div>
                      <?php endif; ?>
                      
                      <?php if ($success_messages): ?>
                          <div class="success">
                              <?php echo htmlspecialchars($success_message); ?>
                          </div>
                      <?php endif; ?>
                  <form method="POST" action="users-profile.php?tab=profile-edit" enctype="multipart/form-data">

                         <!-- Hidden fields for removal flags -->
                            <input type="hidden" name="remove_image" id="removeImageFlag" value="0">
                            <input type="hidden" name="remove_id_photos" id="removeIdPhotosFlag" value="0">

                    <!-- Profile Image Section -->
                            <div class="row mb-3">
                                <label for="profileImage" class="col-md-4 col-lg-3 col-form-label">Profile Image <span class="text-danger">*</span></label>
                                <div class="col-md-8 col-lg-9">
                                    <!-- Profile image preview -->
                                    <img src="<?php echo !empty($user_data['image']) && file_exists($user_data['image']) ? htmlspecialchars($user_data['image']) : 'assets/img/profile-img2.jpg'; ?>" 
                                         alt="Profile" class="img-thumbnail mb-2" id="previewImage" style="max-width: 150px;">
                                    
                                    <div class="pt-2">
                                        <!-- File input -->
                                        <input type="file" name="image" id="profileImage" class="form-control form-control-sm" accept="image/*">
                                        <small class="text-muted">Max size: 5MB. Formats: JPG, JPEG, PNG, GIF</small>
                                        
                                        <!-- Remove button -->
                                        <button type="button" class="btn btn-danger btn-sm mt-2" id="removeImage" title="Remove my profile image">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                    <div class="row mb-3">
                      <label for="fullName" class="col-md-4 col-lg-3 col-form-label">Full Name</label>
                      <div class="col-md-8 col-lg-9">
                        <input name="name" type="text" class="form-control" id="fullName" value="<?php echo htmlspecialchars($user_data['name'] ?? ''); ?>">
                      </div>
                    </div>

                    <div class="row mb-3">
                      <label for="about" class="col-md-4 col-lg-3 col-form-label">About Me <span class="text-danger">*</span></label>
                      <div class="col-md-8 col-lg-9">
                        <textarea name="about" class="form-control" id="about"  style="height: 100px"><?php echo htmlspecialchars($user_data['about'] ?? ''); ?> </textarea>
                      </div>
                    </div>

                    <div class="row mb-3">
                      <label for="company" class="col-md-4 col-lg-3 col-form-label">Company</label>
                      <div class="col-md-8 col-lg-9">
                        <input name="company" type="text" class="form-control" id="company" placeholder="company" value="<?php echo htmlspecialchars($user_data['company'] ?? ''); ?>">
                      </div>
                    </div>

                    <div class="row mb-3">
                      <label for="job" class="col-md-4 col-lg-3 col-form-label">Job <span class="text-danger">*</span></label>
                      <div class="col-md-8 col-lg-9">
                        <input name="job" type="text" class="form-control" id="Job" value="<?php echo htmlspecialchars($user_data['job'] ?? ''); ?>">
                      </div>
                    </div>

                    <div class="row mb-3">
                      <label for="Country" class="col-md-4 col-lg-3 col-form-label">Country <span class="text-danger">*</span></label>
                      <div class="col-md-8 col-lg-9">
                        <select id="country" class="form-select" name="country">
                        <option value="">Select Country</option>
                        <option value="US" <?php echo ($user_data['country'] ?? '') === 'US' ? 'selected' : ''; ?>>United States</option>
                        <option value="CA" <?php echo ($user_data['country'] ?? '') === 'CA' ? 'selected' : ''; ?>>Canada</option>
                        <option value="GB" <?php echo ($user_data['country'] ?? '') === 'GB' ? 'selected' : ''; ?>>United Kingdom</option>
                        <option value="AU" <?php echo ($user_data['country'] ?? '') === 'AU' ? 'selected' : ''; ?>>Australia</option>
                        <option value="DE" <?php echo ($user_data['country'] ?? '') === 'DE' ? 'selected' : ''; ?>>Germany</option>
                        <option value="FR" <?php echo ($user_data['country'] ?? '') === 'FR' ? 'selected' : ''; ?>>France</option>
                        <option value="IN" <?php echo ($user_data['country'] ?? '') === 'IN' ? 'selected' : ''; ?>>India</option>
                        <option value="JP" <?php echo ($user_data['country'] ?? '') === 'JP' ? 'selected' : ''; ?>>Japan</option>
                        <!-- Add more countries as needed -->
                    </select>
                      </div>
                    </div>

                    <div class="row mb-3">
                      <label for="Address" class="col-md-4 col-lg-3 col-form-label">Address <span class="text-danger">*</span></label>
                      <div class="col-md-8 col-lg-9">
                        <input name="address" type="text" class="form-control" id="Address" value="<?php echo htmlspecialchars($user_data['address'] ?? ''); ?>">
                      </div>
                    </div>

                    <div class="row mb-3">
                      <label for="Phone" class="col-md-4 col-lg-3 col-form-label">Phone <span class="text-danger">*</span></label>
                      <div class="col-md-8 col-lg-9">
                        <input name="phone_number" type="text" class="form-control" id="Phone" value="<?php echo htmlspecialchars($user_data['phone_number'] ?? ''); ?>" placeholder="1 234 567 8900">
                      </div>
                    </div>

                    <div class="row mb-3">
                      <label for="Email" class="col-md-4 col-lg-3 col-form-label">Email</label>
                      <div class="col-md-8 col-lg-9">
                        <input name="email" type="email" class="form-control" id="Email" value="<?php echo $_SESSION['email']; ?>">
                      </div>
                    </div>

                        <div class="row mb-3">
                                <label for="id_photos" class="col-md-4 col-lg-3 col-form-label">ID Photos<span class="text-danger">*</span><span class="text-danger">*</span></label>
                                <div class="col-md-8 col-lg-9">
                                    <input type="file" id="id_photos" name="id_photos[]" class="form-control form-control-sm" accept="image/*,.pdf" multiple>
                                    <small class="text-muted">Max size: 10MB per file. Formats: JPG, JPEG, PNG, PDF. Select multiple files.</small>
                                    
                                    <!-- Current ID Photos Display -->
                                    <?php if (!empty($id_photos_display)): ?>
                                        <div class="mt-2" id="currentIdPhotos">
                                            <strong>Current ID Photos:</strong><br>
                                            <div class="d-flex flex-wrap gap-2 mt-1">
                                                <?php foreach ($id_photos_display as $index => $photo): ?>
                                                    <a href="<?php echo htmlspecialchars($photo); ?>" target="_blank" class="btn btn-outline-primary btn-sm">
                                                        <i class="bi bi-<?php echo strtolower(pathinfo($photo, PATHINFO_EXTENSION)) === 'pdf' ? 'file-earmark-pdf' : 'image'; ?>"></i>
                                                        Document <?php echo $index + 1; ?>
                                                    </a>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <!-- Remove ID Photos button -->
                                    <?php if (!empty($id_photos_display)): ?>
                                        <button type="button" class="btn btn-danger btn-sm mt-2" id="removeIdPhotos" title="Remove all ID photos">
                                            <i class="bi bi-trash"></i> Remove All ID Photos
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>

                    <div class="row mb-3">
                      <label for="Twitter" class="col-md-4 col-lg-3 col-form-label">Twitter Profile</label>
                      <div class="col-md-8 col-lg-9">
                        <input name="twitter" type="text" class="form-control" id="Twitter" value="<?php echo htmlspecialchars($user_data['twitter'] ?? ''); ?>"
                               placeholder="https://x.com/username (optional)">
                      </div>
                    </div>

                    <div class="row mb-3">
                      <label for="facebook" class="col-md-4 col-lg-3 col-form-label">Facebook Profile</label>
                      <div class="col-md-8 col-lg-9">
                        <input name="facebook" type="text" class="form-control" id="Facebook" value="<?php echo htmlspecialchars($user_data['facebook'] ?? ''); ?>"
                               placeholder="https://facebook.com/username (optional)">
                      </div> 
                    </div>

                    <div class="row mb-3">
                      <label for="Instagram" class="col-md-4 col-lg-3 col-form-label">Instagram Profile</label>
                      <div class="col-md-8 col-lg-9">
                        <input name="instagram" type="text" class="form-control" id="Instagram" value="<?php echo htmlspecialchars($user_data['instagram'] ?? ''); ?>"
                               placeholder="https://instagram.com/username (optional)">
                      </div>
                    </div>

                    <div class="row mb-3">
                      <label for="Linkedin" class="col-md-4 col-lg-3 col-form-label">Linkedin Profile</label>
                      <div class="col-md-8 col-lg-9">
                        <input name="linkedin" type="text" class="form-control" id="Linkedin" value="<?php echo htmlspecialchars($user_data['linkedin'] ?? ''); ?>"
                               placeholder="https://linkedin.com/in/username (optional)">
                      </div>
                    </div>

                    <div class="text-center">
                      <button type="submit" class="btn btn-primary">Save Changes</button>
                    </div>
                  </form><!-- End Profile Edit Form -->

                </div>

                <div class="tab-pane fade pt-3" id="profile-settings">

                  <!-- Settings Form -->
                  <form>

                    <div class="row mb-3">
                      <label for="fullName" class="col-md-4 col-lg-3 col-form-label">Email Notifications</label>
                      <div class="col-md-8 col-lg-9">
                        <div class="form-check">
                          <input class="form-check-input" type="checkbox" id="changesMade" checked>
                          <label class="form-check-label" for="changesMade">
                            Changes made to your account
                          </label>
                        </div>
                        <div class="form-check">
                          <input class="form-check-input" type="checkbox" id="newProducts" checked>
                          <label class="form-check-label" for="newProducts">
                            Information on new products and services
                          </label>
                        </div>
                        <div class="form-check">
                          <input class="form-check-input" type="checkbox" id="proOffers">
                          <label class="form-check-label" for="proOffers">
                            Marketing and promo offers
                          </label>
                        </div>
                        <div class="form-check">
                          <input class="form-check-input" type="checkbox" id="securityNotify" checked disabled>
                          <label class="form-check-label" for="securityNotify">
                            Security alerts
                          </label>
                        </div>
                      </div>
                    </div>

                    <div class="text-center">
                      <button type="submit" class="btn btn-primary">Save Changes</button>
                    </div>
                  </form><!-- End settings Form -->

                </div>




                <div class="tab-pane fade pt-3" id="profile-change-password">
                  <!-- Change Password Form -->
         
                      <?php if (!empty($errors)): ?>
                            <div class="alert alert-danger">
                                <ul style="margin: 0; padding-left: 20px;">
                                  <?php foreach ($errors as $error): ?>
                                      <li><?php echo htmlspecialchars($error); ?></li>
                                  <?php endforeach; ?>
                              </ul>
                          </div>
                      <?php endif; ?>
                      
                      <?php if ($success_message): ?>
                          <div class="alert alert-success">
                              <?php echo htmlspecialchars($success_message); ?>
                          </div>
                      <?php endif; ?>

                  <form method="POST" action="users-profile.php?tab=profile-change-password"> 

                    <div class="row mb-3">
                      <label for="currentPassword" class="col-md-4 col-lg-3 col-form-label">Current Password</label>
                      <div class="col-md-8 col-lg-9">
                        <input name="current_password" type="password" class="form-control" id="currentPassword">
                      </div>
                    </div>

                    <div class="row mb-3">
                      <label for="newPassword" class="col-md-4 col-lg-3 col-form-label">New Password</label>
                      <div class="col-md-8 col-lg-9">
                        <input name="new_password" type="password" class="form-control" id="newPassword">
                      </div>
                    </div>

                    <div class="row mb-3">
                      <label for="confirm_Password" class="col-md-4 col-lg-3 col-form-label">Re-enter New Password</label>
                      <div class="col-md-8 col-lg-9">
                        <input name="confirm_password" type="password" class="form-control" id="renewPassword">
                      </div>
                    </div>

                    <div class="text-center">
                      <button type="submit" class="btn btn-primary">Change Password</button>
                    </div>
                  </form><!-- End Change Password Form -->

                </div>

              </div><!-- End Bordered Tabs -->

            </div>
          </div>

        </div>
      </div>
    </section>

  </main><!-- End #main -->

  <script>
document.addEventListener("DOMContentLoaded", function() {
  // Get tab from URL query (e.g., ?tab=tab2)
  const params = new URLSearchParams(window.location.search);
  const activeTab = params.get("tab");
  if (activeTab) {
    let triggerEl = document.querySelector(`[href="#${activeTab}"]`);
    if (triggerEl) {
      new bootstrap.Tab(triggerEl).show();
    }
  }
});
</script>

  
    
    <script>
    const fileInput = document.getElementById('profileImage');
    const previewImage = document.getElementById('previewImage');
    const removeBtn = document.getElementById('removeImage');
    const removeImageFlag = document.getElementById('removeImageFlag');
    const defaultImage = 'assets/img/profile-img2.jpg';
    const currentImage = previewImage.src;

    // Show preview on file select
    fileInput.addEventListener('change', function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                previewImage.src = e.target.result;
                removeImageFlag.value = '0'; // Reset remove flag
            }
            reader.readAsDataURL(file);
        }
    });

    // Handle remove image
    removeBtn.addEventListener('click', function() {
        previewImage.src = defaultImage;
        fileInput.value = ''; // Clear file input
        removeImageFlag.value = '1'; // Set remove flag
    });

    // Handle ID Photos removal
    const removeIdPhotosBtn = document.getElementById('removeIdPhotos');
    const removeIdPhotosFlag = document.getElementById('removeIdPhotosFlag');
    const currentIdPhotos = document.getElementById('currentIdPhotos');
    
    if (removeIdPhotosBtn) {
        removeIdPhotosBtn.addEventListener('click', function() {
            if (confirm('Are you sure you want to remove all ID photos?')) {
                removeIdPhotosFlag.value = '1';
                currentIdPhotos.style.display = 'none';
                this.style.display = 'none';
                document.getElementById('id_photos').value = ''; // Clear file input
            }
        });
    }
    
    // Reset ID photos flag when new files are selected
    document.getElementById('id_photos').addEventListener('change', function() {
        if (this.files.length > 0) {
            removeIdPhotosFlag.value = '0';
        }
    });
    </script>
  <?php include("includes/footer.php");?>