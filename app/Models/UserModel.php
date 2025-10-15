<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'auth';
    protected $primaryKey = 'id';
    protected $allowedFields = ['user_name', 'email', 'password', 'status'];

    public function verifyUser($name, $email, $password)
{
    $user = $this->where('user_name', $name)
                 ->where('email', $email)
                 ->where('status !=', '2')
                 ->first();
    if ($user && password_verify($password, $user['password'])) {
            return true;
        }

    return $user ? true : false; // Return boolean
}

}
