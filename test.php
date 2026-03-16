<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio Setup Test</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f5f5f5; padding: 2rem; }
        .container { max-width: 800px; margin: 0 auto; }
        h1 { color: #2c3e50; margin-bottom: 2rem; }
        .test-box { background: white; padding: 1.5rem; margin-bottom: 1rem; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .pass { border-left: 4px solid #27ae60; }
        .fail { border-left: 4px solid #e74c3c; }
        .test-title { font-weight: bold; margin-bottom: 0.5rem; }
        .status { display: inline-block; padding: 0.25rem 0.75rem; border-radius: 4px; font-weight: bold; font-size: 0.9rem; }
        .pass .status { background: #d4edda; color: #155724; }
        .fail .status { background: #f8d7da; color: #721c24; }
        .details { margin-top: 0.5rem; font-size: 0.9rem; color: #555; }
        .links { margin-top: 2rem; }
        .link-box { background: white; padding: 1rem; margin-bottom: 1rem; border-radius: 8px; }
        a { color: #3498db; text-decoration: none; font-weight: bold; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🧪 Portfolio Setup Verification</h1>

        <?php
        $db_test = 'fail';
        $db_message = 'Database connection failed';
        
        try {
            $pdo = new PDO("mysql:host=localhost;dbname=portfolio_db", 'root', '');
            $db_test = 'pass';
            $db_message = 'Connected to portfolio_db successfully';
        } catch (PDOException $e) {
            $db_message = 'Error: ' . $e->getMessage();
        }

        $tables = ['users', 'projects', 'skills', 'experiences', 'messages'];
        $table_status = [];
        
        if ($db_test === 'pass') {
            foreach ($tables as $table) {
                try {
                    $result = $pdo->query("SHOW TABLES LIKE '$table'");
                    $table_status[$table] = $result->rowCount() > 0 ? 'pass' : 'fail';
                } catch (Exception $e) {
                    $table_status[$table] = 'fail';
                }
            }
        }

        $files = ['db.php', 'auth.php', 'header.php', 'footer.php', 'login.php', 'dashboard.php', 'projects.php', 'skills.php', 'experiences.php', 'messages.php', 'profile.php', 'public.php', 'contact-form.php', 'style.css'];
        $file_status = [];
        
        foreach ($files as $file) {
            $file_status[$file] = file_exists($file) ? 'pass' : 'fail';
        }
        ?>

        <div class="test-box <?php echo $db_test; ?>">
            <div class="test-title">Database Connection</div>
            <span class="status"><?php echo strtoupper($db_test); ?></span>
            <div class="details"><?php echo $db_message; ?></div>
        </div>

        <?php if ($db_test === 'pass'): ?>
            <?php foreach ($table_status as $table => $status): ?>
                <div class="test-box <?php echo $status; ?>">
                    <div class="test-title">Table: <?php echo $table; ?></div>
                    <span class="status"><?php echo strtoupper($status); ?></span>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>

        <h2 style="margin-top: 2rem; margin-bottom: 1rem; color: #2c3e50;">File Status</h2>
        
        <?php foreach ($file_status as $file => $status): ?>
            <div class="test-box <?php echo $status; ?>">
                <div class="test-title"><?php echo $file; ?></div>
                <span class="status"><?php echo strtoupper($status); ?></span>
            </div>
        <?php endforeach; ?>

        <div class="links">
            <h2 style="color: #2c3e50; margin-bottom: 1rem;">Quick Links</h2>
            
            <div class="link-box">
                <strong>Public Portfolio</strong><br>
                <a href="public.php">View Public Website →</a>
            </div>

            <div class="link-box">
                <strong>Contact Form</strong><br>
                <a href="contact-form.php">Submit Contact →</a>
            </div>

            <div class="link-box">
                <strong>Admin Panel</strong><br>
                <a href="login.php">Login to Dashboard →</a>
            </div>

            <div class="link-box">
                <strong>Documentation</strong><br>
                <a href="README.md">Read Full README →</a>
            </div>
        </div>

        <div style="margin-top: 3rem; padding: 1.5rem; background: white; border-radius: 8px; border-left: 4px solid #3498db;">
            <strong>Demo Credentials:</strong><br>
            Username: <code>admin</code><br>
            Password: <code>password</code>
        </div>
    </div>
</body>
</html>