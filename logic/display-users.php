<?php
require_once 'managers/UserManager.class.php';

$manager = new UserManager();
$manager->loadUsers();
$users = $manager->getUsers();
