<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Report extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->library('pdf');
        $this->load->model('User_model'); // adjust as needed
    }

    public function view_pdf()
    {
        $data['users'] = $this->User_model->get_all(); // fetch your data
        $html = $this->load->view('report_view', $data, true);

        $this->pdf->loadHtml($html);
        $this->pdf->setPaper('A4', 'portrait');
        $this->pdf->render();
        $this->pdf->stream("user_report.pdf", array("Attachment" => false));
    }
}
