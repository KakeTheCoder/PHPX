<?php
/*this file is PHPX routing file*/
use Framework\Router\Router;

$router = new Router();

$router->route("GET","/hello", function () use ($router) {
    $router->serveFile("hello.php");
});


if (!$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI'])) {
    // Handle 404 Not Found
    http_response_code(404);
    echo "<center><b>404 Page Not Found</b></center><hr/><center>PHPX 1.0.0</center>";
}