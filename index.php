
<?php
require_once "includes/db.php";

// Default portfolio information
$portfolio = [
    "full_name" => "Joe Bryan Omboy",
    "introduction" => "Future Software Developer",
    "biography" => "A college student interested in programming, web development, and creating useful systems.",
    "email" => "",
    "location" => "Cebu City, Philippines",
    "course" => "Associate in Computer Technology",
    "school" => "University of San Jose-Recoletos"
];

// Get personal information from database
$result = $conn->query("SELECT * FROM about LIMIT 1");

if ($result && $result->num_rows > 0) {
    $portfolio = array_merge(
        $portfolio,
        $result->fetch_assoc()
    );
}

// Get skills
$skills = $conn->query("SELECT * FROM skills ORDER BY id ASC");

// Get projects
$projects = $conn->query("SELECT * FROM projects ORDER BY id DESC LIMIT 6");

function clean($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?php echo clean($portfolio['full_name']); ?> | Portfolio</title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<!-- NAVIGATION -->
<header class="header">
    <div class="container nav-container">

        <a href="#home" class="logo">JB<span>.</span></a>

        <nav class="navbar">
            <a href="#home">Home</a>
            <a href="#about">About</a>
            <a href="#skills">Skills</a>
            <a href="#projects">Projects</a>
            <a href="#contact">Contact</a>
        </nav>

        <a href="#contact" class="nav-button">Let's Talk</a>

    </div>
</header>


<!-- HOME SECTION -->
<section id="home" class="hero">
    <div class="container hero-content">

        <div class="hero-text">

            <p class="welcome">WELCOME TO MY PORTFOLIO</p>

            <h1>
                Hi, I'm <span>
                    <?php echo clean($portfolio['full_name']); ?>
                </span>
            </h1>

            <h2>
                <?php echo clean($portfolio['introduction']); ?>
            </h2>

            <p class="hero-description">
                <?php echo clean($portfolio['biography']); ?>
            </p>

            <p class="education">
                <?php echo clean($portfolio['course']); ?>
                <br>
                <?php echo clean($portfolio['school']); ?>
            </p>

            <div class="hero-buttons">
                <a href="#projects" class="btn-primary">
                    Explore My Work
                </a>

                <a href="#contact" class="btn-secondary">
                    Contact Me
                </a>
            </div>

        </div>

        <div class="hero-image">
            <img src="assets/images/profile.jpg"
                 alt="Joe Bryan Omboy"
                 onerror="this.style.display='none';">
            <div class="image-decoration"></div>
        </div>

    </div>
</section>


<!-- ABOUT SECTION -->
<section id="about" class="section">
    <div class="container">

        <div class="section-heading">
            <p>GET TO KNOW ME</p>
            <h2>About Me</h2>
        </div>

        <div class="about-content">

            <div class="about-card">
                <span class="about-number">01</span>
                <h3>Who Am I?</h3>

                <p>
                    I'm <?php echo clean($portfolio['full_name']); ?>,
                    a college student currently taking
                    <?php echo clean($portfolio['course']); ?>
                    at <?php echo clean($portfolio['school']); ?>.
                </p>

                <p>
                    <?php echo clean($portfolio['biography']); ?>
                </p>
            </div>

            <div class="about-card">
                <span class="about-number">02</span>
                <h3>My Goal</h3>

                <p>
                    My goal is to continuously improve my programming
                    and technical skills, gain experience in software
                    development, and create useful applications that
                    can help people solve real-world problems.
                </p>
            </div>

        </div>

    </div>
</section>


<!-- SKILLS SECTION -->
<section id="skills" class="section skills-section">
    <div class="container">

        <div class="section-heading">
            <p>WHAT I CAN DO</p>
            <h2>My Skills</h2>
        </div>

        <div class="skills-grid">

            <?php if ($skills && $skills->num_rows > 0): ?>

                <?php while ($skill = $skills->fetch_assoc()): ?>

                    <div class="skill-card">
                        <h3>
                            <?php echo clean($skill['skill_name']); ?>
                        </h3>

                        <p>
                            <?php echo clean($skill['skill_level']); ?>
                        </p>
                    </div>

                <?php endwhile; ?>

            <?php else: ?>

                <div class="skill-card">
                    <h3>HTML</h3>
                    <p>Web Structure</p>
                </div>

                <div class="skill-card">
                    <h3>CSS</h3>
                    <p>Web Design</p>
                </div>

                <div class="skill-card">
                    <h3>PHP</h3>
                    <p>Backend Development</p>
                </div>

                <div class="skill-card">
                    <h3>MySQL</h3>
                    <p>Database Management</p>
                </div>

                <div class="skill-card">
                    <h3>JavaScript</h3>
                    <p>Basic Programming</p>
                </div>

                <div class="skill-card">
                    <h3>C Programming</h3>
                    <p>Basic Programming</p>
                </div>

            <?php endif; ?>

        </div>

    </div>
</section>


<!-- PROJECTS SECTION -->
<section id="projects" class="section">
    <div class="container">

        <div class="section-heading">
            <p>MY WORK</p>
            <h2>Featured Projects</h2>
        </div>

        <div class="projects-grid">

            <?php if ($projects && $projects->num_rows > 0): ?>

                <?php while ($project = $projects->fetch_assoc()): ?>

                    <div class="project-card">

                        <?php if (!empty($project['project_image'])): ?>
                            <img
                                src="<?php echo clean($project['project_image']); ?>"
                                alt="<?php echo clean($project['project_name']); ?>"
                                class="project-image">
                        <?php endif; ?>

                        <div class="project-info">

                            <h3>
                                <?php echo clean($project['project_name']); ?>
                            </h3>

                            <p>
                                <?php echo clean($project['description']); ?>
                            </p>

                            <p class="project-tech">
                                <?php echo clean($project['technologies']); ?>
                            </p>

                            <?php if (!empty($project['project_link'])): ?>
                                <a href="<?php echo clean($project['project_link']); ?>"
                                   target="_blank"
                                   rel="noopener noreferrer">
                                    View Project →
                                </a>
                            <?php endif; ?>

                        </div>

                    </div>

                <?php endwhile; ?>

            <?php else: ?>

                <div class="project-card">
                    <div class="project-info">
                        <h3>Student Gadget System Tracker</h3>

                        <p>
                            A PHP and MySQL-based system designed to
                            manage student gadget records and monitor
                            gadget surrender through QR code scanning.
                        </p>

                        <p class="project-tech">
                            PHP | MySQL | HTML | CSS | QR Code
                        </p>
                    </div>
                </div>

                <div class="project-card">
                    <div class="project-info">
                        <h3>More Projects Coming Soon</h3>

                        <p>
                            More of my academic and personal projects
                            will be added here as I continue learning
                            and developing applications.
                        </p>
                    </div>
                </div>

            <?php endif; ?>

        </div>

    </div>
</section>


<!-- CONTACT SECTION -->
<section id="contact" class="section contact-section">
    <div class="container">

        <div class="section-heading">
            <p>LET'S CONNECT</p>
            <h2>Get In Touch</h2>
        </div>

        <div class="contact-content">

            <h3>Have a project or opportunity in mind?</h3>

            <p>
                I am always open to learning, collaborating,
                and connecting with others.
            </p>

            <?php if (!empty($portfolio['email'])): ?>

                <a href="mailto:<?php echo clean($portfolio['email']); ?>"
                   class="btn-primary">
                    Send Me an Email
                </a>

            <?php else: ?>

                <p class="contact-note">
                    My email address will be available here soon.
                </p>

            <?php endif; ?>

        </div>

    </div>
</section>


<!-- FOOTER -->
<footer class="footer">
    <div class="container">

        <h3>JB<span>.</span></h3>

        <p>
            © <?php echo date("Y"); ?>
            <?php echo clean($portfolio['full_name']); ?>.
            All Rights Reserved.
        </p>

        <p>Designed and developed with passion.</p>

    </div>
</footer>

</body>
</html>

<?php
$conn->close();
?>
