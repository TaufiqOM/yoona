<?php

class AuthController extends Controller {
    private $userModel;

    public function __construct() {
        $this->userModel = new User();
    }

    public function showLoginForm() {
        if (Auth::check()) {
            $this->redirect(View::url('/dashboard'));
            return;
        }
        $this->view('auth.login', ['noLayout' => true]);
    }

    public function login() {
        $username = Request::post('username');
        $password = Request::post('password');

        if (empty($username) || empty($password)) {
            Response::with('error', 'Username dan password harus diisi')
                ->redirect(View::url('/login'));
            return;
        }

        $user = $this->userModel->findByUsername($username);
        if (!$user) {
            Response::with('error', 'Username atau password salah')
                ->redirect(View::url('/login'));
            return;
        }

        if (!$this->userModel->verifyPassword($password, $user['password'])) {
            Response::with('error', 'Username atau password salah')
                ->redirect(View::url('/login'));
            return;
        }

        unset($user['password']);
        Auth::login($user);
        
        Response::with('success', 'Login berhasil');
        
        if ($user['role'] === 'admin') {
            $this->redirect(View::url('/dashboard'));
        } else {
            $this->redirect(View::url('/pos'));
        }
    }

    public function logout() {
        Auth::logout();
        Response::with('success', 'Logout berhasil')->redirect(View::url('/login'));
    }
}
