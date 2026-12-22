<?php
require_once __DIR__ . '/AdminAccess.php';
[$db,$tabs,$type,$adminId] = adminAccess();
$editing = true;
$original = accountTarget($db, $type, $_GET['edit'] ?? null, $adminId);
$token = accountToken('update', $type, $original['id']);
$listUrl = 'AdminManageUser.php?' . http_build_query([
    'type'=>$type, 'q'=>is_string($_GET['q'] ?? null) ? $_GET['q'] : '',
    'filter'=>is_string($_GET['filter'] ?? null) ? $_GET['filter'] : '',
    'page'=>(int)($_GET['page'] ?? 1)
]);
$notice = '';

require_once __DIR__ . '/AdminUserValidation.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || $errors) return;

try {
    $saved = $db->updateAccount($type, $original['id'], $data);
    $_SESSION['managed'] = $saved ? 'Updated account for ' . $data['username'] . '.' : 'Account no longer exists.';
    header('Location: ' . $listUrl, true, 303);
    exit;
} catch (Throwable $e) {
    $errors['form'] = $e->getCode() === 1062
        ? 'That username, email or unique ID is already registered for this account type.'
        : 'Account could not be saved. Check the database connection and tables.';
}
