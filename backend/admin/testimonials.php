<?php
session_start();
require_once '../config/config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';
requireLogin();

// Get dimension requirements
$requirements = getImageDimensionRequirements();
$imageReq = $requirements['testimonial'];

$dbConfig = require BASE_PATH . '/config/database.php';
$prefix = $dbConfig['prefix'];
$message = '';
$error = '';
$editTestimonial = null;

// Handle CREATE
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_testimonial'])) {
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $upload = uploadFile($_FILES['image'], 'image', 'testimonial');
        if ($upload['success']) {
            $data = [
                'name' => sanitize($_POST['name']),
                'designation' => sanitize($_POST['designation'] ?? ''),
                'description' => sanitize($_POST['description']),
                'rating' => intval($_POST['rating'] ?? 5),
                'image_url' => $upload['url'],
                'filename' => $upload['filename'],
                'status' => 'active'
            ];
            $id = db()->insert('testimonials', $data);
            if ($id) {
                $message = "Testimonial added successfully!";
                header('Location: testimonials.php?msg=added');
                exit;
            } else {
                $error = "Failed to save testimonial to database";
                // Clean up uploaded file
                deleteFile($upload['filename'], 'image');
            }
        } else {
            $error = $upload['error'] ?? 'Failed to upload image';
        }
    } else {
        $error = "Please upload an image";
    }
}

if (isset($_GET['msg']) && $_GET['msg'] == 'added') $message = 'Testimonial added successfully!';

// Handle UPDATE
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_testimonial'])) {
    $id = (int)$_POST['testimonial_id'];
    $data = [
        'name' => sanitize($_POST['name']),
        'designation' => sanitize($_POST['designation'] ?? ''),
        'description' => sanitize($_POST['description']),
        'rating' => intval($_POST['rating'] ?? 5),
        'status' => sanitize($_POST['status'] ?? 'active')
    ];

    // Handle image upload if new image provided
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        // Delete old image
        $oldItem = db()->fetchOne("SELECT * FROM {$prefix}testimonials WHERE id = ?", [$id]);
        if ($oldItem && $oldItem['filename']) {
            deleteFile($oldItem['filename'], 'image');
        }

        // Upload new image
        $upload = uploadFile($_FILES['image'], 'image', 'testimonial');
        if ($upload['success']) {
            $data['image_url'] = $upload['url'];
            $data['filename'] = $upload['filename'];
        } else {
            $error = $upload['error'] ?? 'Failed to upload image';
        }
    }

    if (empty($error)) {
        $updated = db()->update('testimonials', $data, 'id = ?', [$id]);
        if ($updated !== false) {
            $message = "Testimonial updated successfully!";
            header('Location: testimonials.php?msg=updated');
            exit;
        } else {
            $error = "Failed to update testimonial";
        }
    }
}

if (isset($_GET['msg']) && $_GET['msg'] == 'updated') $message = 'Testimonial updated successfully!';

// Handle DELETE
if (isset($_GET['delete'])) {
    $item = db()->fetchOne("SELECT * FROM {$prefix}testimonials WHERE id = ?", [$_GET['delete']]);
    if ($item) {
        deleteFile($item['filename'], 'image');
        $deleted = db()->delete('testimonials', 'id = ?', [$_GET['delete']]);
        if ($deleted) {
            header('Location: testimonials.php?msg=deleted');
        } else {
            header('Location: testimonials.php?error=delete_failed');
        }
    } else {
        header('Location: testimonials.php?error=not_found');
    }
    exit;
}

if (isset($_GET['msg']) && $_GET['msg'] == 'deleted') $message = 'Testimonial deleted successfully!';
if (isset($_GET['error']) && $_GET['error'] == 'delete_failed') $error = 'Failed to delete testimonial';
if (isset($_GET['error']) && $_GET['error'] == 'not_found') $error = 'Testimonial not found';

// Load testimonial for editing
if (isset($_GET['edit'])) {
    $editTestimonial = db()->fetchOne("SELECT * FROM {$prefix}testimonials WHERE id = ?", [$_GET['edit']]);
}

