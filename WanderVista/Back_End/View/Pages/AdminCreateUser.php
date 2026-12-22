<?php
require_once __DIR__ . '/../../Controller/AdminCreateUserController.php';
require_once __DIR__ . '/AdminLayout.php';
adminHeader('CreateUser', $tabs, $type, true);
require __DIR__ . '/AdminUserForm.php';
adminFooter();
