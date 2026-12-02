<?php
namespace App\Controllers;

use Core\Controller;

class HomeController extends Controller
{
    public function index()
    {
        header('Location: ' . BASE_URL . '/tienda');
        exit;
    }
}
