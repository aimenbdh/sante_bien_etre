<?php
/**
 * Connexion PDO à MySQL (XAMPP) – Singleton
 */
class Database
{
    private static string $host = 'localhost';
    private static string $dbName = 'sante_bien_etre';
    private static string $user = 'root';   // utilisateur par défaut de XAMPP
    private static string $pass = '';       // mot de passe vide par défaut
    private static ?PDO $pdo = null;

    public static function getConnection(): PDO
    {
        if (self::$pdo === null) {
            try {
                self::$pdo = new PDO(
                    'mysql:host=' . self::$host . ';dbname=' . self::$dbName . ';charset=utf8mb4',
                    self::$user,
                    self::$pass,
                    [
                        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    ]
                );
            } catch (PDOException $e) {
                die('<p style="font-family:sans-serif;color:#b00020">Erreur de connexion à la base : '
                    . htmlspecialchars($e->getMessage())
                    . '<br>Vérifiez que MySQL est démarré dans XAMPP et que la base <b>sante_bien_etre</b> est importée.</p>');
            }
        }
        return self::$pdo;
    }
}
