<?php
require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/Tour.php';

class TourController extends BaseController
{
    public function index(): void
    {
        $model = new Tour();
        $this->view('tours/index', ['tours' => $model->all()]);
    }

    public function detail(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        $model = new Tour();
        $tour = $model->find($id);

        if (!$tour) {
            $_SESSION['error'] = 'Không tìm thấy tour.';
            $this->redirect('controller=tour&action=index');
        }

        $this->view('tours/detail', ['tour' => $tour]);
    }

    public function book(): void
    {
        $this->requireLogin();

        $tourId = (int)($_POST['tour_id'] ?? 0);
        $travelDate = $_POST['travel_date'] ?? '';
        $guests = (int)($_POST['guests'] ?? 1);
        $note = trim($_POST['note'] ?? '');

        if ($tourId <= 0 || $travelDate === '' || $guests <= 0) {
            $_SESSION['error'] = 'Vui lòng nhập đủ thông tin đặt tour.';
            $this->redirect('controller=tour&action=detail&id=' . $tourId);
        }

        $model = new Tour();
        $model->createBooking((int)$_SESSION['user']['id'], $tourId, $travelDate, $guests, $note);

        $_SESSION['success'] = 'Đặt tour thành công.';
        $this->redirect('controller=tour&action=index');
    }
}
