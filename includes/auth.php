<?php
/*
 * Full Name: [Khirthika Selvam]
 * Student Reg. Number: [18DIT24F1008]
 * Class: [DIT6C]
 * Track & Group: [Software (SW4_G3) ]
 * Course: DFP40443 - Full Stack Web Development
 * Assessment: Practical Work 1
 * Academic Session: Session II : 2026/2027
 */

require_once __DIR__ . '/config.php';

// Prevent access without login
if (!isset($_SESSION['user'])) {

    redirectTo('login.php');
}

// Check inactivity time
$lastActivity = (int) (
    $_SESSION['lastActivity'] ?? time()
);

if (time() - $lastActivity >= 600) {

    $_SESSION = [];

    session_regenerate_id(true);

    redirectTo('login.php?status=timeout');
}

// Update last activity
$_SESSION['lastActivity'] = time();