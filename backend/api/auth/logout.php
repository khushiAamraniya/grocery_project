<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../helpers/response.php';
require_once __DIR__ . '/../../helpers/validator.php';
require_once __DIR__ . '/../../models/Admin.php';
require_once __DIR__ . '/../../controllers/AuthController.php';

use Controllers\AuthController;

$controller = new AuthController();
if ($_SERVER['REQUEST_METHOD'] === 'POST' || $_SERVER['REQUEST_METHOD'] === 'GET') {
    $controller->logout();
} else {
    \Helpers\Response::error("Method not allowed", null, 405);
}
