<?php
require_once __DIR__ . '/../config.php';

function flash_message($type, $message) {
    $_SESSION['flash_messages'][$type][] = $message;
}

function display_flash_messages() {
    if (empty($_SESSION['flash_messages'])) {
        return;
    }
    foreach ($_SESSION['flash_messages'] as $type => $messages) {
        foreach ($messages as $message) {
            $color = $type === 'error' ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800';
            echo "<div class=\"mb-4 rounded-2xl px-4 py-3 $color shadow-sm\">" . htmlspecialchars($message) . "</div>";
        }
    }
    unset($_SESSION['flash_messages']);
}

function sanitize_text($value) {
    return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
}

function is_admin_logged_in() {
    return !empty($_SESSION['admin_id']);
}

function require_admin_login() {
    if (!is_admin_logged_in()) {
        header('Location: login.php');
        exit;
    }
}
