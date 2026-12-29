<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../data/dbConnection.php';

class TaskController
{
    public function index(): void
    {
        $db = new dbConnection();
        $tasks = $db->getAllTasks();

        http_response_code(200);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($tasks, JSON_UNESCAPED_UNICODE);
        exit;
    }

    //POST   /tasks タスク作成（bodyからtitleを受け取る）
    public function store(): void
    {
        $httpBody = file_get_contents('php://input');
        $data = json_decode($httpBody, true);

        if (array_key_exists('name', $data)) {
            $name = $data['name'];
        } else {
            errorOutput(400, "リクエストボディにnameが含まれていません");
        }

        $db = new dbConnection();
        $db->AddTask($name);
    }

    ///GET /tasks/:id タスク詳細を取得
    public function show(int $id): void
    {
        $db = new dbConnection();
        $task = $db->getTaskById($id);

        http_response_code(200);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($task, JSON_UNESCAPED_UNICODE);
        exit;
    }

    //Patch
    public function patch(int $id): void
    {
        $httpBody = file_get_contents('php://input');
        $data = json_decode($httpBody, true);

        if (array_key_exists('name', $data) && array_key_exists('status', $data)) {
            $name = $data['name'];
            $status = $data['status'];
        } elseif (array_key_exists('name', $data)) {
            $name = $data['name'];
            $status = "";
        } elseif (array_key_exists('status', $data)) {
            $status = $data['status'];
            $name = "";
        } else {
            errorOutput(400, "リクエストボディにnameもしくはstatusが含まれていません");
        }

        $db = new dbConnection();
        $result = $db->EditTaskById($id, $name, $status);

        http_response_code(200);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($result, JSON_UNESCAPED_UNICODE);
        exit;
    }

    //Delete
    public function delete(int $id): void
    {
        $db = new dbConnection();
        $result = $db->deleteTaskById($id);

        http_response_code(204);
        header('Content-Type: application/json; charset=utf-8');
        exit;
    }


    //dummy用のcurl
    //curl -X POST localhost:8000/tasks -H "Content-Type: application/json" -d '{"name":"test","status":"todo"}'
}
