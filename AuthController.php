<?php
require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/User.php';

class AuthController extends BaseController
{
    public function login(): void
    {
        $this->view('auth/login');
    }

    public function register(): void
    {
        $this->view('auth/register');
    }

    public function doLogin(): void
    {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        $userModel = new User();
        $user = $userModel->findByEmail($email);

        if (!$user || !password_verify($password, $user['password'])) {
            $_SESSION['error'] = 'Email hoặc mật khẩu không đúng.';
            $this->redirect('controller=auth&action=login');
        }

        $_SESSION['user'] = [
            'id' => $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
        ];

        $_SESSION['success'] = 'Đăng nhập thành công.';
        $this->redirect('controller=home&action=index');
    }

    public function doRegister(): void
    {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        if ($name === '' || $email === '' || $password === '' || $confirmPassword === '') {
            $_SESSION['error'] = 'Vui lòng nhập đầy đủ thông tin.';
            $this->redirect('controller=auth&action=register');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['error'] = 'Email không hợp lệ.';
            $this->redirect('controller=auth&action=register');
        }

        if (strlen($password) < 6) {
            $_SESSION['error'] = 'Mật khẩu phải có ít nhất 6 ký tự.';
            $this->redirect('controller=auth&action=register');
        }

        if ($password !== $confirmPassword) {
            $_SESSION['error'] = 'Xác nhận mật khẩu không khớp.';
            $this->redirect('controller=auth&action=register');
        }

        $userModel = new User();
        if ($userModel->findByEmail($email)) {
            $_SESSION['error'] = 'Email đã tồn tại.';
            $this->redirect('controller=auth&action=register');
        }

        $userModel->create([
            'name' => $name,
            'email' => $email,
            'password' => $password,
        ]);

        $_SESSION['success'] = 'Đăng ký thành công. Vui lòng đăng nhập.';
        $this->redirect('controller=auth&action=login');
    }

    public function logout(): void
    {
        session_destroy();
        session_start();
        $_SESSION['success'] = 'Bạn đã đăng xuất.';
        $this->redirect('controller=auth&action=login');
    }
}
