<?php
define("DS", DIRECTORY_SEPARATOR);
define("ROOT_PATH", dirname(__DIR__) . DS);
define("APP", ROOT_PATH . 'APP' . DS);
define("CORE", APP . 'Core' . DS);
define("CONFIG", APP . 'config' . DS);
define("CONTROLLERS", APP . 'Controllers' . DS);
define("MODELS", APP . 'Models' . DS);
define("VIEWS", APP . 'Views' . DS);
define("LIBS", APP . 'Libs' . DS);
define("ASSETS", ROOT_PATH . 'public' . DS . 'assets' . DS);
define("UPLOADS", ROOT_PATH . 'public' . DS . 'uploads' . DS);
define("UPLOADS_URL", "/uploads/");
require_once CONFIG . 'config.php';
require_once CONFIG . 'helpers.php';
require_once LIBS . 'DB' . DS . 'MysqliDb.php';


if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// autoload all classes 
// Autoload directories
$modules = [
    ROOT_PATH,
    APP,
    CORE,
    VIEWS,
    CONTROLLERS,
    CONTROLLERS . 'website' . DS,
    CONTROLLERS . 'Admin' . DS,
    MODELS,
    CONFIG,
    LIBS,
    ASSETS,
    UPLOADS_URL
];

set_include_path(
    get_include_path() . PATH_SEPARATOR . implode(PATH_SEPARATOR, $modules)
);

spl_autoload_register('spl_autoload');




new App();
