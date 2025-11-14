<?php require_once('db.php');

require_once 'models/userModel.php';

class UserController {

    private $userModel;

    public function __construct() {
        $this->userModel = new User();
    }

    // Get all users
    public function getUsers() {
        $stmt = $this->userModel->getUsers();
        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode($users);
    }

    // Get a user by ID
    public function getUser($id) {
        $stmt = $this->userModel->getUser($id);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        echo json_encode($user);
    }

    // Create a new user
    public function createUser() {
        $data = json_decode(file_get_contents("php://input"), true);

        if (!isset($data['name']) || !isset($data['email'])) {
            echo json_encode(["message" => "Missing required fields"]);
            return;
        }

        $name = $data['name'];
        $email = $data['email'];

        $result = $this->userModel->createUser($name, $email);
        if ($result) {
            echo json_encode(["message" => "User created successfully"]);
        } else {
            echo json_encode(["message" => "Failed to create user"]);
        }
    }

    // Update a user
    public function updateUser($id) {
        $data = json_decode(file_get_contents("php://input"), true);

        if (!isset($data['name']) || !isset($data['email'])) {
            echo json_encode(["message" => "Missing required fields"]);
            return;
        }

        $name = $data['name'];
        $email = $data['email'];

        $result = $this->userModel->updateUser($id, $name, $email);
        if ($result) {
            echo json_encode(["message" => "User updated successfully"]);
        } else {
            echo json_encode(["message" => "Failed to update user"]);
        }
    }

    // Delete a user
    public function deleteUser($id) {
        $result = $this->userModel->deleteUser($id);
        if ($result) {
            echo json_encode(["message" => "User deleted successfully"]);
        } else {
            echo json_encode(["message" => "Failed to delete user"]);
        }
    }
}
?>
