<?php
include 'auth.php';
include 'db.php';

$page_title = 'Messages - My Portfolio';

if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $pdo->prepare("DELETE FROM messages WHERE id = ?");
    if ($stmt->execute([$id])) {
        header("Location: messages.php");
        exit();
    }
}

$all_messages = $pdo->query("SELECT * FROM messages ORDER BY created_at DESC")->fetchAll();
?>

<?php include 'header.php'; ?>

<div class="container">
    <div class="section">
        <h1>💬 Contact Messages</h1>

        <?php if (!empty($all_messages)): ?>
            <div class="messages-list">
                <?php foreach ($all_messages as $message): ?>
                    <div class="message-card">
                        <div class="message-header">
                            <div>
                                <h3><?php echo htmlspecialchars($message['name']); ?></h3>
                                <p class="email">📧 <?php echo htmlspecialchars($message['email']); ?></p>
                            </div>
                            <small class="date"><?php echo date('M d, Y H:i', strtotime($message['created_at'])); ?></small>
                        </div>

                        <?php if ($message['subject']): ?>
                            <p class="subject"><strong>Subject:</strong> <?php echo htmlspecialchars($message['subject']); ?></p>
                        <?php endif; ?>

                        <div class="message-body">
                            <p><?php echo nl2br(htmlspecialchars($message['message'])); ?></p>
                        </div>

                        <div class="message-actions">
                            <a href="mailto:<?php echo htmlspecialchars($message['email']); ?>" class="btn btn-primary">✉️ Reply</a>
                            <a href="messages.php?action=delete&id=<?php echo $message['id']; ?>" class="btn btn-delete" onclick="return confirm('Delete this message?')">🗑️ Delete</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p>No messages received yet.</p>
        <?php endif; ?>
    </div>
</div>

<?php include 'footer.php'; ?>