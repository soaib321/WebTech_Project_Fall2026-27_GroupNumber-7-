<?php
require_once __DIR__ . '/../Model/db.php';

// Both account pages use the current database role, including after a role change.
function adminAccess()
{
    session_start();
    header('Cache-Control: no-store');
    $adminId = (int)($_SESSION['wandervista_admin']['id'] ?? 0);
    if (!$adminId) {
        header('Location: AdminLogin.php');
        exit;
    }
    try {
        $db = new AdminDatabase();
        $authorized = $db->isSuperAdmin($adminId);
    } catch (Throwable $e) {
        http_response_code(503);
        exit('Account service unavailable. Please try again.');
    }
    if (!$authorized) {
        unset($_SESSION['wandervista_admin'], $_SESSION['account_key'], $_SESSION['wandervista_admin_login_success']);
        session_regenerate_id(true);
        header('Location: AdminLogin.php', true, 303);
        exit;
    }
    $tabs = ['tourists'=>'Tourist','tour_managers'=>'Tour Manager',
        'hotel_managers'=>'Hotel Manager','admins'=>'Admin'];
    $type = $_GET['type'] ?? array_key_first($tabs);
    if (!is_string($type) || !isset($tabs[$type])) {
        http_response_code(403);
        exit('This account type is unavailable for your role.');
    }
    return [$db, $tabs, $type, $adminId];
}

function accountTarget($db, $type, $rawId, $adminId)
{
    $id = is_string($rawId) ? filter_var($rawId, FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]) : false;
    if (!$id || ($type === 'admins' && $id === $adminId)) {
        http_response_code(403);
        exit('You cannot manage this account.');
    }
    try {
        $account = $db->account($type, $id);
    } catch (Throwable $e) {
        http_response_code(503);
        exit('Could not load this account.');
    }
    if (!$account) {
        http_response_code(404);
        exit('Account no longer exists.');
    }
    return $account;
}

function accountToken($action, $type, $id)
{
    $_SESSION['account_key'] = $_SESSION['account_key'] ?? bin2hex(random_bytes(32));
    return hash_hmac('sha256', "$action/$type/$id", $_SESSION['account_key']);
}

