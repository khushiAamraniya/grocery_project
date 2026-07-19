<?php
/**
 * Request Input Validator Helper
 * Grocery Store Management System
 */

namespace Helpers;

class Validator {
    /**
     * Sanitize string input
     */
    public static function sanitize(string $data): string {
        return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
    }

    /**
     * Get JSON input body as associative array
     */
    public static function getJsonInput(): array {
        $raw = file_get_contents('php://input');
        if (empty($raw)) {
            return $_POST;
        }
        $data = json_decode($raw, true);
        return is_array($data) ? $data : $_POST;
    }

    /**
     * Validate required fields in input array
     */
    public static function validateRequired(array $input, array $requiredFields): array {
        $errors = [];
        foreach ($requiredFields as $field) {
            if (!isset($input[$field]) || trim((string)$input[$field]) === '') {
                $errors[$field] = ucfirst(str_replace('_', ' ', $field)) . " is required.";
            }
        }
        return $errors;
    }
}
