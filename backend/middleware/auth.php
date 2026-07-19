<?php
/**
 * Authentication Middleware
 * Grocery Store Management System
 */

namespace Middleware;

use Helpers\Response;

class Auth {
    public static function check(): void {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['admin_id'])) {
            Response::error("Unauthorized access. Please login.", null, 401);
        }
    }

    public static function getAdminId(): ?int {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        return $_SESSION['admin_id'] ?? null;
    }
}
