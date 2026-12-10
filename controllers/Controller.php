<?php
/**
 * Contrôleur de base : affichage des vues, redirections, messages flash
 */
abstract class Controller
{
    protected function render(string $vue, array $donnees = [], string $page = ''): void
    {
        extract($donnees);
        $pageActive = $page;
        require __DIR__ . '/../views/layout/header.php';
        require __DIR__ . '/../views/' . $vue . '.php';
        require __DIR__ . '/../views/layout/footer.php';
    }

    protected function redirect(string $c, string $a = 'index', array $params = []): void
    {
        $url = 'index.php?c=' . $c . '&a=' . $a;
        foreach ($params as $k => $v) {
            $url .= '&' . urlencode($k) . '=' . urlencode((string) $v);
        }
        header('Location: ' . $url);
        exit;
    }

    protected function flash(string $type, string $message): void
    {
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
    }

    protected function isPost(): bool
    {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }

    protected function champ(string $nom): string
    {
        return trim((string) ($_POST[$nom] ?? ''));
    }
}
