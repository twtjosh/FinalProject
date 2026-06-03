<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\HTTP\RedirectResponse;

class Auth extends BaseController
{
    protected UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function registerForm(): string|RedirectResponse
    {
        if (is_logged_in()) {
            return redirect()->to('/posts');
        }

        return view('auth/register', ['title' => 'Register']);
    }

    public function register(): RedirectResponse|string
    {
        $rules = [
            'username' => 'required|min_length[3]|max_length[50]|is_unique[users.username]',
            'email'    => 'required|valid_email|is_unique[users.email]',
            'password' => 'required|min_length[8]',
        ];

        if (! $this->validate($rules)) {
            return view('auth/register', [
                'title'  => 'Register',
                'errors' => $this->validator->getErrors(),
            ]);
        }

        $email    = $this->request->getPost('email');
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $userId = $this->userModel->insert([
            'username'      => $username,
            'email'         => $email,
            'password_hash' => $this->userModel->hashPassword($password),
        ]);

        if ($userId === false) {
            return view('auth/register', [
                'title'  => 'Register',
                'errors' => ['general' => 'Could not create your account. Please try again.'],
            ]);
        }

        $userId = (int) $userId;

        $this->sendWelcomeEmail($email, $username);

        session()->set(['user_id' => $userId, 'username' => $username]);
        session()->setFlashdata('success', 'Registration successful! Welcome to the bulletin board.');

        return redirect()->to('/posts');
    }

    public function loginForm(): string|RedirectResponse
    {
        if (is_logged_in()) {
            return redirect()->to('/posts');
        }

        return view('auth/login', ['title' => 'Login']);
    }

    public function login(): RedirectResponse|string
    {
        $email    = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $user = $this->userModel->findByEmail($email ?? '');

        if ($user === null || ! $this->userModel->verifyPassword($password ?? '', $user['password_hash'])) {
            return view('auth/login', [
                'title'  => 'Login',
                'error'  => 'Invalid email or password.',
                'email'  => $email,
            ]);
        }

        session()->set(['user_id' => $user['id'], 'username' => $user['username']]);
        session()->setFlashdata('success', 'Welcome back, ' . $user['username'] . '!');

        return redirect()->to('/posts');
    }

    public function logout(): RedirectResponse
    {
        session()->destroy();

        return redirect()->to('/')->with('success', 'You have been logged out.');
    }

    protected function sendWelcomeEmail(string $email, string $username): void
    {
        $emailService = service('email');
        $emailService->setFrom(
            env('email.fromEmail', 'noreply@campus.local'),
            env('email.fromName', 'Campus Bulletin Board'),
        );
        $emailService->setTo($email);
        $emailService->setSubject('Welcome to Campus Bulletin Board');

        $html = view('emails/welcome', ['username' => $username], ['saveData' => true]);
        $emailService->setMessage($html);
        $emailService->setAltMessage(
            "Hello {$username},\n\nWelcome to the Campus Bulletin Board! You can now post and comment.\n\n— Campus Bulletin Board",
        );

        $sent = $emailService->send();
        log_message('info', 'Registration email to {email}: ' . ($sent ? 'sent' : 'failed'));
    }
}
