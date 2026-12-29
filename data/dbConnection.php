<?php

declare(strict_types=1);

class dbConnection
{

    private PDO $pdo;

    public function __construct()
    {
        $dbPath = __DIR__ . "/database.sqlite";
        $this->pdo = new PDO("sqlite:" . $dbPath, null, null, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);

        $this->initializeSchema();
    }

    //DBが存在するかを確認して、存在すればそのDBを使う。存在しなければ作成する」
    private function initializeSchema(): void
    {
        $sql = "
        CREATE TABLE IF NOT EXISTS tasks (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL,
            status TEXT NOT NULL,
            created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
        )";

        $this->pdo->exec($sql);
    }


    public function getAllTasks(): array
    {
        //$this->createDummyRecord();
        try {
            $sql = "SELECT * FROM tasks;";
            $stmt = $this->pdo->query($sql);
            $tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);

            return $tasks;
        } catch (PDOException $e) {
            http_response_code(400);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode($e->getMessage(), JSON_UNESCAPED_UNICODE);
            exit;
        }
    }

    public function getTaskById(int $id): array
    {

        //$this->createDummyRecord();
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM tasks WHERE id = :id");
            $stmt->execute(["id" => $id]);
            $task = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($task === false) {
                http_response_code(404);
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode("入力されたIDのレコードが存在しません", JSON_UNESCAPED_UNICODE);
                exit;
            }

            return $task;
        } catch (PDOException $e) {
            http_response_code(400);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode($e->getMessage(), JSON_UNESCAPED_UNICODE);
            exit;
        }
    }

    public function deleteTaskById(int $id): int
    {

        //$this->createDummyRecord();
        try {
            $stmt = $this->pdo->prepare("DELETE FROM tasks WHERE id = :id");
            $stmt->execute(["id" => $id]);
            $result = $stmt->rowCount();

            if ($result === 0) {
                http_response_code(404);
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode("入力されたIDのレコードが存在しません", JSON_UNESCAPED_UNICODE);
                exit;
            }

            return $result;
        } catch (PDOException $e) {
            http_response_code(400);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode($e->getMessage(), JSON_UNESCAPED_UNICODE);
            exit;
        }
    }

    public function EditTaskById(int $id, string $name, string $status): array
    {

        //$this->createDummyRecord();
        try {
            if ($name === "") {
                $stmt = $this->pdo->prepare("UPDATE tasks SET status = :status WHERE id = :id");
                $stmt->execute(["id" => $id, "status" => $status]);
            } elseif ($status === "") {
                $stmt = $this->pdo->prepare("UPDATE tasks SET name = :name WHERE id = :id");
                $stmt->execute(["id" => $id, "name" => $name]);
            } else {
                $stmt = $this->pdo->prepare("UPDATE tasks SET name = :name, status = :status WHERE id = :id");
                $stmt->execute(["id" => $id, "name" => $name, "status" => $status]);
            }

            $selectStmt = $this->pdo->prepare("SELECT * FROM tasks WHERE id = :id");
            $selectStmt->execute(["id" => $id]);
            $task = $selectStmt->fetch(PDO::FETCH_ASSOC);

            if ($task === false) {
                http_response_code(404);
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode("入力されたIDのレコードが存在しません", JSON_UNESCAPED_UNICODE);
                exit;
            }

            return $task;
        } catch (PDOException $e) {
            http_response_code(400);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode($e->getMessage(), JSON_UNESCAPED_UNICODE);
            exit;
        }
    }

    public function AddTask(string $name): void
    {
        //$this->createDummyRecord();

        try {
            $stmt = $this->pdo->prepare('INSERT INTO tasks (name, status) VALUES (:name, "todo")');
            $stmt->execute(["name" => $name]);
        } catch (PDOException $e) {
            http_response_code(400);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode($e->getMessage(), JSON_UNESCAPED_UNICODE);
            exit;
        }

        http_response_code(201);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode("成功", JSON_UNESCAPED_UNICODE);
        exit;
    }

    public function createDummyRecord()
    {
        $this->pdo->exec('INSERT INTO tasks (name, status) VALUES ("hoge", "done")');
    }
}
