<?php

class App
{
    protected $controller;
    protected $action = 'index';
    protected $params = [];

    protected $area = 'website';

    public function __construct()
    {
        $this->detectArea();
        $this->prepareURL();
        $this->render();
    }

    private function detectArea()
    {
        $host = strtolower($_SERVER['HTTP_HOST'] ?? '');

        // إزالة رقم المنفذ إن وجد
        $host = explode(':', $host)[0];

        if ($host === 'admin.local') {
            $this->area = 'admin';
        } else {
            $this->area = 'website';
        }
    }

    private function prepareURL()
    {
        // تحديد الكنترولر الافتراضي حسب الدومين
        if ($this->area === 'admin') {
            $this->controller = 'DashboardController';
        } else {
            $this->controller = 'HomeController';
        }

        $this->action = 'index';
        $this->params = [];

        $url = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $url = trim($url, '/');

        if (!empty($url)) {
            $url = explode('/', $url);
            $url = array_values(array_filter($url, 'strlen'));

            if ($this->area === 'admin' && isset($url[0]) && strtolower($url[0]) === 'admin') {
                array_shift($url);
            }

            if (isset($url[0])) {
                $this->controller = ucfirst($url[0]) . 'Controller';
            }

            if (isset($url[1])) {
                $this->action = $url[1];
            }

            unset($url[0], $url[1]);

            $this->params = array_values($url);
        }
    }

    private function render()
    {
        $controllerPath = CONTROLLERS
            . $this->area
            . DS
            . $this->controller
            . '.php';

        if (!file_exists($controllerPath)) {
            http_response_code(404);
            echo "Controller not found: " . $this->controller;
            return;
        }

        require_once $controllerPath;

        if (!class_exists($this->controller)) {
            http_response_code(404);
            echo "Controller class not found";
            return;
        }

        $controller = new $this->controller;

        if (!method_exists($controller, $this->action)) {
            http_response_code(404);
            echo "Method not found: " . $this->action;
            return;
        }

        call_user_func_array(
            [$controller, $this->action],
            $this->params
        );
    }
}
