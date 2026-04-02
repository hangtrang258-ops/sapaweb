<?php
require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/Location.php';
require_once __DIR__ . '/../models/Tour.php';
require_once __DIR__ . '/../models/Hotel.php';
require_once __DIR__ . '/../models/Post.php';

class HomeController extends BaseController
{
    public function index(): void
    {
        $locationModel = new Location();
        $tourModel = new Tour();
        $hotelModel = new Hotel();
        $postModel = new Post();

        $this->view('home/index', [
            'locations' => $locationModel->featured(),
            'tours' => $tourModel->featured(),
            'hotels' => $hotelModel->featured(),
            'posts' => $postModel->latest(),
        ]);
    }
}
