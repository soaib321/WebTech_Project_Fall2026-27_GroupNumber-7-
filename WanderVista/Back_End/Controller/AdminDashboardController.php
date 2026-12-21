<?php
require_once __DIR__ . '/AdminManageUserController.php';
[$db,$tabs,$type,$adminId] = adminAccess();
$searchOnly = ($_GET['search'] ?? '') === '1';
$loginMessage = $_SESSION['wandervista_admin_login_success'] ?? '';
unset($_SESSION['wandervista_admin_login_success']);
if ($searchOnly) return;
try {
    $admin = $db->account('admins',$adminId);
    $counts = [];
    foreach ($tabs as $key=>$label) {
        $counts[$key] = $db->summary($key);
    }
} catch (Throwable $e) {
    http_response_code(503);
    exit('Could not load the account summary.');
}
