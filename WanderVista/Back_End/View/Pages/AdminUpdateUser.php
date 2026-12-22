<?php
require_once __DIR__ . '/../../Controller/AdminUpdateUserController.php';
require_once __DIR__ . '/AdminLayout.php';
adminHeader('ManageUser', $tabs, $type, false);
require __DIR__ . '/AdminUserForm.php';
adminFooter();
