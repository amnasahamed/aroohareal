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
$editArticle = null;

// Handle CREATE
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_article'])) {
    $slug = generateSlug($_POST['title']);
    $data = [
        'title' => sanitize($_POST['title']),
        'slug' => $slug,
        'author' => sanitize($_POST['author'] ?? 'Admin'),
        'content' => $_POST['content'],
        'description' => sanitize($_POST['description'] ?? ''),
        'status' => 'active'
    ];

    // Handle featured image upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $upload = uploadFile($_FILES['image'], 'image', 'article_featured');
        if ($upload['success']) {
            $data['image'] = $upload['url'];
        }
    }

    // Handle banner image upload
    if (isset($_FILES['banner_image']) && $_FILES['banner_image']['error'] === UPLOAD_ERR_OK) {
        $upload = uploadFile($_FILES['banner_image'], 'image', 'article_banner');
        if ($upload['success']) {
            $data['banner_image'] = $upload['url'];
        }
    }

    $id = db()->insert('articles', $data);
    if ($id) {
        $message = "Article created successfully!";
        header('Location: articles.php');
        exit;
    }
}

// Handle UPDATE
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_article'])) {
    $id = (int)$_POST['article_id'];
    $slug = generateSlug($_POST['title']);
    $data = [
        'title' => sanitize($_POST['title']),
        'slug' => $slug,
        'author' => sanitize($_POST['author'] ?? 'Admin'),
        'content' => $_POST['content'],
        'description' => sanitize($_POST['description'] ?? ''),
        'status' => sanitize($_POST['status'] ?? 'active')
    ];

    // Handle featured image upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $upload = uploadFile($_FILES['image'], 'image', 'article_featured');
        if ($upload['success']) {
            $data['image'] = $upload['url'];
        }
    }

    // Handle banner image upload
    if (isset($_FILES['banner_image']) && $_FILES['banner_image']['error'] === UPLOAD_ERR_OK) {
        $upload = uploadFile($_FILES['banner_image'], 'image', 'article_banner');
        if ($upload['success']) {
            $data['banner_image'] = $upload['url'];
        }
    }

    $updated = db()->update('articles', $data, 'id = ?', [$id]);
    if ($updated !== false) {
        $message = "Article updated successfully!";
        header('Location: articles.php');
        exit;
    }
}

// Handle DELETE
if (isset($_GET['delete'])) {
    db()->delete('articles', 'id = ?', [$_GET['delete']]);
    header('Location: articles.php');
    exit;
}

// Load article for editing
if (isset($_GET['edit'])) {
    $editArticle = db()->fetchOne("SELECT * FROM {$prefix}articles WHERE id = ?", [$_GET['edit']]);
}

