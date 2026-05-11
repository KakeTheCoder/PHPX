<?php
/*
Framework\Session
*/
namespace Framework\Session;
class Session{
    public function __construct() {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
    }
    public function createSession(array $keys, array $values){
        if (count($keys) !== count($values)) {
            throw new \Exception("The number of keys and values must match.");
        }
        foreach ($keys as $index => $key) {
            $_SESSION[$key] = $values[$index];
        }
    }
    public function getSession($key){
        return $_SESSION[$key] ?? null;
    }
    public function destroySession($key){
        if($key == 'all'){
            session_unset();
            session_destroy();
        }
        else if(isset($_SESSION[$key])) {
            unset($_SESSION[$key]);
        }
    }
}

