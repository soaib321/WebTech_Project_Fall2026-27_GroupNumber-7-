<?php
require_once __DIR__ . '/AdminAccess.php';
[$db,$tabs,$type,$adminId] = adminAccess();
$editing = false;
$original = [];
$token = accountToken('create', $type, 0);
$notice = $_SESSION['created'] ?? '';
unset($_SESSION['created']);

require_once __DIR__ . '/AdminUserValidation.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || $errors) return;

try {
    $db->insertAccount($type, $data);
    $_SESSION['created'] = $tabs[$type] . ' account created for ' . $data['username'] . '.';
    header('Location: AdminCreateUser.php?type=' . $type, true, 303);
    exit;
} catch (Throwable $e) {
    $errors['form'] = $e->getCode() === 1062
        ? 'That username, email or unique ID is already registered for this account type.'
        : 'Account could not be saved. Check the database connection and tables.';
}
