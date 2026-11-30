<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_product_packaging_fields extends CI_Migration
{
    public function up()
    {
        if (!$this->db->table_exists('products')) {
            show_error('The product packaging migration requires the products table. Import the project database first.');
        }

        $fields = array(
            'batch' => array('type' => 'VARCHAR', 'constraint' => 50, 'default' => '', 'null' => FALSE),
            'uom' => array('type' => 'VARCHAR', 'constraint' => 20, 'default' => 'pcs', 'null' => FALSE),
            'pcs' => array('type' => 'INT', 'constraint' => 11, 'default' => 1, 'null' => FALSE)
        );

        foreach ($fields as $field => $definition) {
            if (!$this->db->field_exists($field, 'products')) {
                $this->dbforge->add_column('products', array($field => $definition));
            }
        }
    }

    public function down()
    {
        show_error('This compatibility migration is forward-only. Restore a database backup to roll back safely.');
    }
}
