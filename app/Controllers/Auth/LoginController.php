<?php

namespace App\Controllers\Auth;

use App\Controllers\BaseController;
use App\Models\PrestasiModel;
use App\Models\UsersModel;

class LoginController extends BaseController
{

    protected PrestasiModel $prestasiModel;
    protected UsersModel $userModel;

    public function __construct()
    {
        $this->prestasiModel = new PrestasiModel();
        $this->userModel = new UsersModel();
    }
    public function login()
    {
        helper(['form']);
        return view('auth/login', [
            'validation' => \Config\Services::validation()
        ]);
    }

    public function login_action()
    {
        $validation = \Config\Services::validation();
        $validation->setRules([
            'user' => 'required',
            'password' => 'required'
        ]);

        if (!$this->validate($validation->getRules())) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $session = session();
        $username = $this->request->getVar('user');
        $password = $this->request->getVar('password');

        $user = $this->userModel->where('username', $username)->first();

        if ($user && password_verify($password, $user['password'])) {
            $session->set([
                'user_id' => $user['id'],
                'username' => $user['username'],
                'role' => $user['role'],
                'logged_in' => true
            ]);

            return ($user['role'] === 'Admin')
                ? redirect()->to('/dashboard_admin')
                : redirect()->to('/dashboard_mahasiswa');
        }

        return redirect()->back()->withInput()->with('error', 'Invalid username or password.');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/index');
    }
}
