<?php
function get_json_input() {
    return json_decode(file_get_contents("php://input"), true);
}
function get_tasks() {
    $conn = Database::pdo();

    $stmt = $conn->query("SELECT * FROM tasks");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}

function get_task() {
    $conn = Database::pdo();
    $id = $_GET['id'];

    $stmt = $conn->prepare("SELECT * FROM tasks WHERE id = ?");
    $stmt->execute([$id]);

    $task = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($task) {
        echo json_encode($task);
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'Задача не найдена']);
    }
}

function add_task() {
    $conn = Database::pdo();
    $data = get_json_input();

    if (empty($data['title']) || empty($data['description'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Поля title и description обязательны для заполнения']);
        return;
    }

    $stmt = $conn->prepare(
        "INSERT INTO tasks (title, description, status) VALUES (?, ?, ?)"
    );

    $stmt->execute([
        $data['title'],
        $data['description'] ?? '',
        $data['status'] ?? 'pending'
    ]);

    echo json_encode(['message' => 'Задача создана']);
}

function update_task() {
    $conn = Database::pdo();
    $id = $_GET['id'];
    $data = get_json_input();

    if (empty($data['title'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Поле title обязательно для заполнения']);
        return;
    }

    $stmt = $conn->prepare(
        "UPDATE tasks SET title = ?, description = ?, status = ? WHERE id = ?"
    );

    $stmt->execute([
        $data['title'],
        $data['description'] ?? '',
        $data['status'] ?? 'pending',
        $id
    ]);

    echo json_encode(['message' => 'Задача обновлена']);
}

function delete_task() {
    $conn = Database::pdo();
    $id = $_GET['id'];

    $stmt = $conn->prepare("DELETE FROM tasks WHERE id = ?");
    $stmt->execute([$id]);

    echo json_encode(['message' => 'Задача удалена']);
}