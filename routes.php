<?php
require_once 'functions.php';

function get_route($method, $path) {
    $path = parse_url($path, PHP_URL_PATH);

    if ($path === '/tasks') {
        return match($method) {
            'GET' => 'get_tasks',
            'POST' => 'add_task',
            default => null
        };
    }

    if (preg_match('#^/tasks/(\d+)$#', $path, $matches)) {
        $_GET['id'] = $matches[1];

        return match($method) {
            'GET' => 'get_task',
            'PUT' => 'update_task',
            'DELETE' => 'delete_task',
            default => null
        };
    }

    return null;
}