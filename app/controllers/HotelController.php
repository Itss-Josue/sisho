<?php
// app/controllers/HotelController.php

require_once __DIR__ . '/../models/Hotel.php';

class HotelController {
    private $model;

    /**
     * $pdo debe pasarse desde public/index.php:
     *   $pdo = Database::connect();
     *   $controller = new HotelController($pdo);
     */
    public function __construct($pdo) {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // crea el modelo con la conexión PDO
        $this->model = new Hotel($pdo);
    }

    // LISTAR hoteles (requiere sesión)
    public function index() {
        if (!isset($_SESSION['user'])) {
            header('Location: index.php?controller=auth&action=login');
            exit;
        }

        $hotels = $this->model->all();
        require __DIR__ . '/../views/hotel/index.php';
    }

    // VER detalle de un hotel (puede ser público o privado según tu necesidad)
    public function view() {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        if ($id <= 0) {
            header('Location: index.php?controller=hotel&action=index');
            exit;
        }

        $hotel = $this->model->getById($id);
        if (!$hotel) {
            header('Location: index.php?controller=hotel&action=index');
            exit;
        }

        require __DIR__ . '/../views/hotel/view.php';
    }

    // CREAR nuevo hotel
    public function create() {
        if (!isset($_SESSION['user'])) {
            header('Location: index.php?controller=auth&action=login');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // recoger campos con fallback para evitar warnings
            $name        = trim($_POST['name'] ?? '');
            $category    = $_POST['category'] ?? '';
            $description = $_POST['description'] ?? '';
            $address     = $_POST['address'] ?? '';
            $district    = $_POST['district'] ?? '';
            $province    = $_POST['province'] ?? '';
            $department  = $_POST['department'] ?? '';
            $phone       = $_POST['phone'] ?? '';
            $email       = $_POST['email'] ?? '';
            $website     = $_POST['website'] ?? '';

            // validación mínima (puedes ampliarla)
            if ($name === '' || $address === '') {
                $_SESSION['flash'] = 'Nombre y dirección son obligatorios.';
                require __DIR__ . '/../views/hotel/create.php';
                return;
            }

            $this->model->create(
                $name, $category, $description,
                $address, $district, $province, $department,
                $phone, $email, $website
            );

            header('Location: index.php?controller=hotel&action=index');
            exit;
        }

        // GET -> mostrar formulario
        require __DIR__ . '/../views/hotel/create.php';
    }

    // EDITAR hotel
    public function edit() {
        if (!isset($_SESSION['user'])) {
            header('Location: index.php?controller=auth&action=login');
            exit;
        }

        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        if ($id <= 0) {
            header('Location: index.php?controller=hotel&action=index');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name        = trim($_POST['name'] ?? '');
            $category    = $_POST['category'] ?? '';
            $description = $_POST['description'] ?? '';
            $address     = $_POST['address'] ?? '';
            $district    = $_POST['district'] ?? '';
            $province    = $_POST['province'] ?? '';
            $department  = $_POST['department'] ?? '';
            $phone       = $_POST['phone'] ?? '';
            $email       = $_POST['email'] ?? '';
            $website     = $_POST['website'] ?? '';

            // validación mínima
            if ($name === '' || $address === '') {
                $_SESSION['flash'] = 'Nombre y dirección son obligatorios.';
                $hotel = $this->model->getById($id);
                require __DIR__ . '/../views/hotel/edit.php';
                return;
            }

            $this->model->update(
                $id, $name, $category, $description,
                $address, $district, $province, $department,
                $phone, $email, $website
            );

            header('Location: index.php?controller=hotel&action=index');
            exit;
        }

        // GET -> mostrar formulario con datos
        $hotel = $this->model->getById($id);
        if (!$hotel) {
            header('Location: index.php?controller=hotel&action=index');
            exit;
        }
        require __DIR__ . '/../views/hotel/edit.php';
    }

    // ELIMINAR hotel
    public function delete() {
        if (!isset($_SESSION['user'])) {
            header('Location: index.php?controller=auth&action=login');
            exit;
        }

        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        if ($id > 0) {
            $this->model->delete($id);
        }

        header('Location: index.php?controller=hotel&action=index');
        exit;
    }
}
