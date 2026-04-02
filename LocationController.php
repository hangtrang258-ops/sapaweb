<?php
require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/Location.php';

class LocationController extends BaseController
{
    public function index(): void
    {
        $model = new Location();
        $this->view('locations/index', ['locations' => $model->all()]);
    }

    public function detail(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        $model = new Location();
        $location = $model->find($id);

        if (!$location) {
            $_SESSION['error'] = 'Không tìm thấy địa điểm.';
            $this->redirect('controller=location&action=index');
        }

        $this->view('locations/detail', ['location' => $location]);
    }
}
