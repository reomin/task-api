<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

class Route
{

    private array $routes = [];

    /**
     * ルートを登録する
     */
    public function get(string $path, array $handler): void
    {
        $this->routes[] = [
            'method'  => 'GET',
            'path'    => $path,
            'handler' => $handler,
        ];
    }

    public function post(string $path, array $handler): void
    {
        $this->routes[] = [
            'method'  => 'POST',
            'path'    => $path,
            'handler' => $handler,
        ];
    }

    public function delete(string $path, array $handler): void
    {
        $this->routes[] = [
            'method'  => 'DELETE',
            'path'    => $path,
            'handler' => $handler,
        ];
    }

    public function patch(string $path, array $handler): void
    {
        $this->routes[] = [
            'method'  => 'PATCH',
            'path'    => $path,
            'handler' => $handler,
        ];
    }

    /**
     * リクエストを解析し、マッチするハンドラーを実行する
     */
    public function dispatch(string $path, string $method): void
    {
        $inputPath = explode("/", $path);
        foreach ($this->routes as $key => $value) {
            $routePath = explode("/", $value["path"]);
            if (count($inputPath) !== count($routePath)) {
                continue;
            }

            if (($value["method"] === $method) && ($routePath === $inputPath)) {
                $class = new $value["handler"][0]();
                call_user_func([$class, $value["handler"][1]]);
                return;
            } elseif (($value["method"] === $method) && ($inputPath[1] === $routePath[1]) && (isset($inputPath[2]) && $routePath[2] === ":id")) {
                $class = new $value["handler"][0]();
                if (is_numeric($inputPath[2])) {
                    call_user_func([$class, $value["handler"][1]], (int)$inputPath[2]);
                    return;
                }
            }
        }

        errorOutput(404, 'Not Found');
    }

    /**
     * レスポンスをJSONとして出力する共通メソッド
     */
}
