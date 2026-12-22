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

date_default_timezone_set('Asia/Kuala_Lumpur');

if (session_status() === PHP_SESSION_NONE) {

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => !empty($_SERVER['HTTPS'])
            && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax'
    ]);

    session_start();
}

$courts = require __DIR__ . '/../data/courts.php';

// Prevent XSS attacks
function escapeHtml(string $text): string
{
    return htmlspecialchars(
        $text,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}

// Write errors into app.log
function writeAppError(Throwable $error): void
{
    $logMessage =
        '[' . date('Y-m-d H:i:s') . '] ERROR: ' .
        $error->getMessage() . PHP_EOL;

    error_log(
        $logMessage,
        3,
        __DIR__ . '/../logs/app.log'
    );
}

// Redirect users
function redirectTo(string $path): void
{
    header('Location: ' . $path);
    exit;
}