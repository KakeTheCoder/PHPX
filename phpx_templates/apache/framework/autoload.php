<?php

spl_autoload_register(function ($class) {
    // Replace namespace separators with directory separators in the class name
    $class = str_replace('\\', DIRECTORY_SEPARATOR, $class);
    
    // Define the base directory for your classes (framework directory)
    $baseDir = __DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR;

    // Path to the class file
    $file = $baseDir . $class . '.php';

    // If the file exists, require it
    if (file_exists($file)) {
        require $file;
    }
});