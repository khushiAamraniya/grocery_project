<?php
/**
 * Auth Controller
 * Grocery Store Management System
 */

namespace Controllers;

use Config\Database;
use Models\Admin;
use Helpers\Response;
use Helpers\Validator;

class AuthController {
    private Admin $adminModel;

    public function __construct() {
        $db = (new Database())->getConnection();
        $this->adminModel = new Admin($db);
    }

    public function login(): void {
        $input = Validator::getJsonInput();
        $errors = Validator::validateRequired($input, ['username', 'password']);

        if (!empty($errors)) {
            Response::error("Validation failed", $errors, 422);
        }

        $username = Validator::sanitize($input['username']);
        $password = $input['password'];

        $user = $this->adminModel->findByEmailOrUsername($username);

        if (!$user || !password_verify($password, $user['password_hash'])) {
            Response::error("Invalid username or password.", null, 401);
        }

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $_SESSION['admin_id'] = $user['id'];
        $_SESSION['admin_name'] = $user['full_name'];
        $_SESSION['admin_role'] = $user['role'];

        Response::success("Login successful", [
            "user" => [
                "id" => $user['id'],
                "full_name" => $user['full_name'],
                "username" => $user['username'],
                "email" => $user['email'],
                "role" => $user['role']
            ]
        ]);
    }

    public function logout(): void {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        session_unset();
        session_destroy();

        Response::success("Logout successful");
    }

    public function me(): void {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['admin_id'])) {
            Response::error("Not authenticated", null, 401);
        }

        $user = $this->adminModel->findById((int)$_SESSION['admin_id']);

        if (!$user) {
            Response::error("User not found", null, 404);
        }

        Response::success("User profile fetched", ["user" => $user]);
    }
}
