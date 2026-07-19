<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../helpers/response.php';
require_once __DIR__ . '/../../controllers/DashboardController.php';

use Controllers\DashboardController;

$controller = new DashboardController();
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $controller->index();
} else {
    \Helpers\Response::error("Method not allowed", null, 405);
}
