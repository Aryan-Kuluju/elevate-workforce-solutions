<?php
/**
 * Session Management Class
 */

class Session {
    
    public static function start() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }
    
    public static function set($key, $value) {
        self::start();
        $_SESSION[$key] = $value;
    }
    
    public static function get($key, $default = null) {
        self::start();
        return isset($_SESSION[$key]) ? $_SESSION[$key] :  $default;
    }
    
    public static function has($key) {
        self::start();
        return isset($_SESSION[$key]);
    }
    
    public static function delete($key) {
        self::start();
        if (isset($_SESSION[$key])) {
            unset($_SESSION[$key]);
        }
    }
    
    public static function destroy() {
        self::start();
        session_unset();
        session_destroy();
    }
    
    public static function flash($key, $value = null) {
        self::start();
        if ($value === null) {
            $value = self::get('flash_' . $key);
            self::delete('flash_' .  $key);
            return $value;
        }
        self::set('flash_' . $key, $value);
    }
    
    public static function setFlash($key, $value) {
        self::flash($key, $value);
    }
    
    public static function getFlash($key, $default = null) {
        $value = self::flash($key);
        return $value !== null ?  $value : $default;
    }
    
    public static function isLoggedIn() {
        return self::has('user_id');
    }
    
    public static function getUserId() {
        return self::get('user_id');
    }
    
    public static function getUserType() {
        return self:: get('user_type');
    }
    
    public static function getUsername() {
        return self::get('username');
    }
    
    public static function regenerate() {
        self::start();
        session_regenerate_id(true);
    }
}
?>