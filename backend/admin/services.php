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
$editService = null;

// Handle service edit
if (isset($_GET['edit'])) {
    $editService = db()->fetchOne("SELECT * FROM {$prefix}services WHERE id = ?", [$_GET['edit']]);
}

// Handle service creation or update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_service'])) {
    $data = [
        'title' => sanitize($_POST['title']),
        'icon_class' => sanitize($_POST['icon_class'] ?? ''),
        'short_description' => sanitize($_POST['short_description'] ?? ''),
        'description' => $_POST['description'] ?? '',
        'status' => 'active'
    ];

    if (isset($_POST['service_id']) && !empty($_POST['service_id'])) {
        db()->update('services', $data, 'id = ?', [$_POST['service_id']]);
        $message = "Service updated successfully!";
    } else {
        db()->insert('services', $data);
        $message = "Service created successfully!";
    }
    header("Location: services.php?msg=saved");
    exit;
}

// Handle delete
if (isset($_GET['delete'])) {
    db()->delete('services', 'id = ?', [$_GET['delete']]);
    header('Location: services.php?msg=deleted');
    exit;
}

if (isset($_GET['msg']) && $_GET['msg'] == 'saved') $message = 'Service saved successfully!';
if (isset($_GET['msg']) && $_GET['msg'] == 'deleted') $message = 'Service deleted successfully!';

$services = db()->fetchAll("SELECT * FROM {$prefix}services ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Services - <?php echo SITE_NAME; ?></title>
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
        .form-group label { display: block; margin-bottom: 5px; font-weight: 500; color: #333; }
        .form-group input, .form-group textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; font-size: 14px; }
        .form-group textarea { min-height: 100px; resize: vertical; }
        .btn { padding: 12px 30px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none; border-radius: 5px; font-size: 16px; cursor: pointer; text-decoration: none; display: inline-block; }
        .btn-sm { padding: 5px 10px; font-size: 12px; }
        .btn-secondary { background: #6c757d; }
        .btn-warning { background: #ffc107; color: #000; }
        .btn-danger { background: #dc3545; }
        .alert-success { background: #d4edda; color: #155724; padding: 15px; border-radius: 5px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #eee; }
        th { background: #f8f9fa; font-weight: 600; }
        tr:hover { background: #f8f9fa; }
        .action-buttons { display: flex; gap: 5px; }
        .icon-preview { font-size: 24px; color: #667eea; }
    </style>
</head>
<body>
    <div class="header">
        <div class="header-content">
            <h1><i class="fas fa-concierge-bell"></i> Services Management</h1>
            <a href="dashboard.php" class="back-btn"><i class="fas fa-arrow-left"></i> Back</a>
        </div>
    </div>
    <div class="container">
        <?php if ($message): ?>
            <div class="alert-success"><?php echo $message; ?></div>
        <?php endif; ?>

        <div class="card">
            <h2><?php echo $editService ? 'Edit Service' : 'Add New Service'; ?></h2>
            <p style="color: #666; margin-bottom: 20px;">Services displayed on the Services page and homepage</p>
            <form method="POST">
                <?php if ($editService): ?>
                    <input type="hidden" name="service_id" value="<?php echo $editService['id']; ?>">
                <?php endif; ?>

                <div class="form-group">
                    <label>Service Title *</label>
                    <input type="text" name="title" required value="<?php echo htmlspecialchars($editService['title'] ?? ''); ?>" placeholder="e.g., Air Ticketing, Hotel Accommodation">
                </div>

                <div class="form-group">
                    <label>Icon Class</label>
                    <input type="text" name="icon_class" value="<?php echo htmlspecialchars($editService['icon_class'] ?? ''); ?>" placeholder="e.g., flaticon-call, flaticon-global">
                    <small style="color: #666;">FontAwesome or Flaticon class name. Browse at: <a href="https://fontawesome.com/icons" target="_blank">fontawesome.com/icons</a></small>
                </div>

                <div class="form-group">
                    <label>Short Description *</label>
                    <textarea name="short_description" required placeholder="Brief description for service card..."><?php echo htmlspecialchars($editService['short_description'] ?? ''); ?></textarea>
                </div>

                <div class="form-group">
                    <label>Full Description</label>
                    <textarea name="description" placeholder="Detailed description (optional)..."><?php echo htmlspecialchars($editService['description'] ?? ''); ?></textarea>
                </div>

                <button type="submit" name="save_service" class="btn">
                    <?php echo $editService ? 'Update Service' : 'Create Service'; ?>
                </button>
                <?php if ($editService): ?>
                    <a href="services.php" class="btn btn-secondary">Cancel</a>
                <?php endif; ?>
            </form>
        </div>

        <div class="card">
            <h2>All Services (<?php echo count($services); ?>)</h2>
            <?php if (empty($services)): ?>
                <p style="margin-top: 20px;">No services yet.</p>
            <?php else: ?>
                <table>
                    <tr>
                        <th>Icon</th>
                        <th>Title</th>
                        <th>Description</th>
                        <th>Actions</th>
                    </tr>
                    <?php foreach ($services as $service): ?>
                    <tr>
                        <td class="icon-preview">
                            <?php if ($service['icon_class']): ?>
                                <i class="<?php echo htmlspecialchars($service['icon_class']); ?>"></i>
                            <?php endif; ?>
                        </td>
                        <td><?php echo htmlspecialchars($service['title']); ?></td>
                        <td><?php echo htmlspecialchars(substr($service['short_description'], 0, 100)); ?>...</td>
                        <td>
                            <div class="action-buttons">
                                <a href="?edit=<?php echo $service['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                                <a href="?delete=<?php echo $service['id']; ?>" onclick="return confirm('Delete this service?')" class="btn btn-sm btn-danger">Delete</a>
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
