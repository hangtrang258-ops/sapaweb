<?php
require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/Hotel.php';

class HotelController extends BaseController
{
    public function index(): void
    {
        $model = new Hotel();
        $this->view('hotels/index', ['hotels' => $model->all()]);
    }
}
