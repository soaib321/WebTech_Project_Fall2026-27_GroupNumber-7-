<?php
require_once __DIR__ . '/AdminAccess.php';
[$db,$tabs,$type,$adminId] = adminAccess();
$loginMessage = $_SESSION['wandervista_admin_login_success'] ?? '';
unset($_SESSION['wandervista_admin_login_success']);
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
