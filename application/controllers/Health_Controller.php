<?php
defined('BASEPATH') or exit('No direct script access allowed');

require_once APPPATH . 'services/infrastructure/health/HealthResponse.php';
require_once APPPATH . 'services/infrastructure/health/CodeIgniterDatabaseAvailabilityProbe.php';
require_once APPPATH . 'services/infrastructure/health/HealthReadinessService.php';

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
		$service = new HealthReadinessService(
			new CodeIgniterDatabaseAvailabilityProbe($this->db)
		);
		$result = $service->get();

		$this->output
			->set_status_header($result['statusCode'])
			->set_content_type('application/json')
			->set_output(json_encode($result['response']));
    }
}
