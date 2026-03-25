<?php
require_once '../managers/UserManager.class.php';

$manager = new UserManager();

$user = new User('', '', '');
$user->setId((int) $_GET['id']);

$manager->deleteUser($user);

header('Location: ../index.php');
exit();


