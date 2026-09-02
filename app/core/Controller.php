<?php

class Controller{
    protected $db;

    public function __construct()
    {
        $this->db = new Database;
    }

    public function view($view, $data = []){
        extract($data);
        $file = __DIR__ . '/../views/' . $view . '.php';

        // Fallback case-insensitive untuk sistem operasi Linux (seperti di Vercel)
        if (!file_exists($file)) {
            $parts = explode('/', $view);
            $current = __DIR__ . '/../views';
            $matchedAll = true;

            foreach ($parts as $part) {
                if (!is_dir($current)) {
                    $matchedAll = false;
                    break;
                }
                $entries = scandir($current);
                $found = false;
                foreach ($entries as $entry) {
                    if ($entry === '.' || $entry === '..') continue;
                    if (strcasecmp($entry, $part) === 0 || strcasecmp($entry, $part . '.php') === 0) {
                        $current .= '/' . $entry;
                        $found = true;
                        break;
                    }
                }
                if (!$found) {
                    $matchedAll = false;
                    break;
                }
            }

            if ($matchedAll && file_exists($current)) {
                $file = $current;
            }
        }

        require_once $file;
    }

    public function model($model){
        require_once __DIR__ . '/../models/' . $model . '.php';
        return new $model($this->db);
    }
        
    public function js($js, &$data){
        if (!isset($data['scripts'])) {
            $data['scripts'] = [];
        }
        $data['scripts'][] = $js;
    }
}