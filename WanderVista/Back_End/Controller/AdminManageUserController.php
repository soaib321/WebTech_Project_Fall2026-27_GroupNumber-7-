<?php
require_once __DIR__ . '/AdminAccess.php';
[$db,$tabs,$type,$adminId] = adminAccess();
if (isset($_GET["document"])) {
    if ($type !== "tourists") { http_response_code(403); exit; }
    $tourist = accountTarget($db,$type,$_GET["document"],$adminId);
    $bytes = $db->document($tourist["id"]);
    if (!$bytes) { http_response_code(404); exit("Document unavailable."); }
    $mime = (new finfo(FILEINFO_MIME_TYPE))->buffer($bytes);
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
$options = $type === 'admins' ? ['Super Admin','Tour Operations Admin','Hotel & Booking Admin']
    : ['Pending','Active','Suspended'];
$filter = in_array($_GET['filter'] ?? '',$options,true) ? $_GET['filter'] : '';
$params = ['type'=>$type, 'filter'=>$filter, 'q'=>$search, 'page'=>$page];
$listUrl = 'AdminManageUser.php?' . http_build_query($params);
$notice = $_SESSION['managed'] ?? '';
unset($_SESSION['managed']);
$error = '';
$rows = [];
$target = null;
$token = '';
$post = $_SERVER['REQUEST_METHOD'] === 'POST';
$review = isset($_GET['review']);
if ($review) {
    if ($type === 'admins' || isset($_GET['delete'])) {
        http_response_code(400);
        exit('Invalid status review.');
    }
    $target = accountTarget($db,$type,$_GET['review'],$adminId);
    $token = accountToken('review-'.$target['status'],$type,$target['id']);
} elseif (isset($_GET['delete'])) {
    $target = accountTarget($db,$type,$_GET['delete'],$adminId);
    $token = accountToken('delete',$type,$target['id']);
}
if ($post && (!$target || !is_string($_POST['token'] ?? null)
    || !hash_equals($token,$_POST['token']) || ($_POST['action'] ?? '') !== ($review ? 'review' : 'delete'))) {
    http_response_code(403);
    exit('The request expired or the account changed. Return to Manage Users and try again.');
}
try {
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
            header('Location: AdminManageUser.php?' . http_build_query(['type'=>$type,'q'=>$search,'filter'=>$filter]));
            exit;
        }
    }
} catch (Throwable $e) {
    $error = $post ? 'Could not save this account change.' : 'Could not load accounts.';
}
