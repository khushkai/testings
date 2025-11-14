<?php

header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
require_once 'controllers/userController.php';

$method = $_SERVER['REQUEST_METHOD'];
$userController = new UserController();

if ($method == 'GET') {
    if (isset($_GET['id'])) {
        $userController->getUser($_GET['id']);
    } else {
        $userController->getUsers();
    }
} elseif ($method == 'POST') {
    // Create user
    $userController->createUser();
} elseif ($method == 'PUT') {
    // Update user
    if (isset($_GET['id'])) {
        $userController->updateUser($_GET['id']);
    } else {
        echo json_encode(["message" => "User ID is required"]);
    }
} elseif ($method == 'DELETE') {
    // Delete user
    if (isset($_GET['id'])) {
        $userController->deleteUser($_GET['id']);
    } else {
        echo json_encode(["message" => "User ID is required"]);
    }
} else {
    echo json_encode(["message" => "Invalid request method"]);
}
?>
