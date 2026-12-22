<?php
/*
 * Full Name: [Your Full Name]
 * Student Reg. Number: [Your Registration Number]
 * Class: [Your Class]
 * Track & Group: [Your Track & Group]
 * Course: DFP40443 - Full Stack Web Development
 * Assessment: Practical Work 1
 * Academic Session: Session II : 2026/2027
 */

require_once __DIR__ . '/includes/config.php';

$pageTitle = 'Log in';

$errorMessage = '';
$email = '';

if (($_GET['status'] ?? '') === 'timeout') {

    $errorMessage =
        'Your session has expired after 10 minutes of inactivity.';
}

if (isset($_SESSION['user'])) {
    redirectTo('index.php');
}

// Check whether lockout has expired
$lockedUntil = (int) (
    $_SESSION['lockedUntil'] ?? 0
);

if ($lockedUntil > 0 && $lockedUntil <= time()) {

    unset($_SESSION['lockedUntil']);

    $_SESSION['failedAttempts'] = 0;
}

// Process login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = strtolower(trim(
        (string) filter_input(
            INPUT_POST,
            'email',
            FILTER_UNSAFE_RAW
        )
    ));

    $password = (string) (
        $_POST['password'] ?? ''
    );

    $lockedUntil = (int) (
        $_SESSION['lockedUntil'] ?? 0
    );

    if ($lockedUntil > time()) {

        $errorMessage = 'Too many failed attempts.';

    } else {

        $users = require __DIR__ . '/data/users.php';

        $account = $users[$email] ?? null;

        if (
            $account !== null &&
            password_verify(
                $password,
                $account['passwordHash']
            )
        ) {

            session_regenerate_id(true);

            $_SESSION['user'] = [
                'email' => $email,
                'name' => $account['name']
            ];

            $_SESSION['lastActivity'] = time();
            $_SESSION['cart'] = [];

            unset(
                $_SESSION['failedAttempts'],
                $_SESSION['lockedUntil']
            );

            redirectTo('index.php');

        } else {

            $_SESSION['failedAttempts'] =
                (int) (
                    $_SESSION['failedAttempts'] ?? 0
                ) + 1;

            if ($_SESSION['failedAttempts'] >= 3) {

                $_SESSION['lockedUntil'] = time() + 300;
            }

            $errorMessage =
                'Invalid email or password.';
        }
    }
}

// Calculate remaining lockout
$remaining = max(
    0,
    (int) ($_SESSION['lockedUntil'] ?? 0) - time()
);

if ($remaining > 0) {

    $minutes = intdiv($remaining, 60);
    $seconds = $remaining % 60;

    $errorMessage =
        'Too many failed attempts. Try again in ' .
        $minutes . ' minute(s) and ' .
        $seconds . ' second(s).';
}

require_once __DIR__ . '/includes/header.php';
?>

<?php if ($errorMessage !== ''): ?>

    <div class="alert alert-warning">

        <?= escapeHtml($errorMessage) ?>

    </div>

<?php endif; ?>

<div class="card">

    <div class="card-body">

        <form method="POST">

            <div class="mb-3">

                <label class="form-label">
                    Email
                </label>

                <input
                    type="email"
                    name="email"
                    class="form-control"
                    value="<?= escapeHtml($email) ?>"
                    required
                >

            </div>

            <div class="mb-3">

                <label class="form-label">
                    Password
                </label>

                <input
                    type="password"
                    name="password"
                    class="form-control"
                    required
                >

            </div>

            <button
                type="submit"
                class="btn btn-primary"
                <?= $remaining > 0 ? 'disabled' : '' ?>
            >
                Log in
            </button>

        </form>

    </div>

</div>

<?php
require_once __DIR__ . '/includes/footer.php';
?>