<?php

namespace App\Controllers;

class Auth extends BaseController
{
    // Show Login Page
    public function login()
    {
        return view('auth/login', [
            'title' => 'Login'
        ]);
    }

    // Handle Login
    public function doLogin()
    {

        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $userModel = new \App\Models\UserModel();
        $user = $userModel->where('email', $email)->first();

        // If user not found
        if (!$user) {
            return redirect()->back()->with('error', 'Invalid email or password');
        }

        // Verify password
        if (!password_verify($password, $user['password'])) {
            return redirect()->back()->with('error', 'Invalid email or password');
        }

        // Store session
        session()->set([
            'logged_in' => true,
            'user' => [
                'id' => $user['id'],
                'name' => $user['name'],
                'email' => $user['email']
            ]
        ]);

        return redirect()->to('/dashboard');
    }


    // Show Register Page
    public function register()
    {
        return view('auth/register', [
            'title' => 'Register'
        ]);
    }

    // Handle Registration
    public function store()
    {
        $rules = [
            'name'     => 'required|min_length[3]',
            'email'    => 'required|valid_email|is_unique[users.email]',
            'password' => 'required|min_length[6]'
        ];

        if (!$this->validate($rules)) {
            return view('auth/register', [
                'validation' => $this->validator,
                'title' => 'Register'
            ]);
        }

        $userModel = new \App\Models\UserModel();

        $userModel->save([
            'name'     => $this->request->getPost('name'),
            'email'    => $this->request->getPost('email'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT)
        ]);

        return redirect()->to('/login')->with('success', 'Account created successfully!');
    }

    // Logout
    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}
