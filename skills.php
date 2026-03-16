<?php
include 'auth.php';
include 'db.php';

$page_title = 'Skills - My Portfolio';
$action = $_GET['action'] ?? 'list';
$success_message = '';
$error_message = '';

if ($action == 'delete' && isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $pdo->prepare("DELETE FROM skills WHERE id = ?");
    if ($stmt->execute([$id])) {
        $success_message = 'Skill deleted successfully!';
        $action = 'list';
    } else {
        $error_message = 'Error deleting skill.';
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $skill_name = $_POST['skill_name'] ?? '';
    $proficiency_level = $_POST['proficiency_level'] ?? 0;
    $skill_id = $_POST['skill_id'] ?? '';

    if (empty($skill_name)) {
        $error_message = 'Skill name is required.';
    } elseif ($proficiency_level < 0 || $proficiency_level > 100) {
        $error_message = 'Proficiency level must be between 0 and 100.';
    } else {
        if ($skill_id) {
            $stmt = $pdo->prepare("UPDATE skills SET skill_name = ?, proficiency_level = ? WHERE id = ?");
            if ($stmt->execute([$skill_name, $proficiency_level, $skill_id])) {
                $success_message = 'Skill updated successfully!';
                $action = 'list';
            } else {
                $error_message = 'Error updating skill.';
            }
        } else {
            $stmt = $pdo->prepare("INSERT INTO skills (skill_name, proficiency_level) VALUES (?, ?)");
            if ($stmt->execute([$skill_name, $proficiency_level])) {
                $success_message = 'Skill added successfully!';
                $action = 'list';
            } else {
                $error_message = 'Error adding skill.';
            }
        }
    }
}

$edit_skill = null;
if ($action == 'edit' && isset($_GET['id'])) {
    $stmt = $pdo->prepare("SELECT * FROM skills WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    $edit_skill = $stmt->fetch();
    if (!$edit_skill) {
        $action = 'list';
    }
}

$all_skills = $pdo->query("SELECT * FROM skills ORDER BY proficiency_level DESC")->fetchAll();
?>

<?php include 'header.php'; ?>

<div class="container">
    <div class="section">
        <h1>⭐ Manage Skills</h1>

        <?php if ($success_message): ?>
            <div class="success"><?php echo $success_message; ?></div>
        <?php endif; ?>

        <?php if ($error_message): ?>
            <div class="error"><?php echo $error_message; ?></div>
        <?php endif; ?>

        <?php if ($action == 'add' || $action == 'edit'): ?>
            <div class="form-section">
                <h2><?php echo $action == 'edit' ? 'Edit Skill' : 'Add New Skill'; ?></h2>
                
                <form method="POST" action="skills.php" class="form">
                    <?php if ($edit_skill): ?>
                        <input type="hidden" name="skill_id" value="<?php echo $edit_skill['id']; ?>">
                    <?php endif; ?>

                    <div class="form-group">
                        <label for="skill_name">Skill Name *</label>
                        <input 
                            type="text" 
                            id="skill_name" 
                            name="skill_name" 
                            value="<?php echo $edit_skill ? htmlspecialchars($edit_skill['skill_name']) : ''; ?>"
                            placeholder="e.g., PHP, JavaScript, UI Design"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="proficiency_level">Proficiency Level (0-100) *</label>
                        <input 
                            type="number" 
                            id="proficiency_level" 
                            name="proficiency_level" 
                            min="0"
                            max="100"
                            value="<?php echo $edit_skill ? htmlspecialchars($edit_skill['proficiency_level']) : '50'; ?>"
                            required
                        >
                        <small>0 = Beginner, 100 = Expert</small>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            <?php echo $action == 'edit' ? 'Update Skill' : 'Add Skill'; ?>
                        </button>
                        <a href="skills.php" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        <?php endif; ?>

        <?php if ($action == 'list'): ?>
            <div class="actions-bar">
                <a href="skills.php?action=add" class="btn btn-primary">➕ Add New Skill</a>
            </div>

            <?php if (!empty($all_skills)): ?>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Skill Name</th>
                            <th>Proficiency Level</th>
                            <th>Progress Bar</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($all_skills as $skill): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($skill['skill_name']); ?></td>
                                <td><?php echo $skill['proficiency_level']; ?>%</td>
                                <td>
                                    <div class="progress-bar">
                                        <div class="progress-fill" style="width: <?php echo $skill['proficiency_level']; ?>%"></div>
                                    </div>
                                </td>
                                <td>
                                    <a href="skills.php?action=edit&id=<?php echo $skill['id']; ?>" class="btn btn-edit">✏️ Edit</a>
                                    <a href="skills.php?action=delete&id=<?php echo $skill['id']; ?>" class="btn btn-delete" onclick="return confirm('Are you sure?')">🗑️ Delete</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>No skills yet. <a href="skills.php?action=add">Add your first skill!</a></p>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>

<?php include 'footer.php'; ?>