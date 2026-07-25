<?php
class App{
    protected $controller = 'Register';
    protected $method = 'index';
    protected $params = [];

    public function __construct()
    {
        $url = $this->parseURL() ?? [];

        // Prioritas 1: Cek controller di subdirektori (e.g., /user/DashboardUser)
        if (!empty($url[0]) && !empty($url[1]) && file_exists('../app/controllers/' . $url[0] . '/' . $url[1] . '.php')) {
            $this->controller = $url[1];
            $controllerPath = '../app/controllers/' . $url[0] . '/' . $this->controller . '.php';
            unset($url[0], $url[1]);
        } 
        // Prioritas 2: Cek controller di direktori utama (e.g., /Login)
        else if (!empty($url[0]) && file_exists('../app/controllers/' . $url[0] . '.php')) {
            $this->controller = $url[0];
            $controllerPath = '../app/controllers/' . $this->controller . '.php';
            unset($url[0]);
        } 
        // Prioritas 3: Jika tidak ada URL, gunakan controller default
        else {
            $controllerPath = '../app/controllers/' . $this->controller . '.php';
        }

        require_once $controllerPath;
        $this->controller = new $this->controller;
        
        // Atur ulang sisa URL untuk metode dan parameter
        $url = array_values($url);

        if(isset($url[0])){ // Cek indeks ke-0 setelah diatur ulang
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
