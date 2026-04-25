<?php

namespace App\Controllers;

class Profile extends BaseController
{
    public function index()
    {
        $session = session();

        $data = [
            'username' => $session->get('username'),
            'role' => $session->get('role'),
            'email' => $session->get('email'),
            'login_time' => $session->get('login_time'),
            'status' => 'Sudah Login'
        ];

        return view('profile', $data);
    }
}