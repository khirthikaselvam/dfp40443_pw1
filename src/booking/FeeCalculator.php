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

namespace App\Booking;

use InvalidArgumentException;

class FeeCalculator
{
    private array $courts;

    public function __construct(array $courts)
    {
        $this->courts = $courts;
    }

    public function calculateBookingFee(
        string $courtId,
        string $startTime,
        int $hours
    ): float {

        if (!isset($this->courts[$courtId])) {

            throw new InvalidArgumentException(
                'Invalid court ID: ' . $courtId
            );
        }

        if ($hours < 1 || $hours > 4) {

            throw new InvalidArgumentException(
                'Booking duration must be between 1 and 4 hours.'
            );
        }

        if (!preg_match(
            '/^(?:0[8-9]|1[0-9]|2[0-1]):00$/',
            $startTime
        )) {

            throw new InvalidArgumentException(
                'Invalid start time: ' . $startTime
            );
        }

        $startHour = (int) substr($startTime, 0, 2);

        if ($startHour + $hours > 22) {

            throw new InvalidArgumentException(
                'Booking must end by 22:00.'
            );
        }

        $court = $this->courts[$courtId];

        $totalFee = 0.00;

        for ($hour = 0; $hour < $hours; $hour++) {

            $currentHour = $startHour + $hour;

            if ($currentHour >= 17) {

                $totalFee += $court['peakRate'];

            } else {

                $totalFee += $court['normalRate'];
            }
        }

        if ($hours >= 3) {
            $totalFee *= 0.90;
        }

        return round($totalFee, 2);
    }
}