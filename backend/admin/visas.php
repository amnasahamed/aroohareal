<?php
session_start();
require_once '../config/config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';
requireLogin();

$dbConfig = require BASE_PATH . '/config/database.php';
$prefix = $dbConfig['prefix'];
$message = '';
$error = '';
$editVisa = null;

// Handle visa edit
if (isset($_GET['edit'])) {
    $editVisa = db()->fetchOne("SELECT * FROM {$prefix}visas WHERE id = ?", [$_GET['edit']]);
}

// Handle visa creation or update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $hasFile = isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK;

    $slug = generateSlug($_POST['country_name']);
    $data = [
        'country_name' => sanitize($_POST['country_name']),
        'visa_type' => sanitize($_POST['visa_type'] ?? ''),
        'slug' => $slug,
        'processing_time' => sanitize($_POST['processing_time'] ?? ''),
        'validity' => sanitize($_POST['validity'] ?? ''),
        'price' => floatval($_POST['price'] ?? 0),
        'description' => $_POST['description'] ?? '',
        'requirements' => $_POST['requirements'] ?? '',
        'category' => $_POST['category'] ?? 'consulate',
        'display_order' => intval($_POST['display_order'] ?? 0),
        'status' => 'active'
    ];

    if ($hasFile) {
        $upload = uploadFile($_FILES['image'], 'image');
        if ($upload['success']) {
            $data['image_url'] = $upload['url'];
            $data['filename'] = $upload['filename'];
        } else {
            $error = $upload['error'];
        }
    }

    if (empty($error)) {
        if (isset($_POST['visa_id']) && !empty($_POST['visa_id'])) {
            // Delete old image if new one uploaded
            if ($hasFile && $editVisa && $editVisa['filename']) {
                deleteFile($editVisa['filename'], 'image');
            }
            db()->update('visas', $data, 'id = ?', [$_POST['visa_id']]);
            $message = "Visa updated successfully!";
        } else {
            db()->insert('visas', $data);
            $message = "Visa created successfully!";
        }
        header("Location: visas.php?msg=saved");
        exit;
    }
}

// Handle delete
if (isset($_GET['delete'])) {
    $visa = db()->fetchOne("SELECT * FROM {$prefix}visas WHERE id = ?", [$_GET['delete']]);
    if ($visa && $visa['filename']) {
        deleteFile($visa['filename'], 'image');
    }
    db()->delete('visas', 'id = ?', [$_GET['delete']]);
    header('Location: visas.php?msg=deleted');
    exit;
}

if (isset($_GET['msg']) && $_GET['msg'] == 'saved') $message = 'Visa saved successfully!';
if (isset($_GET['msg']) && $_GET['msg'] == 'deleted') $message = 'Visa deleted successfully!';

