<?php
// app/controllers/AuthController.php

class AuthController {
    public function login() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';

            // aquí deberías validar con la BD
            if ($username === 'admin' && $password === 'admin123') {
                $_SESSION['user'] = $username;
                header('Location: index.php?controller=hotel&action=index');
                exit;
            } else {
                $error = "Usuario o contraseña incorrectos.";
                require __DIR__ . '/../views/auth/login.php';
            }
        } else {
            require __DIR__ . '/../views/auth/login.php';
        }
    }

    public function logout() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        session_destroy();
        header('Location: index.php?controller=auth&action=login');
        exit;
    }
}
