<?php
/**
 * Category Controller
 * Grocery Store Management System
 */

namespace Controllers;

use Config\Database;
use Models\Category;
use Helpers\Response;
use Helpers\Validator;

class CategoryController {
    private Category $categoryModel;

    public function __construct() {
        $db = (new Database())->getConnection();
        $this->categoryModel = new Category($db);
    }

    public function index(): void {
        $search = isset($_GET['search']) ? Validator::sanitize($_GET['search']) : '';
        $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
        $limit = isset($_GET['limit']) ? max(1, min(100, (int)$_GET['limit'])) : 10;
        $offset = ($page - 1) * $limit;

        $categories = $this->categoryModel->getAll($search, $limit, $offset);
        $total = $this->categoryModel->countAll($search);

        Response::success("Categories retrieved successfully", [
            'categories' => $categories,
            'pagination' => [
                'total' => $total,
                'page' => $page,
                'limit' => $limit,
                'pages' => ceil($total / $limit)
            ]
        ]);
    }

    public function show(int $id): void {
        $category = $this->categoryModel->getById($id);
        if (!$category) {
            Response::error("Category not found", null, 404);
        }
        Response::success("Category details retrieved", ['category' => $category]);
    }

    public function store(): void {
        $input = Validator::getJsonInput();
        $errors = Validator::validateRequired($input, ['category_code', 'name']);

        if (!empty($errors)) {
            Response::error("Validation failed", $errors, 422);
        }

        $id = $this->categoryModel->create([
            'category_code' => Validator::sanitize($input['category_code']),
            'name' => Validator::sanitize($input['name']),
            'description' => isset($input['description']) ? Validator::sanitize($input['description']) : null,
            'tag' => isset($input['tag']) ? Validator::sanitize($input['tag']) : 'ORGANIC',
            'icon' => isset($input['icon']) ? Validator::sanitize($input['icon']) : '🍎',
            'stock_percent' => isset($input['stock_percent']) ? (int)$input['stock_percent'] : 100,
            'status' => isset($input['status']) ? Validator::sanitize($input['status']) : 'Active'
        ]);

        Response::success("Category created successfully", ['id' => $id], 201);
    }

    public function update(int $id): void {
        $existing = $this->categoryModel->getById($id);
        if (!$existing) {
            Response::error("Category not found", null, 404);
        }

        $input = Validator::getJsonInput();
        $errors = Validator::validateRequired($input, ['category_code', 'name']);

        if (!empty($errors)) {
            Response::error("Validation failed", $errors, 422);
        }

        $updated = $this->categoryModel->update($id, [
            'category_code' => Validator::sanitize($input['category_code']),
            'name' => Validator::sanitize($input['name']),
            'description' => isset($input['description']) ? Validator::sanitize($input['description']) : null,
            'tag' => isset($input['tag']) ? Validator::sanitize($input['tag']) : 'ORGANIC',
            'icon' => isset($input['icon']) ? Validator::sanitize($input['icon']) : '🍎',
            'stock_percent' => isset($input['stock_percent']) ? (int)$input['stock_percent'] : 100,
            'status' => isset($input['status']) ? Validator::sanitize($input['status']) : 'Active'
        ]);

        if ($updated) {
            Response::success("Category updated successfully");
        } else {
            Response::error("Failed to update category", null, 500);
        }
    }

    public function destroy(int $id): void {
        $existing = $this->categoryModel->getById($id);
        if (!$existing) {
            Response::error("Category not found", null, 404);
        }

        if ($this->categoryModel->delete($id)) {
            Response::success("Category deleted successfully");
        } else {
            Response::error("Failed to delete category", null, 500);
        }
    }
}
