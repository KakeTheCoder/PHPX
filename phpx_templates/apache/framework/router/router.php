<?php
/*
Framework\Router
*/
namespace Framework\Router;
use Framework\Compiler\Compiler;
use Framework\Error\Errors;
class Router{
    private $routes = [];
    private $errors;
    private $compiler;

    public function __construct() {
        $this->errors = new Errors();
        $this->compiler = new Compiler();
        $this->route("GET","/static/{filePath}", function ($filePath) {
            $this->serveStaticFile($filePath);
        });
    }

    public function route($method, $path, $callback) {
        $this->routes[] = [
            'method' => $method,
            'path' => $path,
            'callback' => $callback
        ];
    }

    public function dispatch($method, $uri) {
        foreach ($this->routes as $route) {
            if ($route['method'] === $method && $this->matchRoute($route['path'], $uri)) {
                $params = $this->extractParams($route['path'], $uri);
                call_user_func($route['callback'], ...$params);
                return true;
            }
        }
        return false;
    }
    private function matchRoute($routePath, $uri) {
        $pattern = preg_replace('/\{([a-zA-Z]+)\}/', '([a-zA-Z0-9_\.\-\/]+)', $routePath);
        return preg_match('#^' . $pattern . '$#', $uri);
    }

    private function extractParams($routePath, $uri) {
        $params = [];
        preg_match_all('/\{([a-zA-Z]+)\}/', $routePath, $matches);
        if (!empty($matches[1])) {
            $pattern = preg_quote($routePath, '#');
            foreach ($matches[1] as $paramName) {
                $pattern = str_replace('\{' . $paramName . '\}', '([a-zA-Z0-9_\.\-\/]+)', $pattern);
            }
            $pattern = '#^' . $pattern . '$#';
            if (preg_match($pattern, $uri, $matches)) {
                array_shift($matches);
                $params = $matches;
            }
        }
        return $params;
    }
    public function serveText($text) {
        echo $text;
    }
    public function serveFile($filePath, $params = []) {
        $path = PAGES_DIR . $filePath;
        #$queryString = http_build_query($params);
        $url = $path;
        if($params){
        $_GET = array_merge($_GET, $params);
        }
        ob_start();
        include $url;
        $content = ob_get_clean();
        $content = $this->compiler->compileTags($content);
        echo $content;
        return $content;
    }
    public function serveStaticFile($filePath) {
        $path = STATIC_DIR . '/' . $filePath;
        if (file_exists($path)) {
            $extension = pathinfo($path, PATHINFO_EXTENSION);
            $mimeType = $this->getMimeType($extension);
            header('Content-Type: ' . $mimeType);
            readfile($path);
        } else {
            echo $this->errors->throwError("File Not Found: " . $filePath);
        }
    }
    private function getMimeType($extension) {
        switch ($extension) {
            case 'css':
                return 'text/css';
            case 'js':
                return 'application/javascript';
            default:
                return false;
        }
    }
}