$articles = db()->fetchAll("SELECT * FROM {$prefix}articles ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Blog Articles - <?php echo SITE_NAME; ?></title>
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
        .form-group input, .form-group textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; }
        .form-group textarea { min-height: 150px; }
        .btn { padding: 12px 30px; background: #667eea; color: white; border: none; border-radius: 5px; cursor: pointer; }
        .btn-sm { padding: 5px 10px; font-size: 12px; }
        .btn-danger { background: #dc3545; }
        .alert-success { background: #d4edda; color: #155724; padding: 15px; border-radius: 5px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #eee; }
        th { background: #f8f9fa; }
        tr:hover { background: #f8f9fa; }
    </style>
</head>
<body>
    <div class="header">
        <div class="header-content">
            <h1><i class="fas fa-blog"></i> Blog Articles</h1>
            <a href="dashboard.php" class="back-btn"><i class="fas fa-arrow-left"></i> Back</a>
        </div>
    </div>
    <div class="container">
        <?php if ($message): ?><div class="alert-success"><?php echo $message; ?></div><?php endif; ?>
        <div class="card">
            <h2><?php echo $editArticle ? 'Edit Article' : 'Add New Article'; ?></h2>
            <form method="POST" enctype="multipart/form-data">
                <?php if ($editArticle): ?>
                    <input type="hidden" name="article_id" value="<?php echo $editArticle['id']; ?>">
                <?php endif; ?>

                <div class="form-group">
                    <label>Title *</label>
                    <input type="text" name="title" value="<?php echo htmlspecialchars($editArticle['title'] ?? ''); ?>" required>
                </div>

                <div class="form-group">
                    <label>Author</label>
                    <input type="text" name="author" value="<?php echo htmlspecialchars($editArticle['author'] ?? 'Admin'); ?>">
                </div>

                <div class="form-group">
                    <label>Description (Short summary for listing pages)</label>
                    <input type="text" name="description" value="<?php echo htmlspecialchars($editArticle['description'] ?? ''); ?>">
                </div>

                <div class="form-group">
                    <label>Featured Image (Recommended: 800x600px)</label>
                    <input type="file" name="image" accept="image/*">
                    <?php if ($editArticle && $editArticle['image']): ?>
                        <div style="margin-top: 10px;">
                            <img src="<?php echo getImageUrl($editArticle['image']); ?>" alt="Featured Image" style="max-width: 300px; border-radius: 5px; border: 1px solid #ddd;">
                            <small style="display: block; margin-top: 5px; color: #666;">
                                Current: <?php echo htmlspecialchars($editArticle['image']); ?>
                            </small>
                        </div>
                    <?php endif; ?>
                    <small style="display: block; margin-top: 5px; color: #999;">
                        Leave empty to keep current image. Recommended dimensions: 800x600px
                    </small>
                </div>

                <div class="form-group">
                    <label>Banner Image (Recommended: 1920x600px)</label>
                    <input type="file" name="banner_image" accept="image/*">
                    <?php if ($editArticle && $editArticle['banner_image']): ?>
                        <div style="margin-top: 10px;">
                            <img src="<?php echo getImageUrl($editArticle['banner_image']); ?>" alt="Banner Image" style="max-width: 400px; border-radius: 5px; border: 1px solid #ddd;">
                            <small style="display: block; margin-top: 5px; color: #666;">
                                Current: <?php echo htmlspecialchars($editArticle['banner_image']); ?>
                            </small>
                        </div>
                    <?php endif; ?>
                    <small style="display: block; margin-top: 5px; color: #999;">
                        Leave empty to keep current image. Recommended dimensions: 1920x600px
                    </small>
                </div>

                <div class="form-group">
                    <label>Content * (HTML supported)</label>
                    <textarea name="content" required><?php echo htmlspecialchars($editArticle['content'] ?? ''); ?></textarea>
                    <small style="display: block; margin-top: 5px; color: #999;">
                        You can use HTML tags: &lt;p&gt;, &lt;h2&gt;, &lt;strong&gt;, &lt;em&gt;, &lt;ul&gt;, &lt;ol&gt;, &lt;li&gt;
                    </small>
                </div>

                <?php if ($editArticle): ?>
                <div class="form-group">
                    <label>Status</label>
                    <select name="status" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
                        <option value="active" <?php echo ($editArticle['status'] ?? '') === 'active' ? 'selected' : ''; ?>>Active</option>
                        <option value="draft" <?php echo ($editArticle['status'] ?? '') === 'draft' ? 'selected' : ''; ?>>Draft</option>
                    </select>
                </div>
                <?php endif; ?>

                <button type="submit" name="<?php echo $editArticle ? 'edit_article' : 'add_article'; ?>" class="btn">
                    <?php echo $editArticle ? 'Update Article' : 'Create Article'; ?>
                </button>

                <?php if ($editArticle): ?>
                    <a href="articles.php" class="btn" style="background: #6c757d; margin-left: 10px; display: inline-block; text-decoration: none;">Cancel</a>
                <?php endif; ?>
            </form>
        </div>
        <div class="card">
            <h2>All Articles (<?php echo count($articles); ?>)</h2>
            <?php if (empty($articles)): ?>
                <p>No articles yet.</p>
            <?php else: ?>
                <table>
                    <tr><th>Title</th><th>Author</th><th>Created</th><th>Status</th><th>Actions</th></tr>
                    <?php foreach ($articles as $art): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($art['title']); ?></td>
                        <td><?php echo htmlspecialchars($art['author']); ?></td>
                        <td><?php echo date('M j, Y', strtotime($art['created_at'])); ?></td>
                        <td>
                            <span style="padding: 3px 8px; border-radius: 3px; font-size: 11px; background: <?php echo $art['status'] === 'active' ? '#d4edda' : '#f8d7da'; ?>; color: <?php echo $art['status'] === 'active' ? '#155724' : '#721c24'; ?>;">
                                <?php echo ucfirst($art['status']); ?>
                            </span>
                        </td>
                        <td>
                            <a href="?edit=<?php echo $art['id']; ?>" class="btn btn-sm" style="background: #28a745; color: white; text-decoration: none;">Edit</a>
                            <a href="?delete=<?php echo $art['id']; ?>" onclick="return confirm('Are you sure you want to delete this article?')" class="btn btn-sm btn-danger" style="margin-left: 5px;">Delete</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </table>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
