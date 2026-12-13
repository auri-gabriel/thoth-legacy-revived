<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require_once APPPATH . 'controllers/Pattern_Controller.php';
require_once APPPATH . 'services/shared/CodeIgniterActivityLogWriter.php';
require_once APPPATH . 'services/project/database/CodeIgniterDatabaseCommandGateway.php';
require_once APPPATH . 'services/project/database/DatabaseCommandService.php';

class Database_Controller extends Pattern_Controller
{
	/**
	 *
	 */
	public function add_database()
	{
		$id_project = null;
		try {
			$database = $this->input->post('database');
			$id_project = $this->input->post('id_project');

			$this->validate_level($id_project, array(1, 3, 4));

			$this->load->model("Database_Model");
			$this->load->model('User_Model');
			$link = $this->database_command_service()->addDatabase($database, (int) $id_project);

			echo $link;
		} catch (Exception $e) {
			$this->session->set_flashdata('error', $e->getMessage());
			if (is_null($id_project) || empty($id_project)) {
				redirect(base_url());
			} else {
				redirect(base_url('planning/' . $id_project));
			}
		}
	}

	/**
	 *
	 */
	public function delete_database()
	{
		$id_project = null;
		try {
			$database = $this->input->post('database');
			$id_project = $this->input->post('id_project');

			$this->validate_level($id_project, array(1, 3, 4));

			$this->load->model("Database_Model");
			$this->load->model('User_Model');
			$this->database_command_service()->deleteDatabase($database, (int) $id_project);

		} catch (Exception $e) {
			$this->session->set_flashdata('error', $e->getMessage());
			if (is_null($id_project) || empty($id_project)) {
				redirect(base_url());
			} else {
				redirect(base_url('planning/' . $id_project));
			}
		}
	}

	/**
	 *
	 */
	public function new_database()
	{
		$id_project = null;
		try {
			$database = $this->input->post('database');
			$link = $this->input->post('link');
			$id_project = $this->input->post('id_project');

			$this->validate_level($id_project, array(1, 3, 4));

			$this->load->model("Database_Model");
			$this->load->model('User_Model');
			$this->database_command_service()->createDatabase($database, $link, (int) $id_project);

		} catch (Exception $e) {
			$this->session->set_flashdata('error', $e->getMessage());
			if (is_null($id_project) || empty($id_project)) {
				redirect(base_url());
			} else {
				redirect(base_url('planning/' . $id_project));
			}
		}
	}
	private function database_command_service(): DatabaseCommandService
	{
		return new DatabaseCommandService(
			new CodeIgniterDatabaseCommandGateway($this->Database_Model),
			new CodeIgniterActivityLogWriter($this->User_Model)
		);
	}
}
