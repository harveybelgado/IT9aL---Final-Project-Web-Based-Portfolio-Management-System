<?php
include 'auth.php';
include 'db.php';

$page_title = 'Projects - My Portfolio';
$action = $_GET['action'] ?? 'list';
$success_message = '';
$error_message = '';

if ($action == 'delete' && isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $pdo->prepare("DELETE FROM projects WHERE id = ?");
    if ($stmt->execute([$id])) {
        $success_message = '✅ Project deleted successfully!';
        $action = 'list';
    } else {
        $error_message = '❌ Error deleting project.';
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'] ?? '';
    $description = $_POST['description'] ?? '';
    $image_url = $_POST['image_url'] ?? '';
    $link = $_POST['link'] ?? '';
    $project_id = $_POST['project_id'] ?? '';

    if (empty($title) || empty($description)) {
        $error_message = '❌ Title and description are required.';
    } else {
        if ($project_id) {
            $stmt = $pdo->prepare("UPDATE projects SET title = ?, description = ?, image_url = ?, link = ? WHERE id = ?");
            if ($stmt->execute([$title, $description, $image_url, $link, $project_id])) {
                $success_message = '✅ Project updated successfully!';
                $action = 'list';
            } else {
                $error_message = '❌ Error updating project.';
            }
        } else {
            $stmt = $pdo->prepare("INSERT INTO projects (title, description, image_url, link) VALUES (?, ?, ?, ?)");
            if ($stmt->execute([$title, $description, $image_url, $link])) {
                $success_message = '✅ Project added successfully!';
                $action = 'list';
            } else {
                $error_message = '❌ Error adding project.';
            }
        }
    }
}

$edit_project = null;
if ($action == 'edit' && isset($_GET['id'])) {
    $stmt = $pdo->prepare("SELECT * FROM projects WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    $edit_project = $stmt->fetch();
    if (!$edit_project) {
        $action = 'list';
    }
}

$all_projects = $pdo->query("SELECT * FROM projects ORDER BY created_at DESC")->fetchAll();
?>

<?php include 'header.php'; ?>

<div class="container">
    <div class="section">
        <h1>📁 Manage Projects</h1>

        <?php if ($success_message): ?>
            <div class="success"><?php echo $success_message; ?></div>
        <?php endif; ?>

        <?php if ($error_message): ?>
            <div class="error"><?php echo $error_message; ?></div>
        <?php endif; ?>

        <?php if ($action == 'add' || $action == 'edit'): ?>
            <div class="form-section">
                <h2><?php echo $action == 'edit' ? 'Edit Project' : 'Add New Project'; ?></h2>
                
                <form method="POST" action="projects.php" class="form">
                    <?php if ($edit_project): ?>
                        <input type="hidden" name="project_id" value="<?php echo $edit_project['id']; ?>">
                    <?php endif; ?>

                    <div class="form-group">
                        <label for="title">Project Title *</label>
                        <input 
                            type="text" 
                            id="title" 
                            name="title" 
                            value="<?php echo $edit_project ? htmlspecialchars($edit_project['title']) : ''; ?>"
                            placeholder="Enter project title"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="description">Description *</label>
                        <textarea 
                            id="description" 
                            name="description" 
                            rows="5"
                            placeholder="Enter project description"
                            required
                        ><?php echo $edit_project ? htmlspecialchars($edit_project['description']) : ''; ?></textarea>
                    </div>

                    <div class="form-group">
                        <label for="image_url">Image URL</label>
                        <input 
                            type="text" 
                            id="image_url" 
                            name="image_url"
                            value="<?php echo $edit_project ? htmlspecialchars($edit_project['image_url']) : ''; ?>"
                            placeholder="https://example.com/image.jpg"
                        >
                    </div>

                    <div class="form-group">
                        <label for="link">Project Link</label>
                        <input 
                            type="text" 
                            id="link" 
                            name="link"
                            value="<?php echo $edit_project ? htmlspecialchars($edit_project['link']) : ''; ?>"
                            placeholder="https://example.com"
                        >
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            <?php echo $action == 'edit' ? 'Update Project' : 'Add Project'; ?>
                        </button>
                        <a href="projects.php" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        <?php endif; ?>

        <?php if ($action == 'list'): ?>
            <div class="actions-bar">
                <a href="projects.php?action=add" class="btn btn-primary">➕ Add New Project</a>
            </div>

            <?php if (!empty($all_projects)): ?>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Description</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($all_projects as $project): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($project['title']); ?></td>
                                <td><?php echo htmlspecialchars(substr($project['description'], 0, 50)) . '...'; ?></td>
                                <td><?php echo date('M d, Y', strtotime($project['created_at'])); ?></td>
                                <td>
                                    <a href="projects.php?action=edit&id=<?php echo $project['id']; ?>" class="btn btn-edit">✏️ Edit</a>
                                    <a href="projects.php?action=delete&id=<?php echo $project['id']; ?>" class="btn btn-delete" onclick="return confirm('Are you sure?')">🗑️ Delete</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>No projects yet. <a href="projects.php?action=add">Add your first project!</a></p>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>

<?php include 'footer.php'; ?>