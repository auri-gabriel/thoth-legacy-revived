<?php
defined('BASEPATH') or exit('No direct script access allowed');

require_once APPPATH . 'controllers/Pattern_Controller.php';
require_once APPPATH . 'services/project/search/CodeIgniterProjectSearchReader.php';
require_once APPPATH . 'services/project/search/ProjectSearchQueryService.php';

class Search_Controller extends Pattern_Controller
{
	/**
	 *
	 */
	public function index()
	{
		$data['search'] = $this->input->get('search');
		$this->load->model("User_Model");
		$email = $this->session->logged_in ? $this->session->email : null;
		$data['projects'] = (new ProjectSearchQueryService(
			new CodeIgniterProjectSearchReader($this->User_Model)
		))->search($data['search'], $email);
		$this->render(
			'pages/search',
			['data' => $data]
		);
	}
}
