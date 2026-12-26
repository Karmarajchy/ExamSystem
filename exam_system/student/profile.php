
<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

require_role('student');

$user = current_user();

$page_title = "My Profile";
require_once __DIR__ . '/../includes/header.php';
?>

<div class="card">

    <h2>My Profile</h2>

    <div class="profile-info">

        <p>
            <strong>Student ID:</strong>
            <?php echo htmlspecialchars($user['user_id']); ?>
        </p>

        <p>
            <strong>Name:</strong>
            <?php echo htmlspecialchars($user['name']); ?>
        </p>

        <p>
            <strong>Email:</strong>
            <?php echo htmlspecialchars($user['email']); ?>
        </p>

        <?php if (isset($user['phone'])): ?>
            <p>
                <strong>Phone:</strong>
                <?php echo htmlspecialchars($user['phone']); ?>
            </p>
        <?php endif; ?>

    </div>

    <a href="/student/edit_profile.php"
       class="btn btn-primary">
        Edit Profile
    </a>

    <a href="/student/change_password.php"
       class="btn btn-secondary">
        Change Password
    </a>

</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
