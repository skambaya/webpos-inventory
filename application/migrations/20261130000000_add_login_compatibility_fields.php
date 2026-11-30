<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_login_compatibility_fields extends CI_Migration
{
    public function up()
    {
        if (!$this->db->table_exists('users') || !$this->db->table_exists('company')) {
            show_error('The login compatibility migration requires the users and company tables. Import the project database first.');
        }

        $user_fields = array(
            'user_city' => array('type' => 'VARCHAR', 'constraint' => 20, 'default' => '', 'null' => FALSE),
            'vfd_serial' => array('type' => 'VARCHAR', 'constraint' => 50, 'default' => '00000000', 'null' => FALSE)
        );
        foreach ($user_fields as $field => $definition) {
            if (!$this->db->field_exists($field, 'users')) {
                $this->dbforge->add_column('users', array($field => $definition));
            }
        }

        $company_fields = array(
            'bearer' => array('type' => 'VARCHAR', 'constraint' => 1000, 'default' => '', 'null' => FALSE),
            'active_business' => array('type' => 'VARCHAR', 'constraint' => 100, 'default' => '', 'null' => FALSE),
            'vfd_api_url' => array('type' => 'VARCHAR', 'constraint' => 255, 'default' => '', 'null' => FALSE)
        );
        foreach ($company_fields as $field => $definition) {
            if (!$this->db->field_exists($field, 'company')) {
                $this->dbforge->add_column('company', array($field => $definition));
            }
        }

        // A single company city is an unambiguous default for imported single-company databases.
        $cities = $this->db->select('city')->distinct()->get('company')->result_array();
        if (count($cities) === 1) {
            $this->db->query(
                'UPDATE users SET user_city = ? WHERE user_city IS NULL OR user_city = ?',
                array($cities[0]['city'], '')
            );
        }
    }

    public function down()
    {
        show_error('This compatibility migration is forward-only. Restore a database backup to roll back safely.');
    }
}
