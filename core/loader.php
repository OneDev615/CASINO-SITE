<?php
define("mortalsoft", "");

spl_autoload_register(function ($className) {
    $classPath = dirname(__DIR__) . '/core/classes/' . $className . '.class.php';
    
    if (file_exists($classPath)) {
        require_once($classPath);
    }
});?>
