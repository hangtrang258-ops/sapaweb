<?php
class BaseController
{
    protected array $config;

    public function __construct()
    {
        $this->config = require __DIR__ . '/../../config/config.php';
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    protected function getBaseUrl(): string
    {
        $configured = $this->config['base_url'] ?? '';
        if (!empty($configured) && $configured !== 'auto') {
            return rtrim($configured, '/');
        }

        $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
        $base = str_replace('\\', '/', dirname($scriptName));
        if ($base === '/' || $base === '\\') {
            return '';
        }
        return rtrim($base, '/');
    }

    protected function view(string $view, array $data = []): void
    {
        extract($data);
        $baseUrl = $this->getBaseUrl();
        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/' . $view . '.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }

    protected function redirect(string $path): void
    {
        header('Location: ' . $this->getBaseUrl() . '/index.php?' . ltrim($path, '?'));
        exit;
    }

    protected function isLoggedIn(): bool
    {
        return isset($_SESSION['user']);
    }

    protected function requireLogin(): void
    {
        if (!$this->isLoggedIn()) {
            $_SESSION['error'] = 'Bạn cần đăng nhập để sử dụng chức năng này.';
            $this->redirect('controller=auth&action=login');
        }
    }
}
