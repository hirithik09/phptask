<?php

namespace App\Controllers;
use App\Models\UserModel;//model file class name UserModel

class LoginCalc extends BaseController
{
    public function index()
    {
        // Loads the view file
        return view('login_calc');
    }
    public function verifylogin(){
        $name=$this->request->getPost('name');
        $password=$this->request->getPost('password');
        $email=$this->request->getPost('email');
        $model=new UserModel();
        /* $name     = 'JohnDoe';
        $email    = 'john@example.com';
        $password = '123456';

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $data = [
            'user_name' => $name,
            'email'     => $email,
            'password'  => $hashedPassword,
            'status'    => 1,
        ];

        //Insert into database
        $model->insert($data);
        */


        $isLoggedIn=$model->verifyUser($name,$email,$password);
        return view('login_calc',['isLoggedIn' => $isLoggedIn,
            'name' => $name]);

    }
}
 