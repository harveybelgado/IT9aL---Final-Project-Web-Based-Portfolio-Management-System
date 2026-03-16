<?php
include 'auth.php';
include 'db.php';

$page_title = 'Profile - My Portfolio';
$success_message = '';
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $current_password = $_POST['current_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    $stmt = $pdo->prepare("SELECT password FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch();

    if (!password_verify($current_password, $user['password'])) {
        $error_message = '❌ Current password is incorrect.';
    } elseif ($new_password !== $confirm_password) {
        $error_message = '❌ New passwords do not match.';
    } elseif (strlen($new_password) < 6) {
        $error_message = '❌ Password must be at least 6 characters.';
    } else {
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
        if ($stmt->execute([$hashed_password, $user_id])) {
            $success_message = '✅ Password changed successfully!';
        } else {
            $error_message = '❌ Error changing password.';
        }
    }
}
?>

<?php include 'header.php'; ?>

<div class="container">
    <div class="section">
        <h1>👤 My Profile</h1>

        <?php if ($success_message): ?>
            <div class="success"><?php echo $success_message; ?></div>
        <?php endif; ?>

        <?php if ($error_message): ?>
            <div class="error"><?php echo $error_message; ?></div>
        <?php endif; ?>

        <div class="profile-info">
            <div class="info-card">
                <h2>Account Information</h2>
                <div class="info-group">
                    <label>Username:</label>
                    <p><?php echo htmlspecialchars($username); ?></p>
                </div>
                <div class="info-group">
                    <label>Portfolio Name:</label>
                    <p>Harvey Adriane Belgado</p>
                </div>
                <div class="info-group">
                    <label>Email:</label>
                    <p>Belgadoharvey@gmail.com</p>
                </div>
                <div class="info-group">
                    <label>Institution:</label>
                    <p>University of Mindanao</p>
                </div>
            </div>

            <div class="info-card">
                <h2>Change Password</h2>
                <form method="POST" action="profile.php" class="form">
                    <div class="form-group">
                        <label for="current_password">Current Password *</label>
                        <input 
                            type="password" 
                            id="current_password" 
                            name="current_password" 
                            placeholder="Enter your current password"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="new_password">New Password *</label>
                        <input 
                            type="password" 
                            id="new_password" 
                            name="new_password" 
                            placeholder="Enter your new password"
                            required
                        >
                        <small>Minimum 6 characters</small>
                    </div>

                    <div class="form-group">
                        <label for="confirm_password">Confirm New Password *</label>
                        <input 
                            type="password" 
                            id="confirm_password" 
                            name="confirm_password" 
                            placeholder="Confirm your new password"
                            required
                        >
                    </div>

                    <button type="submit" class="btn btn-primary">Change Password</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>