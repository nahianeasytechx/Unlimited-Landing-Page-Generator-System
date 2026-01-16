<?php
class AuthController extends Controller
{
    public function login()
    {
        // If GET request, show login page
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            $this->render('auth/login', [
                'title' => 'Admin Login'
            ]);
            return; // stop here for GET
        }

        // If POST request, handle login form
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';

            $userModel = $this->model('User');
            $user = $userModel->getUserByUsername($username);

            if ($user && password_verify($password, $user['password'])) {

                if (session_status() === PHP_SESSION_NONE) {
                    session_start();
                }

                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];

                header('Location: ' . BASE_URL);
                exit;
            }

            // LOGIN FAILED
            $this->render('auth/login', [
                'title' => 'Admin Login',
                'error' => 'Invalid credentials'
            ]);
        }
    }

    public function logout()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        session_destroy();
        header('Location: ' . BASE_URL . 'auth/login');
        exit;
    }
}
