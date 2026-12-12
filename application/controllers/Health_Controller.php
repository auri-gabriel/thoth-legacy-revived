<?php
defined('BASEPATH') or exit('No direct script access allowed');

require_once APPPATH . 'services/HealthResponse.php';

/** Lightweight container/load-balancer health endpoint. */
class Health_Controller extends CI_Controller
{
    public function index()
    {
        $this->output
            ->set_status_header(200)
            ->set_content_type('application/json')
            ->set_output(json_encode(HealthResponse::liveness()));
    }

    public function readiness()
    {
        $available = false;

        try {
            $available = $this->db->simple_query('SELECT 1') !== false;
        } catch (Throwable $exception) {
            $available = false;
        }

        $this->output
            ->set_status_header($available ? 200 : 503)
            ->set_content_type('application/json')
            ->set_output(json_encode(HealthResponse::readiness($available)));
    }
}
