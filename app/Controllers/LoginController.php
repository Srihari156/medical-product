<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\LoginModel;
use CodeIgniter\HTTP\ResponseInterface;

class LoginController extends BaseController
{
    public function index()
    {
        if (session()->get('isLoggedIn')) {
             return redirect()->route('dashboard.page')->with('error', 'Please login first.');
        }
        return view('login-page/login');
    }
    public function sendAdmin()
    {
        helper(['form']);
        $session = session();
         
        $validation = $this->validate([
            'username' => 'required',
            'password' => 'required'
        ]);
        if (!$validation) {
            return view('login-page/login', ['error' => 'Invaild Username and Password are required']);
        }
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $model = new LoginModel();
        $user  = $model->where('username', $username)->first();

        if ($user && password_verify($password, $user['password'])) {
            $session->set([
                'user_id'   => $user['id'],
                'username'  => $user['username'],
                'isLoggedIn'=> true
            ]);
            log_message('debug', 'Session after login: ' . json_encode($session->get()));
        return redirect()->to('/dashboard');
    } else {
        return view('login-page/login', [
            'error' => 'Invalid Username or Password'
        ]);
    }
    }
    public function logout()
    {
        session()->destroy();
        return redirect()->route('login.page');
    }
}
