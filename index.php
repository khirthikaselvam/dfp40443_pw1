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

require_once __DIR__ .
    '/src/Booking/FeeCalculator.php';

$pageTitle = 'Available Courts';

$feeResult = null;
$errorMessage = '';

try {

    $calculator =
        new \App\Booking\FeeCalculator($courts);

    // Testing error logging
    if (($_GET['testError'] ?? '') === '1') {

        $feeResult = $calculator->calculateBookingFee(
            'C99',
            '16:00',
            3
        );

    } else {

        $feeResult = $calculator->calculateBookingFee(
            'C01',
            '16:00',
            3
        );
    }

} catch (InvalidArgumentException $error) {

    writeAppError($error);

    $errorMessage =
        'Invalid booking details. Please try again.';
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="card mb-4">

    <div class="card-body">

        <h5>Welcome to CourtBook</h5>

        <p>
            Select your preferred court and make a booking.
        </p>

    </div>

</div>

<h4 class="mb-3">Available Courts</h4>

<div class="row">

    <?php foreach ($courts as $court): ?>

        <div class="col-md-4 mb-3">

            <div class="card h-100">

                <div class="card-body">

                    <h5>
                        <?= escapeHtml($court['name']) ?>
                    </h5>

                    <p>
                        Court ID:
                        <?= escapeHtml($court['id']) ?>
                    </p>

                    <p>
                        Type:
                        <?= escapeHtml($court['type']) ?>
                    </p>

                    <p>
                        Normal Rate:
                        RM <?= number_format(
                            $court['normalRate'],
                            2
                        ) ?>
                    </p>

                    <p>
                        Peak Rate:
                        RM <?= number_format(
                            $court['peakRate'],
                            2
                        ) ?>
                    </p>

                    <?php if (isset($_SESSION['user'])): ?>

                        <a
                            href="booking_form.php?court=<?= urlencode($court['id']) ?>"
                            class="btn btn-primary"
                        >
                            Book Now
                        </a>

                    <?php else: ?>

                        <a href="login.php"
                           class="btn btn-secondary">
                            Log in to Book
                        </a>

                    <?php endif; ?>

                </div>
            </div>
        </div>

    <?php endforeach; ?>

</div>

<h4 class="mt-4">Booking Fee Example</h4>

<?php if ($errorMessage !== ''): ?>

    <div class="alert alert-danger">

        <?= escapeHtml($errorMessage) ?>

    </div>

<?php else: ?>

    <div class="alert alert-info">

        <strong>Court:</strong> Badminton A <br>

        <strong>Start Time:</strong> 16:00 <br>

        <strong>Duration:</strong> 3 Hours <br>

        <strong>Discount:</strong> 10% <br>

        <strong>Total Fee:</strong>
        RM <?= number_format($feeResult, 2) ?>

    </div>

<?php endif; ?>

<?php
require_once __DIR__ . '/includes/footer.php';
?>