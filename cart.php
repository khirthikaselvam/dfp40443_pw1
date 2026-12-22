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

$pageTitle = 'Your Booking Cart';

if (!isset($_SESSION['cart']) ||
    !is_array($_SESSION['cart'])) {

    $_SESSION['cart'] = [];
}

// Remove selected booking
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $removeIndex = filter_input(
        INPUT_POST,
        'removeIndex',
        FILTER_VALIDATE_INT
    );

    if (
        $removeIndex !== false &&
        $removeIndex !== null &&
        array_key_exists(
            $removeIndex,
            $_SESSION['cart']
        )
    ) {

        array_splice(
            $_SESSION['cart'],
            $removeIndex,
            1
        );
    }

    redirectTo('cart.php');
}

$totalFee = 0.00;

require_once __DIR__ . '/includes/header.php';
?>

<?php if (empty($_SESSION['cart'])): ?>

    <div class="alert alert-info">

        Your cart is currently empty.

    </div>

    <a href="booking_form.php"
       class="btn btn-primary">

        Book a Court

    </a>

<?php else: ?>

    <div class="table-responsive">

        <table class="table table-striped">

            <thead>

                <tr>
                    <th>Court</th>
                    <th>Date</th>
                    <th>Start Time</th>
                    <th>Hours</th>
                    <th>Fee</th>
                    <th>Action</th>
                </tr>

            </thead>

            <tbody>

                <?php foreach (
                    $_SESSION['cart'] as $index => $booking
                ): ?>

                    <?php
                    $totalFee += (float) $booking['fee'];

                    $courtName = $courts[
                        $booking['courtId']
                    ]['name'] ?? $booking['courtId'];
                    ?>

                    <tr>

                        <td>
                            <?= escapeHtml($courtName) ?>
                        </td>

                        <td>
                            <?= escapeHtml(
                                $booking['bookingDate']
                            ) ?>
                        </td>

                        <td>
                            <?= escapeHtml(
                                $booking['startTime']
                            ) ?>
                        </td>

                        <td>
                            <?= (int) $booking['hours'] ?>
                        </td>

                        <td>
                            RM <?= number_format(
                                (float) $booking['fee'],
                                2
                            ) ?>
                        </td>

                        <td>

                            <form method="POST">

                                <input
                                    type="hidden"
                                    name="removeIndex"
                                    value="<?= (int) $index ?>"
                                >

                                <button
                                    type="submit"
                                    class="btn btn-danger btn-sm"
                                >
                                    Remove
                                </button>

                            </form>

                        </td>

                    </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

    </div>

    <div class="alert alert-success">

        <h5>
            Total Fee:
            RM <?= number_format($totalFee, 2) ?>
        </h5>

    </div>

    <a href="booking_form.php"
       class="btn btn-primary">

        Add Another Booking

    </a>

<?php endif; ?>

<?php
require_once __DIR__ . '/includes/footer.php';
?>