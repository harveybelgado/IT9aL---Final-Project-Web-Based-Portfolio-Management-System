<?php
include 'db.php';

$page_title = 'Contact - Portfolio';
$success_message = '';
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $subject = $_POST['subject'] ?? '';
    $message = $_POST['message'] ?? '';

    if (empty($name) || empty($email) || empty($message)) {
        $error_message = 'Please fill in all required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = 'Please enter a valid email address.';
    } else {
        $stmt = $pdo->prepare("INSERT INTO messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
        if ($stmt->execute([$name, $email, $subject, $message])) {
            $success_message = 'Thank you for your message! I will get back to you soon.';
            $name = $email = $subject = $message = '';
        } else {
            $error_message = 'Error sending message. Please try again.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="public-page">
    <nav class="navbar public">
        <div class="container">
            <div class="logo">
                <h2>Harvey's Portfolio</h2>
            </div>
            <ul class="nav-links">
                <li><a href="public.php">Home</a></li>
                <li><a href="contact-form.php" class="active">Contact</a></li>
                <li><a href="login.php" class="btn btn-small">Admin Login</a></li>
            </ul>
        </div>
    </nav>

    <div class="main-container">
        <div class="container">
            <div class="section">
                <h1>💬 Contact Me</h1>
                <p class="intro">Feel free to reach out! I'd love to hear from you.</p>

                <?php if ($success_message): ?>
                    <div class="success"><?php echo $success_message; ?></div>
                <?php endif; ?>

                <?php if ($error_message): ?>
                    <div class="error"><?php echo $error_message; ?></div>
                <?php endif; ?>

                <div class="contact-section">
                    <div class="contact-info">
                        <h3>Get In Touch</h3>
                        <p>I'm always interested in hearing about new projects and opportunities.</p>
                        <div class="contact-details">
                            <p><strong>📧 Email:</strong> Belgadoharvey@gmail.com</p>
                            <p><strong>🎓 Institution:</strong> University of Mindanao</p>
                            <p><strong>💼 Focus:</strong> Web Development & UI/UX Design</p>
                        </div>
                    </div>

                    <div class="contact-form-box">
                        <h3>Send Me a Message</h3>
                        <form method="POST" action="contact-form.php" class="form">
                            <div class="form-group">
                                <label for="name">Your Name *</label>
                                <input 
                                    type="text" 
                                    id="name" 
                                    name="name" 
                                    value="<?php echo htmlspecialchars($name); ?>"
                                    placeholder="Enter your name"
                                    required
                                >
                            </div>

                            <div class="form-group">
                                <label for="email">Your Email *</label>
                                <input 
                                    type="email" 
                                    id="email" 
                                    name="email" 
                                    value="<?php echo htmlspecialchars($email); ?>"
                                    placeholder="Enter your email"
                                    required
                                >
                            </div>

                            <div class="form-group">
                                <label for="subject">Subject</label>
                                <input 
                                    type="text" 
                                    id="subject" 
                                    name="subject" 
                                    value="<?php echo htmlspecialchars($subject); ?>"
                                    placeholder="What is this about?"
                                >
                            </div>

                            <div class="form-group">
                                <label for="message">Message *</label>
                                <textarea 
                                    id="message" 
                                    name="message" 
                                    rows="6"
                                    placeholder="Enter your message here..."
                                    required
                                ><?php echo htmlspecialchars($message); ?></textarea>
                            </div>

                            <button type="submit" class="btn btn-primary">Send Message</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="footer">
        <p>&copy; 2024 Harvey Adriane Belgado | Portfolio Website | University of Mindanao</p>
    </footer>
</body>
</html>