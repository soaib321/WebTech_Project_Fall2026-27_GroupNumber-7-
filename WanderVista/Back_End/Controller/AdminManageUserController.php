<?php
require_once __DIR__ . '/../Model/db.php';

// Both account pages use the current database role, including after a role change.
function adminAccess()
{
    session_start();
    $adminId = (int)($_SESSION['wandervista_admin']['id'] ?? 0);
    if (!$adminId) {
        header('Location: AdminLogin.php');
        exit;
    }
    try {
        $db = new AdminDatabase();
        $allowed = $db->allowedTypes($adminId);
    } catch (Throwable $e) {
        http_response_code(503);
        exit('Account service unavailable. Please try again.');
    }
    $tabs = array_intersect_key(['tourists'=>'Tourist','tour_managers'=>'Tour Manager',
        'hotel_managers'=>'Hotel Manager','admins'=>'Admin'], array_flip($allowed));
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

function manageUsers()
{
    [$db,$tabs,$type,$adminId] = adminAccess();
    $search = is_string($_GET['q'] ?? null) ? trim($_GET['q']) : '';
    $page = filter_var($_GET['page'] ?? 1, FILTER_VALIDATE_INT,
        ['options'=>['min_range'=>1,'max_range'=>100000000]]) ?: 1;
    $params = ['type'=>$type, 'q'=>$search, 'page'=>$page];
    $listUrl = 'AdminManageUser.php?' . http_build_query($params);
    $notice = $_SESSION['managed'] ?? '';
    unset($_SESSION['managed']);
    $error = '';
    $rows = [];
    $target = null;
    $token = '';
    $post = $_SERVER['REQUEST_METHOD'] === 'POST';
    if (isset($_GET['delete'])) {
        $target = accountTarget($db,$type,$_GET['delete'],$adminId);
        $token = accountToken('delete',$type,$target['id']);
    }
    if ($post && (!$target || !is_string($_POST['token'] ?? null)
        || !hash_equals($token,$_POST['token']) || ($_POST['action'] ?? '') !== 'delete')) {
        http_response_code(403);
        exit('Invalid deletion request.');
    }
    try {
        if ($post) {
            $removed = $db->deleteAccount($type,$target['id']);
            $_SESSION['managed'] = $removed ? 'Deleted account for ' . $target['username'] . '.' : 'Account already removed.';
            header('Location: ' . $listUrl, true, 303);
            exit;
        }
        if (!$target) {
            $rows = $db->accounts($type,$search,($page-1)*10);
            if (!$rows && $page > 1) {
                header('Location: AdminManageUser.php?' . http_build_query(['type'=>$type,'q'=>$search]));
                exit;
            }
        }
    } catch (Throwable $e) {
        $error = $post ? 'Could not delete this account. Check for linked records.' : 'Could not load accounts.';
    }
    return compact('tabs','type','adminId','search','page','params','listUrl','notice','error','rows','target','token');
}
