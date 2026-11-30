<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth_model extends CI_Model
{
    public function find_active_user($username, $password_hash)
    {
        return $this->db
            ->where('username', $username)
            ->where('password', $password_hash)
            ->where('status', '1')
            ->get('users')
            ->result_array();
    }

    public function menu_for_role($role)
    {
        $profile = $this->db
            ->select('menu')
            ->where('role', $role)
            ->get('profiles')
            ->row_array();

        return $profile ? $profile['menu'] : FALSE;
    }
}
