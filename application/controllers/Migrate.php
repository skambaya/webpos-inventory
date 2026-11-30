<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migrate extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        if (!is_cli()) {
            show_404();
        }
        $this->load->library('migration');
    }

    public function index()
    {
        $version = $this->migration->current();
        if ($version === FALSE) {
            fwrite(STDERR, $this->migration->error_string().PHP_EOL);
            exit(EXIT_ERROR);
        }
        echo 'Database schema is at migration '.$version.PHP_EOL;
    }
}
