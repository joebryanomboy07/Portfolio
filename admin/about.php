
<?php
session_start();
require_once "../includes/db.php";

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

$message = "";

// UPDATE PERSONAL INFORMATION
if ($_SERVER["REQUEST_METHOD"] === "POST"
    && isset($_POST['update_about'])) {

    $name = trim($_POST['full_name']);
    $title = trim($_POST['introduction']);
    $bio = trim($_POST['biography']);
    $email = trim($_POST['email']);
    $location = trim($_POST['location']);

    $stmt = $conn->prepare(
        "UPDATE about SET full_name=?, introduction=?,
         biography=?, email=?, location=? WHERE id=?"
    );

    $aboutId = (int)$_POST['about_id'];

    $stmt->bind_param(
        "sssssi",
        $name,
        $title,
        $bio,
        $email,
        $location,
        $aboutId
    );

    if ($stmt->execute()) {
        $message = "Personal information updated successfully!";
    } else {
        $message = "Unable to update information.";
    }

    $stmt->close();
}

// ADD SKILL
if ($_SERVER["REQUEST_METHOD"] === "POST"
    && isset($_POST['add_skill'])) {

    $skill = trim($_POST['skill_name']);
    $level = trim($_POST['skill_level']);

    if ($skill !== "" && $level !== "") {

        $stmt = $conn->prepare(
            "INSERT INTO skills (skill_name, skill_level)
             VALUES (?, ?)"
        );

        $stmt->bind_param("ss", $skill, $level);

        if ($stmt->execute()) {
            $message = "New skill added successfully!";
        }

        $stmt->close();
    }
}

// UPDATE SKILL
if ($_SERVER["REQUEST_METHOD"] === "POST"
    && isset($_POST['update_skill'])) {

    $skillId = (int)$_POST['skill_id'];
    $skill = trim($_POST['skill_name']);
    $level = trim($_POST['skill_level']);

    if ($skillId > 0 && $skill !== "" && $level !== "") {

        $stmt = $conn->prepare(
            "UPDATE skills SET skill_name=?, skill_level=?
             WHERE id=?"
        );

        $stmt->bind_param("ssi", $skill, $level, $skillId);

        if ($stmt->execute()) {
            $message = "Skill updated successfully!";
        }

        $stmt->close();
    }
}

// DELETE SKILL
if ($_SERVER["REQUEST_METHOD"] === "POST"
    && isset($_POST['delete_skill'])) {

    $skillId = (int)$_POST['skill_id'];

    $stmt = $conn->prepare("DELETE FROM skills WHERE id=?");
    $stmt->bind_param("i", $skillId);

    if ($stmt->execute()) {
        $message = "Skill deleted successfully!";
    }

    $stmt->close();
}

// GET PERSONAL INFORMATION
$aboutResult = $conn->query("SELECT * FROM about LIMIT 1");
$about = $aboutResult->fetch_assoc();

// GET SKILLS
$skills = $conn->query("SELECT * FROM skills ORDER BY id ASC");

function clean($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage About | Portfolio Admin</title>

    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<div class="admin-container">

    <aside class="admin-sidebar">

        <h2>JB<span>.</span></h2>
        <p>PORTFOLIO ADMIN</p>

        <a href="index.php">Dashboard</a>
        <a href="about.php" class="active">Manage About</a>
        <a href="projects.php">Manage Projects</a>
        <a href="contact.php">Messages</a>
        <a href="logout.php" class="logout-link">Logout</a>

    </aside>

    <main class="admin-main">

        <header class="admin-header">
            <div>
                <h1>Manage About Me</h1>
                <p>Update your personal information and skills.</p>
            </div>
        </header>

        <?php if ($message): ?>
            <div class="admin-message">
                <?php echo clean($message); ?>
            </div>
        <?php endif; ?>


        <!-- PERSONAL INFORMATION -->

        <section class="manage-section">

            <h2>Personal Information</h2>

            <?php if ($about): ?>

            <form method="POST">

                <input type="hidden" name="about_id"
                       value="<?php echo (int)$about['id']; ?>">

                <label>Full Name</label>
                <input type="text" name="full_name"
                       value="<?php echo clean($about['full_name']); ?>"
                       required>

                <label>Professional Title</label>
                <input type="text" name="introduction"
                       value="<?php echo clean($about['introduction']); ?>"
                       required>

                <label>Biography</label>
                <textarea name="biography" rows="5" required><?php
                    echo clean($about['biography']);
                ?></textarea>

                <label>Email Address</label>
                <input type="email" name="email"
                       value="<?php echo clean($about['email']); ?>">

                <label>Location</label>
                <input type="text" name="location"
                       value="<?php echo clean($about['location']); ?>">

                <button type="submit" name="update_about"
                        class="admin-submit">
                    Save Personal Information
                </button>

            </form>

            <?php else: ?>

                <p>No personal information record found.</p>

            <?php endif; ?>

        </section>


        <!-- ADD SKILLS -->

        <section class="manage-section">

            <h2>Add New Skill</h2>

            <form method="POST">

                <label>Skill Name</label>
                <input type="text" name="skill_name"
                       placeholder="Example: Python" required>

                <label>Skill Level</label>
                <select name="skill_level" required>
                    <option value="">Select skill level</option>
                    <option value="Beginner">Beginner</option>
                    <option value="Basic">Basic</option>
                    <option value="Intermediate">Intermediate</option>
                    <option value="Advanced">Advanced</option>
                    <option value="Expert">Expert</option>
                </select>

                <button type="submit" name="add_skill"
                        class="admin-submit">
                    Add Skill
                </button>

            </form>

        </section>


        <!-- EXISTING SKILLS -->

        <section class="manage-section">

            <h2>My Programming Skills</h2>

            <?php if ($skills && $skills->num_rows > 0): ?>

                <?php while ($skill = $skills->fetch_assoc()): ?>

                    <div class="skill-manage-card">

                        <form method="POST">

                            <input type="hidden" name="skill_id"
                                   value="<?php echo (int)$skill['id']; ?>">

                            <label>Skill Name</label>
                            <input type="text" name="skill_name"
                                   value="<?php echo clean($skill['skill_name']); ?>"
                                   required>

                            <label>Skill Level</label>
                            <select name="skill_level" required>
                                <?php
                                $levels = [
                                    "Beginner", "Basic", "Intermediate",
                                    "Advanced", "Expert"
                                ];

                                foreach ($levels as $level):
                                ?>
                                    <option value="<?php echo $level; ?>"
                                        <?php echo $skill['skill_level'] === $level
                                            ? 'selected' : ''; ?>>
                                        <?php echo $level; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>

                            <div class="skill-actions">

                                <button type="submit" name="update_skill"
                                        class="admin-submit">
                                    Update
                                </button>

                                <button type="submit" name="delete_skill"
                                        class="admin-delete"
                                        onclick="return confirm('Are you sure you want to delete this skill?');">
                                    Delete
                                </button>

                            </div>

                        </form>

                    </div>

                <?php endwhile; ?>

            <?php else: ?>

                <p>No skills added yet.</p>

            <?php endif; ?>

        </section>

    </main>

</div>

</body>
</html>

<?php $conn->close(); ?>
