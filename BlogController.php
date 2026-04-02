<?php
require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/Post.php';

class BlogController extends BaseController
{
    public function index(): void
    {
        $model = new Post();
        $this->view('blog/index', ['posts' => $model->all()]);
    }

    public function create(): void
    {
        $this->requireLogin();
        $title = trim($_POST['title'] ?? '');
        $content = trim($_POST['content'] ?? '');

        if ($title === '' || $content === '') {
            $_SESSION['error'] = 'Vui lòng nhập tiêu đề và nội dung.';
            $this->redirect('controller=blog&action=index');
        }

        $model = new Post();
        $model->create((int)$_SESSION['user']['id'], $title, $content);
        $_SESSION['success'] = 'Đăng bài thành công.';
        $this->redirect('controller=blog&action=index');
    }
}
