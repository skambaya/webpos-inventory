<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Vfdsales extends CI_Controller {

    public function index()
    {
        // Just show the form
        $this->load->view('sales_form');
    }

    public function send()
    {
        if ($this->input->server('REQUEST_METHOD') === 'POST') {

            // API endpoint
            $url = "https://testapi.totalvfd.co.tz/sales";

            // Headers
            $headers = [
                "Content-Type: application/json",
                "Authorization: Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpZCI6IjYyYWQ4MDU4NTNhNmY0YWE1OTljYjk2NiIsInJvbGUiOiJwcm9wcmlldG9yIiwiaWF0IjoxNzU3NzYwNzY2fQ.u4PlgapU8Fysmbw8jiR4xm4w7jJDsxWYx2IVSQTKaQg",
                "x-active-business: 62f21fd6de3e190a6c34ef37"
            ];

            // Data payload
            $data = [
                "serial" => "10TZ100614",
                "items" => [
                    [
                        "id" => "00001",
                        "name" => "Pepsi kubwa 500ML",
                        "price" => 4000,
                        "qty" => 2,
                        "vatGroup" => "A",
                        "discount" => 0
                    ],
                    [
                        "id" => "00002",
                        "name" => "Coca Cola 350ML",
                        "price" => 2500,
                        "qty" => 1,
                        "vatGroup" => "A",
                        "discount" => 0
                    ]
                ],
                "customer" => [
                    "name" => "Yona Mollel",
                    "mobile" => "0754332323",
                    "idType" => 1,
                    "idValue" => "123456789"
                ],
                "payments" => [
                    [
                        "type" => "cheque",
                        "amount" => 6500
                    ]
                ],
                "salesperson" => [
                    "id" => "ADM2525",
                    "name" => "System Master"
                ]
            ];

            // Init cURL
            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

            // Execute
            $response = curl_exec($ch);
            $httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

            if (curl_errno($ch)) {
                $response = json_encode(["error" => curl_error($ch)]);
            }

            curl_close($ch);

            // Return JSON response
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    "http_code" => $httpcode,
                    "response" => json_decode($response, true)
                ], JSON_PRETTY_PRINT));
        }
    }
}
