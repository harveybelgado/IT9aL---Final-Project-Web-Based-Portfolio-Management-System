<?php
include 'auth.php';
include 'db.php';

$page_title = 'Dashboard - My Portfolio';

$projects_count = $pdo->query("SELECT COUNT(*) as count FROM projects")->fetch()['count'];
$skills_count = $pdo->query("SELECT COUNT(*) as count FROM skills")->fetch()['count'];
$experiences_count = $pdo->query("SELECT COUNT(*) as count FROM experiences")->fetch()['count'];
$messages_count = $pdo->query("SELECT COUNT(*) as count FROM messages")->fetch()['count'];

$recent_projects = $pdo->query("SELECT * FROM projects ORDER BY created_at DESC LIMIT 3")->fetchAll();
?>

<?php include 'header.php'; ?>

<div class="container">
    <div class="dashboard">
        <h1>Welcome, Harvey!</h1>

        <div class="profile-container">
            <div class="profile-header">
                <h2>Harvey Adriane Belgado</h2>
                <h4>Information Technology Student & UI/UX Enthusiast</h4>
            </div>

            <div class="profile-grid">
                <div class="profile-section">
                    <h3>About Me</h3>
                    <p>Hello! My name is Harvey Adriane Belgado, and at my core, I am a passionate explorer both of the world and of knowledge. This drive to discover fuels everything I do.</p>
                    <p>I love to travel, not just to see new places, but to immerse myself in different cultures, which ties directly into my enjoyment of watching international variety shows.</p>
                    <p>My creative expression is multifaceted and hands-on. I find rhythm and emotion in playing musical instruments, and I capture moments and perspectives through the lens of my camera.</p>
                    <p>This artistic sensibility extends into the digital realm, where I practice digital art, experimenting with visual design and composition.</p>
                    <p>Currently, I'm deeply interested in UI/UX programming. I'm fascinated by the architecture of digital interaction and how to create intuitive and aesthetically pleasing digital environments.</p>
                </div>

                <div class="profile-right-column">
                    <div class="profile-section">
                        <h3>My Hobbies & Interests</h3>
                        <ul>
                            <li><strong>Travel & Culture:</strong> Exploring new places and immersing in diverse cultures</li>
                            <li><strong>Music & Instruments:</strong> Playing musical instruments and exploring rhythm</li>
                            <li><strong>Photography:</strong> Capturing moments and perspectives through the lens</li>
                            <li><strong>Digital Art:</strong> Creating visual designs and experimenting with composition</li>
                        </ul>
                    </div>

                    <div class="profile-section">
                        <h3>My Daily Routine</h3>
                        <ul>
                            <li><strong>Creative Morning:</strong> Start with music practice, digital art exploration, and creative planning</li>
                            <li><strong>Structured Learning:</strong> Focus on UI/UX programming studies, technical skills, and academic work</li>
                            <li><strong>Active Evening:</strong> Physical activity, photography sessions, and cultural exploration</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="profile-quote">
                <blockquote>
                    "You must be the change you wish to see in the world."
                    <small>— Mahatma Gandhi</small>
                </blockquote>
            </div>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <h3>📁 Projects</h3>
                <p class="stat-number"><?php echo $projects_count; ?></p>
                <a href="projects.php" class="card-link">Manage Projects →</a>
            </div>

            <div class="stat-card">
                <h3>⭐ Skills</h3>
                <p class="stat-number"><?php echo $skills_count; ?></p>
                <a href="skills.php" class="card-link">Manage Skills →</a>
            </div>

            <div class="stat-card">
                <h3>💼 Experiences</h3>
                <p class="stat-number"><?php echo $experiences_count; ?></p>
                <a href="experiences.php" class="card-link">Manage Experiences →</a>
            </div>

            <div class="stat-card">
                <h3>💬 Messages</h3>
                <p class="stat-number"><?php echo $messages_count; ?></p>
                <a href="messages.php" class="card-link">View Messages →</a>
            </div>
        </div>

        <div class="section">
            <h2>Recent Projects</h2>
            <?php if (!empty($recent_projects)): ?>
                <div class="projects-list">
                    <?php foreach ($recent_projects as $project): ?>
                        <div class="project-item">
                            <h3><?php echo htmlspecialchars($project['title']); ?></h3>
                            <p><?php echo htmlspecialchars(substr($project['description'], 0, 100)) . '...'; ?></p>
                            <small>Added: <?php echo date('M d, Y', strtotime($project['created_at'])); ?></small>
                        </div>
                    <?php
    endforeach; ?>
                </div>
            <?php
else: ?>
                <p>No projects yet. <a href="projects.php">Add your first project!</a></p>
            <?php
endif; ?>
        </div>

        <div class="section quick-actions">
            <h2>Quick Actions</h2>
            <div class="action-buttons">
                <a href="projects.php?action=add" class="btn btn-primary">➕ Add Project</a>
                <a href="skills.php?action=add" class="btn btn-primary">➕ Add Skill</a>
                <a href="experiences.php?action=add" class="btn btn-primary">➕ Add Experience</a>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>