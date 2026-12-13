<?php
defined('BASEPATH') or exit('No direct script access allowed');

require_once APPPATH . 'controllers/Pattern_Controller.php';
require_once APPPATH . 'services/project/home/CodeIgniterHomeStatisticsReader.php';
require_once APPPATH . 'services/project/home/HomeStatisticsQueryService.php';

/**
 * @property Project_Model $Project_Model
 * @property User_Model $User_Model
 * @property Load $load
 * @property Session $session
 */
class Home_Controller extends Pattern_Controller
{
	/**
	 *
	 */
	public function index()
	{
		if ($this->session->logged_in) {
			redirect(base_url('dashboard'));
			return;
		}

		// Load models
		$this->load->model('Project_Model');
		$this->load->model('User_Model');

		$data = (new HomeStatisticsQueryService(
			new CodeIgniterHomeStatisticsReader($this->Project_Model, $this->User_Model)
		))->get();
		$this->render(
			'home',
			['data' => $data]
		);
	}
}
