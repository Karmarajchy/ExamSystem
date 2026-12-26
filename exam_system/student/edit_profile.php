
<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

require_role('student');

$user = current_user();

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Please enter a valid name and email.";

    } else {

        $stmt = $conn->prepare(
            "UPDATE users SET name = ?, email = ?
             WHERE user_id = ?"
        );

        $stmt->bind_param(
            "ssi",
            $name,
            $email,
            $user['user_id']
        );

        if ($stmt->execute()) {

            $message = "Profile updated successfully.";

            $user['name'] = $name;
            $user['email'] = $email;

        } else {

            $message = "Unable to update profile.";

        }

        $stmt->close();
    }
}

$page_title = "Edit Profile";
require_once __DIR__ . '/../includes/header.php';
?>

<div class="card">

    <h2>Edit Profile</h2>

    <?php if ($message): ?>
        <div class="alert alert-success">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <label>Full Name</label>

        <input
            type="text"
            name="name"
            value="<?php echo htmlspecialchars($user['name']); ?>"
            required
        >

        <br><br>

        <label>Email Address</label>

        <input
            type="email"
            name="email"
            value="<?php echo htmlspecialchars($user['email']); ?>"
            required
        >

        <br><br>

        <button type="submit" class="btn btn-primary">
            Update Profile
        </button>

        <a href="/student/profile.php"
           class="btn btn-secondary">
            Back
        </a>

    </form>

</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
