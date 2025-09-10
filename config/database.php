<?php
class Database {
    private static $host = "localhost";
    private static $db   = "sisho";   // 👉 cambia por el nombre real de tu BD
    private static $user = "root";    // 👉 cambia si tu usuario no es root
    private static $pass = "";        // 👉 coloca tu contraseña de MySQL si tienes
    private static $pdo  = null;

    public static function connect() {
        if (self::$pdo === null) {
            try {
                self::$pdo = new PDO(
                    "mysql:host=" . self::$host . ";dbname=" . self::$db,
                    self::$user,
                    self::$pass
                );
                self::$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                self::$pdo->exec("SET NAMES utf8mb4");
            } catch (PDOException $e) {
                die("Error de conexión: " . $e->getMessage());
            }
        }
        return self::$pdo;
    }
}
