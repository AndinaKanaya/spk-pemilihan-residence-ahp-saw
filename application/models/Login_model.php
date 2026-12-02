<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login_model extends CI_Model
{
    function logged_id()
    {
        return $this->session->userdata('id_user');
    }

    /**
     * Cek username + password. Mendukung hash lama (md5) dan otomatis
     * memperbarui ke password_hash() saat login berhasil.
     */
    public function login($username, $password)
    {
        $user = $this->db->where('username', $username)->get('user')->row();
        if (!$user) {
            return null;
        }
        $hash = $user->password;
        $ok = false;
        if (preg_match('/^[a-f0-9]{32}$/', $hash)) {
            $ok = hash_equals($hash, md5($password));
            if ($ok) {
                $this->db->where('id_user', $user->id_user)
                         ->update('user', ['password' => password_hash($password, PASSWORD_DEFAULT)]);
            }
        } else {
            $ok = password_verify($password, $hash);
        }
        return $ok ? $user : null;
    }
}
