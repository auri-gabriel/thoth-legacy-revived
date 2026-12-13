<?php

defined('BASEPATH') or exit('No direct script access allowed');

require_once APPPATH . 'services/project/access/ProjectAuthorization.php';
require_once APPPATH . 'services/project/access/ProjectAccessService.php';
require_once APPPATH . 'services/project/access/CodeIgniterProjectMembershipReader.php';
require_once APPPATH . 'services/shared/CodeIgniterActivityLogWriter.php';

class Pattern_Controller extends CI_Controller
{
	/**
	 * Pattern_Controller constructor.
	 */
	public function __construct()
	{
		parent::__construct();
	}

	/**
	 *
	 */
	public function index() {}

	/**
	 * @param $activity
	 * @param $module
	 * @param $id_project
	 */
	protected function insert_log(string $activity, int $module, ?int $id_project): void
	{
		$this->activity_log_writer()->record($activity, $module, $id_project);
	}

	protected function activity_log_writer(): ActivityLogWriter
	{
		$this->load->model('User_Model');

		return new CodeIgniterActivityLogWriter($this->User_Model);
	}

	/**
	 *
	 */
	public function logged_in()
	{
		if (!$this->session->logged_in) {
			redirect(base_url());
		}
	}

	/**
	 * @param $id_project
	 * @param $levels
	 */
	public function validate_level($id_project, $levels)
	{
		$this->logged_in();
		$this->load->model("Project_Model");

		$access = new ProjectAccessService(
			new CodeIgniterProjectMembershipReader($this->Project_Model)
		);
		$decision = $access->decide($this->session->email, (int) $id_project, $levels);

		$this->session->set_userdata('level', $decision['level']);
		if ($decision['authorized']) {
			return $decision['level'];
		}


		redirect(base_url());
	}

	protected function render($view, $data = [])
	{
		$level = $this->session->level ?? null;

		switch ($level) {

			case 1: // Admin
			case 3: // Researcher
			case 4: // Reviser
				$final_view = $view;
				break;

			case 2: // Visitor
				$final_view = preg_replace(
					'/pages\/project\//',
					'pages/project/visitor/',
					$view
				);
				break;

			default:
				$final_view = $view;
				break;
		}

		$data['session'] = $this->session;

		echo $this->twig->render($final_view . '.twig', $data);
	}
}
