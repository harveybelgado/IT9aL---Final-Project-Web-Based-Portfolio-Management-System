<?php
include 'auth.php';
include 'db.php';

$page_title = 'Experiences - My Portfolio';
$action = $_GET['action'] ?? 'list';
$success_message = '';
$error_message = '';

if ($action == 'delete' && isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $pdo->prepare("DELETE FROM experiences WHERE id = ?");
    if ($stmt->execute([$id])) {
        $success_message = '✅ Experience deleted successfully!';
        $action = 'list';
    } else {
        $error_message = '❌ Error deleting experience.';
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $job_title = $_POST['job_title'] ?? '';
    $company = $_POST['company'] ?? '';
    $description = $_POST['description'] ?? '';
    $start_date = $_POST['start_date'] ?? '';
    $end_date = $_POST['end_date'] ?? '';
    $experience_id = $_POST['experience_id'] ?? '';

    if (empty($job_title) || empty($company) || empty($description) || empty($start_date)) {
        $error_message = 'Job title, company, description, and start date are required.';
    } else {
        if ($experience_id) {
            $stmt = $pdo->prepare("UPDATE experiences SET job_title = ?, company = ?, description = ?, start_date = ?, end_date = ? WHERE id = ?");
            if ($stmt->execute([$job_title, $company, $description, $start_date, $end_date, $experience_id])) {
                $success_message = 'Experience updated successfully!';
                $action = 'list';
            } else {
                $error_message = 'Error updating experience.';
            }
        } else {
            $stmt = $pdo->prepare("INSERT INTO experiences (job_title, company, description, start_date, end_date) VALUES (?, ?, ?, ?, ?)");
            if ($stmt->execute([$job_title, $company, $description, $start_date, $end_date])) {
                $success_message = 'Experience added successfully!';
                $action = 'list';
            } else {
                $error_message = 'Error adding experience.';
            }
        }
    }
}

$edit_experience = null;
if ($action == 'edit' && isset($_GET['id'])) {
    $stmt = $pdo->prepare("SELECT * FROM experiences WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    $edit_experience = $stmt->fetch();
    if (!$edit_experience) {
        $action = 'list';
    }
}

$all_experiences = $pdo->query("SELECT * FROM experiences ORDER BY start_date DESC")->fetchAll();
?>

<?php include 'header.php'; ?>

<div class="container">
    <div class="section">
        <h1>💼 Manage Experiences</h1>

        <?php if ($success_message): ?>
            <div class="success"><?php echo $success_message; ?></div>
        <?php endif; ?>

        <?php if ($error_message): ?>
            <div class="error"><?php echo $error_message; ?></div>
        <?php endif; ?>

        <?php if ($action == 'add' || $action == 'edit'): ?>
            <div class="form-section">
                <h2><?php echo $action == 'edit' ? 'Edit Experience' : 'Add New Experience'; ?></h2>
                
                <form method="POST" action="experiences.php" class="form">
                    <?php if ($edit_experience): ?>
                        <input type="hidden" name="experience_id" value="<?php echo $edit_experience['id']; ?>">
                    <?php endif; ?>

                    <div class="form-group">
                        <label for="job_title">Job Title *</label>
                        <input 
                            type="text" 
                            id="job_title" 
                            name="job_title" 
                            value="<?php echo $edit_experience ? htmlspecialchars($edit_experience['job_title']) : ''; ?>"
                            placeholder="e.g., UI/UX Designer, Web Developer"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="company">Company *</label>
                        <input 
                            type="text" 
                            id="company" 
                            name="company"
                            value="<?php echo $edit_experience ? htmlspecialchars($edit_experience['company']) : ''; ?>"
                            placeholder="Company name"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="description">Description *</label>
                        <textarea 
                            id="description" 
                            name="description" 
                            rows="4"
                            placeholder="Describe your responsibilities and achievements"
                            required
                        ><?php echo $edit_experience ? htmlspecialchars($edit_experience['description']) : ''; ?></textarea>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="start_date">Start Date *</label>
                            <input 
                                type="date" 
                                id="start_date" 
                                name="start_date"
                                value="<?php echo $edit_experience ? $edit_experience['start_date'] : ''; ?>"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label for="end_date">End Date (leave empty if current)</label>
                            <input 
                                type="date" 
                                id="end_date" 
                                name="end_date"
                                value="<?php echo $edit_experience ? ($edit_experience['end_date'] ?? '') : ''; ?>"
                            >
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            <?php echo $action == 'edit' ? 'Update Experience' : 'Add Experience'; ?>
                        </button>
                        <a href="experiences.php" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        <?php endif; ?>

        <?php if ($action == 'list'): ?>
            <div class="actions-bar">
                <a href="experiences.php?action=add" class="btn btn-primary">➕ Add New Experience</a>
            </div>

            <?php if (!empty($all_experiences)): ?>
                <div class="experiences-list">
                    <?php foreach ($all_experiences as $exp): ?>
                        <div class="experience-card">
                            <div class="exp-header">
                                <div>
                                    <h3><?php echo htmlspecialchars($exp['job_title']); ?></h3>
                                    <p class="company"><?php echo htmlspecialchars($exp['company']); ?></p>
                                </div>
                                <div class="exp-actions">
                                    <a href="experiences.php?action=edit&id=<?php echo $exp['id']; ?>" class="btn btn-edit">✏️ Edit</a>
                                    <a href="experiences.php?action=delete&id=<?php echo $exp['id']; ?>" class="btn btn-delete" onclick="return confirm('Are you sure?')">🗑️ Delete</a>
                                </div>
                            </div>
                            <div class="exp-details">
                                <p class="date">
                                    📅 <?php echo date('M Y', strtotime($exp['start_date'])); ?> - 
                                    <?php echo $exp['end_date'] ? date('M Y', strtotime($exp['end_date'])) : 'Present'; ?>
                                </p>
                                <p class="description"><?php echo htmlspecialchars($exp['description']); ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p>No experiences yet. <a href="experiences.php?action=add">Add your first experience!</a></p>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>

<?php include 'footer.php'; ?>