$testimonials = db()->fetchAll("SELECT * FROM {$prefix}testimonials ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Testimonials - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; background: #f5f5f5; }
        .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px; }
        .header-content { max-width: 1200px; margin: 0 auto; display: flex; justify-content: space-between; align-items: center; }
        .back-btn { background: rgba(255,255,255,0.2); color: white; padding: 8px 15px; border-radius: 5px; text-decoration: none; }
        .container { max-width: 1200px; margin: 30px auto; padding: 0 20px; }
        .card { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); margin-bottom: 30px; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: 500; }
        .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; }
        .form-group textarea { min-height: 100px; resize: vertical; }
        .btn { padding: 12px 30px; background: #667eea; color: white; border: none; border-radius: 5px; cursor: pointer; }
        .btn-sm { padding: 5px 10px; font-size: 12px; }
        .btn-danger { background: #dc3545; }
        .alert-success { background: #d4edda; color: #155724; padding: 15px; border-radius: 5px; margin-bottom: 20px; }
        .alert-error { background: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #eee; }
        th { background: #f8f9fa; font-weight: 600; }
        tr:hover { background: #f8f9fa; }
        .testimonial-img { width: 50px; height: 50px; border-radius: 50%; object-fit: cover; }
        .rating { color: #ffa500; }
    </style>
</head>
<body>
    <div class="header">
        <div class="header-content">
            <h1><i class="fas fa-quote-right"></i> Testimonials</h1>
            <a href="dashboard.php" class="back-btn"><i class="fas fa-arrow-left"></i> Back</a>
        </div>
    </div>
    <div class="container">
        <?php if ($message): ?><div class="alert-success"><?php echo $message; ?></div><?php endif; ?>
        <?php if ($error): ?><div class="alert-error"><?php echo $error; ?></div><?php endif; ?>
        <div class="card">
            <h2><?php echo $editTestimonial ? 'Edit Testimonial' : 'Add New Testimonial'; ?></h2>
            <div style="background: #f0f8ff; padding: 15px; border-left: 4px solid #667eea; margin-bottom: 20px;">
                <h4 style="color: #667eea; margin-bottom: 10px;"><i class="fas fa-info-circle"></i> Profile Photo Requirements</h4>
                <ul style="margin: 0; padding-left: 20px; color: #555;">
                    <li><strong>Dimensions:</strong> <?php echo $imageReq['width']; ?>x<?php echo $imageReq['height']; ?>px (recommended)</li>
                    <li><strong>Minimum:</strong> <?php echo $imageReq['min_width']; ?>x<?php echo $imageReq['min_height']; ?>px</li>
                    <li><strong>Aspect Ratio:</strong> <?php echo $imageReq['ratio']; ?> (Square)</li>
                    <li><strong>Format:</strong> JPG, PNG</li>
                    <li><strong>Purpose:</strong> Customer profile picture for testimonials</li>
                    <li><strong>Note:</strong> Square images work best for circular display</li>
                </ul>
            </div>
            <form method="POST" enctype="multipart/form-data">
                <?php if ($editTestimonial): ?>
                    <input type="hidden" name="testimonial_id" value="<?php echo $editTestimonial['id']; ?>">
                <?php endif; ?>

                <div class="form-group">
                    <label>Customer Name *</label>
                    <input type="text" name="name" value="<?php echo htmlspecialchars($editTestimonial['name'] ?? ''); ?>" required>
                </div>

                <div class="form-group">
                    <label>Designation</label>
                    <input type="text" name="designation" placeholder="e.g., Tourist, Travel Blogger" value="<?php echo htmlspecialchars($editTestimonial['designation'] ?? ''); ?>">
                </div>

                <div class="form-group">
                    <label>Testimonial Description *</label>
                    <textarea name="description" required><?php echo htmlspecialchars($editTestimonial['description'] ?? ''); ?></textarea>
                </div>

                <div class="form-group">
                    <label>Rating *</label>
                    <select name="rating" required>
                        <option value="5" <?php echo ($editTestimonial['rating'] ?? 5) == 5 ? 'selected' : ''; ?>>5 Stars - Excellent</option>
                        <option value="4" <?php echo ($editTestimonial['rating'] ?? 5) == 4 ? 'selected' : ''; ?>>4 Stars - Very Good</option>
                        <option value="3" <?php echo ($editTestimonial['rating'] ?? 5) == 3 ? 'selected' : ''; ?>>3 Stars - Good</option>
                        <option value="2" <?php echo ($editTestimonial['rating'] ?? 5) == 2 ? 'selected' : ''; ?>>2 Stars - Fair</option>
                        <option value="1" <?php echo ($editTestimonial['rating'] ?? 5) == 1 ? 'selected' : ''; ?>>1 Star - Poor</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Customer Photo <?php echo $editTestimonial ? '(Leave empty to keep current)' : '*'; ?></label>
                    <input type="file" name="image" accept="image/*" <?php echo $editTestimonial ? '' : 'required'; ?>>
                    <?php if ($editTestimonial && $editTestimonial['image_url']): ?>
                        <div style="margin-top: 10px;">
                            <img src="<?php echo getImageUrl($editTestimonial['image_url']); ?>" alt="Current" class="testimonial-img" style="width: 100px; height: 100px;">
                            <small style="display: block; margin-top: 5px; color: #666;">Current photo</small>
                        </div>
                    <?php endif; ?>
                </div>

                <?php if ($editTestimonial): ?>
                <div class="form-group">
                    <label>Status</label>
                    <select name="status">
                        <option value="active" <?php echo ($editTestimonial['status'] ?? '') === 'active' ? 'selected' : ''; ?>>Active</option>
                        <option value="inactive" <?php echo ($editTestimonial['status'] ?? '') === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                    </select>
                </div>
                <?php endif; ?>

                <button type="submit" name="<?php echo $editTestimonial ? 'edit_testimonial' : 'add_testimonial'; ?>" class="btn">
                    <?php echo $editTestimonial ? 'Update Testimonial' : 'Add Testimonial'; ?>
                </button>

                <?php if ($editTestimonial): ?>
                    <a href="testimonials.php" class="btn" style="background: #6c757d; margin-left: 10px; text-decoration: none;">Cancel</a>
                <?php endif; ?>
            </form>
        </div>
        <div class="card">
            <h2>All Testimonials (<?php echo count($testimonials); ?>)</h2>
            <?php if (empty($testimonials)): ?>
                <p>No testimonials yet.</p>
            <?php else: ?>
                <table>
                    <tr>
                        <th>Photo</th>
                        <th>Name</th>
                        <th>Designation</th>
                        <th>Description</th>
                        <th>Rating</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                    <?php foreach ($testimonials as $test): ?>
                    <tr>
                        <td><img src="<?php echo getImageUrl($test['image_url']); ?>" alt="" class="testimonial-img"></td>
                        <td><?php echo htmlspecialchars($test['name']); ?></td>
                        <td><?php echo htmlspecialchars($test['designation']); ?></td>
                        <td><?php echo htmlspecialchars(substr($test['description'], 0, 100)); ?>...</td>
                        <td class="rating">
                            <?php for($i=0; $i<$test['rating']; $i++) echo '★'; ?>
                            <?php for($i=$test['rating']; $i<5; $i++) echo '☆'; ?>
                        </td>
                        <td>
                            <span style="padding: 3px 8px; border-radius: 3px; font-size: 11px; background: <?php echo $test['status'] === 'active' ? '#d4edda' : '#f8d7da'; ?>; color: <?php echo $test['status'] === 'active' ? '#155724' : '#721c24'; ?>;">
                                <?php echo ucfirst($test['status']); ?>
                            </span>
                        </td>
                        <td>
                            <a href="?edit=<?php echo $test['id']; ?>" class="btn btn-sm" style="background: #28a745; color: white; text-decoration: none;">Edit</a>
                            <a href="?delete=<?php echo $test['id']; ?>" onclick="return confirm('Are you sure you want to delete this testimonial?')" class="btn btn-sm btn-danger" style="margin-left: 5px;">Delete</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </table>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
