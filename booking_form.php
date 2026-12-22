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

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/src/Booking/FeeCalculator.php';

$pageTitle = 'Book a Court';
$errors = [];

// Get existing or default values
$courtId = trim((string) (
    $_POST['courtId']
    ?? $_GET['court']
    ?? $_COOKIE['preferred_court']
    ?? 'C01'
));

$dateValue = trim((string) (
    $_POST['bookingDate'] ?? date('Y-m-d')
));

$startTime = trim((string) (
    $_POST['startTime'] ?? '08:00'
));

$hoursValue = trim((string) (
    $_POST['hours'] ?? '1'
));

// Process the submitted form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Retrieve and filter input
    $courtId = strtoupper(trim((string) filter_input(
        INPUT_POST,
        'courtId',
        FILTER_UNSAFE_RAW
    )));

    $dateValue = trim((string) filter_input(
        INPUT_POST,
        'bookingDate',
        FILTER_UNSAFE_RAW
    ));

    $startTime = trim((string) filter_input(
        INPUT_POST,
        'startTime',
        FILTER_UNSAFE_RAW
    ));

    $hoursValue = trim((string) filter_input(
        INPUT_POST,
        'hours',
        FILTER_UNSAFE_RAW
    ));

    // Validate court
    if (!isset($courts[$courtId])) {
        $errors[] = 'Invalid Court ID. Enter C01, C02, C03, C04 or C05.';
    }

    // Validate date
    $date = DateTimeImmutable::createFromFormat(
        '!Y-m-d',
        $dateValue
    );

    if (
        !$date ||
        $date->format('Y-m-d') !== $dateValue
    ) {
        $errors[] = 'Please enter a valid booking date.';
    } elseif ($dateValue < date('Y-m-d')) {
        $errors[] = 'Booking date cannot be in the past.';
    }

    // Validate hours
    $hours = filter_var(
        $hoursValue,
        FILTER_VALIDATE_INT,
        [
            'options' => [
                'min_range' => 1,
                'max_range' => 4
            ]
        ]
    );

    if ($hours === false) {
        $errors[] = 'Number of hours must be between 1 and 4.';
    }

    // Validate start time
    if (!preg_match(
        '/^(?:0[8-9]|1[0-9]|2[0-1]):00$/',
        $startTime
    )) {
        $errors[] = 'Start time must be a full hour between 08:00 and 21:00.';
    } elseif (
        $hours !== false &&
        (int) substr($startTime, 0, 2) + $hours > 22
    ) {
        $errors[] = 'Booking must end by 22:00.';
    }

    // Process valid booking
    if (empty($errors)) {

        try {
            $calculator = new \App\Booking\FeeCalculator($courts);

            $fee = $calculator->calculateBookingFee(
                $courtId,
                $startTime,
                $hours
            );

            // Initialise cart
            if (
                !isset($_SESSION['cart']) ||
                !is_array($_SESSION['cart'])
            ) {
                $_SESSION['cart'] = [];
            }

            // Add booking to cart
            $_SESSION['cart'][] = [
                'courtId' => $courtId,
                'bookingDate' => $dateValue,
                'startTime' => $startTime,
                'hours' => $hours,
                'fee' => $fee
            ];

            // Remember selected court for 30 days
            setcookie(
                'preferred_court',
                $courtId,
                [
                    'expires' => time() + (30 * 86400),
                    'path' => '/',
                    'secure' => !empty($_SERVER['HTTPS'])
                        && $_SERVER['HTTPS'] !== 'off',
                    'httponly' => true,
                    'samesite' => 'Lax'
                ]
            );

            redirectTo('cart.php');

        } catch (InvalidArgumentException $error) {

            writeAppError($error);

            $errors[] =
                'Unable to process booking. Please check your details.';
        }
    }
}

// Load header
require_once __DIR__ . '/includes/header.php';
?>

<div class="card">
    <div class="card-body">

        <?php if (!empty($errors)): ?>

            <div class="alert alert-danger">
                <strong>Please correct these errors:</strong>

                <ul class="mb-0">
                    <?php foreach ($errors as $message): ?>
                        <li><?= escapeHtml($message) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>

        <?php endif; ?>

        <form method="POST" action="booking_form.php" novalidate>

            <!-- Select Court -->
            <div class="mb-3">
                <label for="courtId" class="form-label">
                    Select Court
                </label>

                <input
                    type="text"
                    name="courtId"
                    id="courtId"
                    class="form-control"
                    placeholder="Enter Court ID (e.g. C01)"
                    value="<?= escapeHtml($courtId) ?>"
                    required
                >

                <small class="text-muted">
                    Available Courts:
                    C01 - Badminton A,
                    C02 - Badminton B,
                    C03 - Futsal,
                    C04 - Basketball,
                    C05 - Volleyball.
                </small>
            </div>

            <!-- Booking Date -->
            <div class="mb-3">
                <label for="bookingDate" class="form-label">
                    Booking Date
                </label>

                <input
                    type="date"
                    name="bookingDate"
                    id="bookingDate"
                    class="form-control"
                    value="<?= escapeHtml($dateValue) ?>"
                    min="<?= date('Y-m-d') ?>"
                    required
                >
            </div>

            <!-- Start Time -->
            <div class="mb-3">
                <label for="startTime" class="form-label">
                    Start Time
                </label>

                <input
                    type="text"
                    name="startTime"
                    id="startTime"
                    class="form-control"
                    placeholder="Enter time (e.g. 16:00)"
                    value="<?= escapeHtml($startTime) ?>"
                    required
                >

                <small class="text-muted">
                    Enter a full hour between 08:00 and 21:00.
                </small>
            </div>

            <!-- Number of Hours -->
            <div class="mb-3">
                <label for="hours" class="form-label">
                    Number of Hours
                </label>

                <input
                    type="number"
                    name="hours"
                    id="hours"
                    class="form-control"
                    min="1"
                    max="4"
                    step="1"
                    value="<?= escapeHtml($hoursValue) ?>"
                    required
                >

                <small class="text-muted">
                    Minimum 1 hour and maximum 4 hours.
                    Booking must end by 22:00.
                </small>
            </div>

            <!-- Submit Button -->
            <div class="d-grid">
                <button type="submit" class="btn btn-primary">
                    Add to Cart
                </button>
            </div>

        </form>

    </div>
</div>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
