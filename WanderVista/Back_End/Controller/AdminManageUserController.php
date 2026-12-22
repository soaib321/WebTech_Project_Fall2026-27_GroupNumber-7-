<?php
require_once __DIR__ . '/../Model/db.php';
session_start();

// Check the browser's form address before changing data.
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_SERVER['HTTP_ORIGIN'])) {
    $site = 'http://' . $_SERVER['HTTP_HOST'];
    if (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] == 'on') {
        $site = 'https://' . $_SERVER['HTTP_HOST'];
    }
    if ($_SERVER['HTTP_ORIGIN'] != $site) {
        exit('Please submit this form from WanderVista.');
    }
}

header('Cache-Control: no-store');

// Only a logged-in Super Admin can open this page.
$adminId = (int)($_SESSION['wandervista_admin_id'] ?? 0);
if (!$adminId) {
    header('Location: AdminLogin.php');
    exit;
}
$db = new AdminDatabase();
$authorized = $db->isSuperAdmin($adminId);
if (!$authorized) {
    unset($_SESSION['wandervista_admin_id'], $_SESSION['wandervista_admin_name'], $_SESSION['wandervista_admin_login_success']);
    session_regenerate_id(true);
    if ($_SERVER['REQUEST_METHOD'] == 'POST') exit('Please log in again.');
    header('Location: AdminLogin.php', true, 303);
    exit;
}
$tabs = ['tourists'=>'Tourist','tour_managers'=>'Tour Manager',
    'hotel_managers'=>'Hotel Manager','admins'=>'Admin'];
$type = $_GET['type'] ?? 'tourists';
if (!is_string($type) || !isset($tabs[$type])) {
    http_response_code(403);
    exit('This account type is unavailable for your role.');
}

function accountTarget($db, $type, $rawId, $adminId)
{
    $id = is_string($rawId) ? filter_var($rawId, FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]) : false;
    if (!$id || ($type === 'admins' && $id === $adminId)) {
        http_response_code(403);
        exit('You cannot manage this account.');
    }
    $account = $db->account($type, $id);
    if (!$account) {
        http_response_code(404);
        exit('Account no longer exists.');
    }
    return $account;
}

if (isset($_GET["document"])) {
    if ($type !== "tourists") { http_response_code(403); exit; }
    $tourist = accountTarget($db,$type,$_GET["document"],$adminId);
    $bytes = $db->document($tourist["id"]);
    if (!$bytes) { http_response_code(404); exit("Document unavailable."); }
    $mime = $tourist["document_type"];
    $ext = ["image/jpeg"=>"jpg","image/png"=>"png","application/pdf"=>"pdf"][$mime] ?? "bin";
    header("Content-Type: application/octet-stream");
    header("X-Content-Type-Options: nosniff");
    header("Content-Disposition: attachment; filename=travel-document." . $ext);
    echo $bytes;
    exit;
}
$search = is_string($_GET['q'] ?? null) ? trim($_GET['q']) : '';
$page = filter_var($_GET['page'] ?? 1, FILTER_VALIDATE_INT,
    ['options'=>['min_range'=>1,'max_range'=>100000000]]) ?: 1;
if ($type == 'admins') {
    $options = ['Super Admin','Tour Operations Admin','Hotel & Booking Admin'];
} else {
    $options = ['Pending','Active','Suspended'];
}
$filter = in_array($_GET['filter'] ?? '',$options,true) ? $_GET['filter'] : '';
// Keep the search when opening Edit, Review or Delete.
$query = 'type=' . $type . '&q=' . urlencode($search) . '&filter=' . urlencode($filter);
$listUrl = 'AdminManageUser.php?' . $query . '&page=' . $page;
$notice = $_SESSION['managed'] ?? '';
unset($_SESSION['managed']);
$error = '';
$rows = [];
$target = null;
$post = $_SERVER['REQUEST_METHOD'] === 'POST';
$review = isset($_GET['review']);
if ($review) {
    if ($type === 'admins' || isset($_GET['delete'])) {
        http_response_code(400);
        exit('Invalid status review.');
    }
    $target = accountTarget($db,$type,$_GET['review'],$adminId);
} elseif (isset($_GET['delete'])) {
    $target = accountTarget($db,$type,$_GET['delete'],$adminId);
}
if ($post) {
    $action = $_POST['action'] ?? '';
    if (!$target) exit('Select an account first.');
    if ($review) {
        if ($action != 'review') exit('Invalid action.');
        if (($_POST['previous'] ?? '') !== $target['status']) exit('Account changed. Please review it again.');
    } else {
        if ($action != 'delete') exit('Invalid action.');
    }
}
if ($post && $review) {
    $next = $_POST['status'] ?? '';
    if (!in_array($next,$options,true) || $next === $target['status']) {
        $error = 'Choose a different account status.';
    } else {
        $changed = $db->changeStatus($type,$target['id'],$target['status'],$next);
        $_SESSION['managed'] = $changed ? $target['username'].' is now '.$next.'.' : 'Account changed. Review it again.';
        header('Location: '.$listUrl,true,303);
        exit;
    }
} elseif ($post) {
    $removed = $db->deleteAccount($type,$target['id']);
    $_SESSION['managed'] = $removed ? 'Deleted account for ' . $target['username'] . '.' : 'Account already removed.';
    header('Location: ' . $listUrl, true, 303);
    exit;
}
if (!$target) {
    $rows = $db->accounts($type,$search,($page-1)*10,$filter);
    if (!$rows && $page > 1) {
        header('Location: AdminManageUser.php?' . $query);
        exit;
    }
}
