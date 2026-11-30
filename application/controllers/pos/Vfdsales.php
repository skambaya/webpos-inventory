<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * The former standalone test endpoint contained a hard-coded VFD credential,
 * demo customer payload, and disabled TLS checks. Production VFD sales flow is
 * handled through the configured POS integration instead.
 */
class Vfdsales extends CI_Controller
{
    public function index()
    {
        show_404();
    }

    public function send()
    {
        show_404();
    }
}
