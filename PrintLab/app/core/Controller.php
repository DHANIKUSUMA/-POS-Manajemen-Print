<?php

class Controller{
    protected $db;

    public function __construct()
    {
        $this->db = new Database;
    }

    public function view($view, $data = []){
        extract($data);
        require_once '../app/views/' . $view . '.php';
    }
    public function model($model){
        require_once '../app/models/' . $model . '.php';
        return new $model($this->db);
        }
        
    public function js($js, &$data){
        if (!isset($data['scripts'])) {
            $data['scripts'] = [];
        }
        $data['scripts'][] = $js;
    }
}