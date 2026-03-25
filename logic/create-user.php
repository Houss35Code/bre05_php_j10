<?php
require_once '../managers/UserManager.class.php';

$manager = new UserManager();

$user = new User(
    $_POST['username'],
    $_POST['email'],
    $_POST['password'],
    $_POST['role']
);

$manager->saveUser($user);

header('Location: ../index.php');
exit();


