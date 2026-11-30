<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_sale_metadata_fields extends CI_Migration
{
    public function up()
    {
        $tables = array('cashsales', 'salesummary');
        foreach ($tables as $table) {
            if (!$this->db->table_exists($table)) {
                show_error('The sale metadata migration requires the '.$table.' table. Import the project database first.');
            }

            $fields = array(
                'uom' => array('type' => 'VARCHAR', 'constraint' => 20, 'default' => 'pcs', 'null' => FALSE),
                'pcs' => array('type' => 'INT', 'constraint' => 11, 'default' => 1, 'null' => FALSE),
                'batch' => array('type' => 'VARCHAR', 'constraint' => 50, 'default' => '', 'null' => FALSE),
                'expiry' => array('type' => 'DATE', 'null' => TRUE),
                'response_serial' => array('type' => 'VARCHAR', 'constraint' => 100, 'null' => TRUE),
                'response_referenceNumber' => array('type' => 'VARCHAR', 'constraint' => 100, 'null' => TRUE),
                'response_dc' => array('type' => 'VARCHAR', 'constraint' => 100, 'null' => TRUE),
                'response_rctnum' => array('type' => 'VARCHAR', 'constraint' => 100, 'null' => TRUE),
                'response_rctvnum' => array('type' => 'VARCHAR', 'constraint' => 100, 'null' => TRUE),
                'response_localTime' => array('type' => 'VARCHAR', 'constraint' => 50, 'null' => TRUE),
                'response_verificationLink' => array('type' => 'VARCHAR', 'constraint' => 255, 'null' => TRUE),
                'http_code' => array('type' => 'INT', 'constraint' => 11, 'null' => TRUE)
            );

            foreach ($fields as $field => $definition) {
                if (!$this->db->field_exists($field, $table)) {
                    $this->dbforge->add_column($table, array($field => $definition));
                }
            }
        }
    }

    public function down()
    {
        show_error('This compatibility migration is forward-only. Restore a database backup to roll back safely.');
    }
}