$visas = db()->fetchAll("SELECT * FROM {$prefix}visas ORDER BY category, display_order ASC, country_name ASC");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Visa Services - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; background: #f5f5f5; }
        .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px; }
        .header-content { max-width: 1200px; margin: 0 auto; display: flex; justify-content: space-between; align-items: center; }
        .back-btn { background: rgba(255,255,255,0.2); color: white; padding: 8px 15px; border-radius: 5px; text-decoration: none; }
        .container { max-width: 1200px; margin: 30px auto; padding: 0 20px; }
        .card { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); margin-bottom: 30px; }
        .form-row { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 20px; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: 500; color: #333; }
        .form-group input, .form-group textarea, .form-group select { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; font-size: 14px; }
        .form-group textarea { min-height: 100px; resize: vertical; }
        .btn { padding: 12px 30px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none; border-radius: 5px; font-size: 16px; cursor: pointer; text-decoration: none; display: inline-block; }
        .btn-sm { padding: 5px 10px; font-size: 12px; }
        .btn-secondary { background: #6c757d; }
        .btn-warning { background: #ffc107; color: #000; }
        .btn-danger { background: #dc3545; }
        .alert-success { background: #d4edda; color: #155724; padding: 15px; border-radius: 5px; margin-bottom: 20px; }
        .alert-error { background: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #eee; }
        th { background: #f8f9fa; font-weight: 600; }
        tr:hover { background: #f8f9fa; }
        .action-buttons { display: flex; gap: 5px; }
        .visa-image { width: 60px; height: 40px; object-fit: cover; border-radius: 3px; }
        .category-badge { padding: 3px 8px; border-radius: 3px; font-size: 11px; font-weight: 600; }
        .badge-consulate { background: #667eea; color: white; }
        .badge-online { background: #28a745; color: white; }
    </style>
</head>
<body>
    <div class="header">
        <div class="header-content">
            <h1><i class="fas fa-passport"></i> Visa Services Management</h1>
            <a href="dashboard.php" class="back-btn"><i class="fas fa-arrow-left"></i> Back</a>
        </div>
    </div>
    <div class="container">
        <?php if ($message): ?>
            <div class="alert-success"><?php echo $message; ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert-error"><?php echo $error; ?></div>
        <?php endif; ?>

        <div class="card">
            <h2><?php echo $editVisa ? 'Edit Visa Service' : 'Add New Visa Service'; ?></h2>
            <form method="POST" enctype="multipart/form-data">
                <?php if ($editVisa): ?>
                    <input type="hidden" name="visa_id" value="<?php echo $editVisa['id']; ?>">
                <?php endif; ?>

                <div class="form-row">
                    <div class="form-group">
                        <label>Country Name *</label>
                        <input type="text" name="country_name" required value="<?php echo htmlspecialchars($editVisa['country_name'] ?? ''); ?>" placeholder="e.g., United States of America">
                    </div>
                    <div class="form-group">
                        <label>Visa Type</label>
                        <input type="text" name="visa_type" value="<?php echo htmlspecialchars($editVisa['visa_type'] ?? ''); ?>" placeholder="e.g., Tourist, Business">
                    </div>
                </div>

                <div class="form-group">
                    <label>Country Flag/Image <?php echo $editVisa ? '' : '*'; ?></label>
                    <input type="file" name="image" accept="image/*" <?php echo $editVisa ? '' : 'required'; ?>>
                    <?php if ($editVisa && $editVisa['image_url']): ?>
                        <div style="margin-top: 10px;">
                            <img src="<?php echo getImageUrl($editVisa['image_url']); ?>" class="visa-image">
                            <small style="color: #666; margin-left: 10px;">Leave empty to keep current image</small>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Category *</label>
                        <select name="category" required>
                            <option value="consulate" <?php echo ($editVisa && $editVisa['category'] == 'consulate') ? 'selected' : ''; ?>>Consulate Visa</option>
                            <option value="online" <?php echo ($editVisa && $editVisa['category'] == 'online') ? 'selected' : ''; ?>>Online Visa</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Display Order</label>
                        <input type="number" name="display_order" min="0" value="<?php echo $editVisa['display_order'] ?? 0; ?>">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Processing Time</label>
                        <input type="text" name="processing_time" value="<?php echo htmlspecialchars($editVisa['processing_time'] ?? ''); ?>" placeholder="e.g., 5-7 business days">
                    </div>
                    <div class="form-group">
                        <label>Validity</label>
                        <input type="text" name="validity" value="<?php echo htmlspecialchars($editVisa['validity'] ?? ''); ?>" placeholder="e.g., 6 months, 1 year">
                    </div>
                    <div class="form-group">
                        <label>Price (AED)</label>
                        <input type="number" name="price" step="0.01" value="<?php echo $editVisa['price'] ?? ''; ?>" placeholder="0.00">
                    </div>
                </div>

                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" placeholder="Visa description..."><?php echo htmlspecialchars($editVisa['description'] ?? ''); ?></textarea>
                </div>

                <div class="form-group">
                    <label>Requirements (one per line)</label>
                    <textarea name="requirements" placeholder="Passport&#10;Photos&#10;Application form&#10;..."><?php echo htmlspecialchars($editVisa['requirements'] ?? ''); ?></textarea>
                </div>

                <button type="submit" class="btn">
                    <?php echo $editVisa ? 'Update Visa' : 'Create Visa'; ?>
                </button>
                <?php if ($editVisa): ?>
                    <a href="visas.php" class="btn btn-secondary">Cancel</a>
                <?php endif; ?>
            </form>
        </div>

        <div class="card">
            <h2>All Visa Services (<?php echo count($visas); ?>)</h2>
            <?php if (empty($visas)): ?>
                <p style="margin-top: 20px;">No visa services yet.</p>
            <?php else: ?>
                <table>
                    <tr>
                        <th>Image</th>
                        <th>Country</th>
                        <th>Type</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Actions</th>
                    </tr>
                    <?php foreach ($visas as $visa): ?>
                    <tr>
                        <td>
                            <?php if ($visa['image_url']): ?>
                                <img src="<?php echo getImageUrl($visa['image_url']); ?>" class="visa-image">
                            <?php endif; ?>
                        </td>
                        <td><?php echo htmlspecialchars($visa['country_name']); ?></td>
                        <td><?php echo htmlspecialchars($visa['visa_type']); ?></td>
                        <td>
                            <span class="category-badge badge-<?php echo $visa['category']; ?>">
                                <?php echo ucfirst($visa['category']); ?>
                            </span>
                        </td>
                        <td><?php echo $visa['price'] > 0 ? 'AED ' . number_format($visa['price'], 2) : '-'; ?></td>
                        <td>
                            <div class="action-buttons">
                                <a href="?edit=<?php echo $visa['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                                <a href="?delete=<?php echo $visa['id']; ?>" onclick="return confirm('Delete this visa service?')" class="btn btn-sm btn-danger">Delete</a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </table>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
