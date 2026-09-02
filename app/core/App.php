<?php
class App{
    protected $controller = 'Register';
    protected $method = 'index';
    protected $params = [];

    public function __construct()
    {
        $url = $this->parseURL() ?? [];
        $controllerPath = null;
        $controllersDir = __DIR__ . '/../controllers';

        // Helper untuk mencari controller / subdirektori secara fleksibel (case-insensitive di Linux/Vercel)
        $findMatch = function($base, $name, $isDir = false) {
            if (!is_dir($base)) return null;
            $items = scandir($base);
            foreach ($items as $item) {
                if ($item === '.' || $item === '..') continue;
                $target = $isDir ? $item : pathinfo($item, PATHINFO_FILENAME);
                if (strcasecmp($target, $name) === 0) {
                    return $isDir ? $item : $target;
                }
            }
            return null;
        };

        // Prioritas 1: Cek controller di subdirektori (e.g., /user/DashboardUser atau /admin/...)
        if (!empty($url[0]) && !empty($url[1])) {
            $dirMatch = $findMatch($controllersDir, $url[0], true);
            if ($dirMatch) {
                $ctrlMatch = $findMatch($controllersDir . '/' . $dirMatch, $url[1], false);
                if ($ctrlMatch && file_exists($controllersDir . '/' . $dirMatch . '/' . $ctrlMatch . '.php')) {
                    $this->controller = $ctrlMatch;
                    $controllerPath = $controllersDir . '/' . $dirMatch . '/' . $ctrlMatch . '.php';
                    unset($url[0], $url[1]);
                }
            }
        }

        // Prioritas 2: Cek controller di direktori utama (e.g., /Login, /Register)
        if (!$controllerPath && !empty($url[0])) {
            $ctrlMatch = $findMatch($controllersDir, $url[0], false);
            if ($ctrlMatch && file_exists($controllersDir . '/' . $ctrlMatch . '.php')) {
                $this->controller = $ctrlMatch;
                $controllerPath = $controllersDir . '/' . $ctrlMatch . '.php';
                unset($url[0]);
            }
        }

        // Prioritas 3: Default controller
        if (!$controllerPath) {
            $controllerPath = $controllersDir . '/' . $this->controller . '.php';
        }

        require_once $controllerPath;
        $this->controller = new $this->controller;
        
        // Atur ulang sisa URL untuk metode dan parameter
        $url = array_values($url);

        if(isset($url[0])){
            if(method_exists($this->controller, $url[0])){
                $this->method = $url[0];
                unset($url[0]);
            }
        }

        if(!empty($url)){ 
            $this->params = array_values($url);
        }   

        call_user_func_array([$this->controller, $this->method], $this->params);
    }

    public function parseURL(){
        if(isset($_GET['url'])){
            $url = rtrim($_GET['url'], '/');
            $url = filter_var($url, FILTER_SANITIZE_URL);
            $url = explode('/', $url);
            return $url;
        }
    }
}
