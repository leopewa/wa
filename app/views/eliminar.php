<?php

require_once __DIR__ . '/../controllers/UserControllers.php';

$userController = new UserControllers();

if (isset($_GET['id'])) {
    $userController->deleteUser($_GET['id']);
} else {
    echo "ID no proporcionado.";
}

?>

