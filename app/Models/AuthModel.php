<?php

namespace App\Models;

use CodeIgniter\Model;

class AuthModel extends Model
{
    protected $table = 'tb_user';
    protected $allowedFields = ['id', 'username', 'password', 'level', 'id_anggota', 'id_komisariat']; // + id_anggota, id_komisariat

    public function cekLogin($username, $password)
    {
        $user = $this->where('username', $username)
                     ->where('password', md5($password))
                     ->first();
 
        if (!$user) {
            return false;
        }

        return $user;
    }
}