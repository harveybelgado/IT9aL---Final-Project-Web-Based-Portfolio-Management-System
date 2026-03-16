<?php
include 'db.php';

$page_title = 'Portfolio - Harvey Adriane Belgado';

$projects = $pdo->query("SELECT * FROM projects ORDER BY created_at DESC")->fetchAll();
$skills = $pdo->query("SELECT * FROM skills ORDER BY proficiency_level DESC")->fetchAll();
$experiences = $pdo->query("SELECT * FROM experiences ORDER BY start_date DESC")->fetchAll();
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
                <li><a href="public.php" class="active">Home</a></li>
                <li><a href="#projects">Projects</a></li>
                <li><a href="#skills">Skills</a></li>
                <li><a href="#experiences">Experience</a></li>
                <li><a href="contact-form.php">Contact</a></li>
                <li><a href="login.php" class="btn btn-small">Admin Login</a></li>
            </ul>
        </div>
    </nav>

    <div class="main-container">
        <section class="hero">
            <div class="container">
                <h1>👋 Hi, I'm Harvey Adriane Belgado</h1>
                <p class="hero-subtitle">Information Technology Student & Creative Developer</p>
                <p class="hero-description">
                    Passionate about exploring technology, creating beautiful digital experiences, 
                    and building innovative solutions to real-world problems.
                </p>
                <div class="hero-buttons">
                    <a href="#projects" class="btn btn-primary">View My Work</a>
                    <a href="contact-form.php" class="btn btn-secondary">Get In Touch</a>
                </div>
            </div>
        </section>

        <section id="about" class="section about-section">
            <div class="container">
                <h2>About Me</h2>
                <div class="about-content">
                    <div class="about-text">
                        <p>
                            I'm a passionate IT student exploring the intersection of technology and creativity. 
                            I love to travel, immerse myself in different cultures, and express myself through 
                            multiple mediums - from music to digital art.
                        </p>
                        <p>
                            My journey has led me to develop a deep interest in UI/UX programming, focusing on 
                            creating intuitive and aesthetically pleasing digital environments. I'm currently 
                            studying at the University of Mindanao and continuously working on improving my skills.
                        </p>
                        <div class="interests">
                            <h3>Interests & Hobbies:</h3>
                            <ul>
                                <li>✈️ Travel & Cultural Exploration</li>
                                <li>🎵 Playing Musical Instruments</li>
                                <li>📸 Photography</li>
                                <li>🎨 Digital Art</li>
                                <li>💻 Web Development</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="skills" class="section skills-section">
            <div class="container">
                <h2>Skills & Proficiencies</h2>
                
                <?php if (!empty($skills)): ?>
                    <div class="skills-grid">
                        <?php foreach ($skills as $skill): ?>
                            <div class="skill-card">
                                <h3><?php echo htmlspecialchars($skill['skill_name']); ?></h3>
                                <div class="skill-bar">
                                    <div class="skill-progress" style="width: <?php echo $skill['proficiency_level']; ?>%"></div>
                                </div>
                                <p class="skill-level"><?php echo $skill['proficiency_level']; ?>%</p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p>Skills will be displayed here.</p>
                <?php endif; ?>
            </div>
        </section>

        <section id="projects" class="section projects-section">
            <div class="container">
                <h2>My Projects</h2>
                
                <?php if (!empty($projects)): ?>
                    <div class="projects-grid">
                        <?php foreach ($projects as $project): ?>
                            <div class="project-card">
                                <?php if ($project['image_url']): ?>
                                    <div class="project-image">
                                        <img src="<?php echo htmlspecialchars($project['image_url']); ?>" alt="<?php echo htmlspecialchars($project['title']); ?>">
                                    </div>
                                <?php endif; ?>
                                <div class="project-content">
                                    <h3><?php echo htmlspecialchars($project['title']); ?></h3>
                                    <p><?php echo htmlspecialchars($project['description']); ?></p>
                                    <?php if ($project['link']): ?>
                                        <a href="<?php echo htmlspecialchars($project['link']); ?>" class="btn btn-small" target="_blank">View Project →</a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p>Projects will be displayed here.</p>
                <?php endif; ?>
            </div>
        </section>

        <section id="experiences" class="section experiences-section">
            <div class="container">
                <h2>Work Experience</h2>
                
                <?php if (!empty($experiences)): ?>
                    <div class="timeline">
                        <?php foreach ($experiences as $exp): ?>
                            <div class="timeline-item">
                                <div class="timeline-marker"></div>
                                <div class="timeline-content">
                                    <h3><?php echo htmlspecialchars($exp['job_title']); ?></h3>
                                    <p class="company">📍 <?php echo htmlspecialchars($exp['company']); ?></p>
                                    <p class="period">
                                        <?php echo date('M Y', strtotime($exp['start_date'])); ?> - 
                                        <?php echo $exp['end_date'] ? date('M Y', strtotime($exp['end_date'])) : 'Present'; ?>
                                    </p>
                                    <p class="description"><?php echo htmlspecialchars($exp['description']); ?></p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p>Experience entries will be displayed here.</p>
                <?php endif; ?>
            </div>
        </section>

        <section class="section cta-section">
            <div class="container">
                <h2>Ready to Collaborate?</h2>
                <p>Let's create something amazing together. Reach out and start a conversation!</p>
                <a href="contact-form.php" class="btn btn-primary">Get In Touch</a>
            </div>
        </section>
    </div>

    <footer class="footer">
        <p>&copy; 2024 Harvey Adriane Belgado | Portfolio Website | University of Mindanao</p>
    </footer>
</body>
</html>