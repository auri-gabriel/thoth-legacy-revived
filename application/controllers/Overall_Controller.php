<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require_once APPPATH . 'controllers/Pattern_Controller.php';
require_once APPPATH . 'services/shared/CodeIgniterActivityLogWriter.php';
require_once APPPATH . 'services/project/overall/CodeIgniterOverallCommandGateway.php';
require_once APPPATH . 'services/project/overall/OverallCommandService.php';

class Overall_Controller extends Pattern_Controller
{
	/**
	 *
	 */
	public function add_domain()
	{
		$id_project = null;
		try {
			$domain = $this->input->post('domain');
			$id_project = $this->input->post('id_project');

			$this->validate_level($id_project, array(1, 3, 4));

			$this->load->model("Overall_Model");
			$this->load->model('User_Model');
			$this->overall_command_service()->addDomain($domain, (int) $id_project);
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
	public function delete_domain()
	{
		$id_project = null;
		try {
			$domain = $this->input->post('domain');
			$id_project = $this->input->post('id_project');

			$this->validate_level($id_project, array(1, 3, 4));

			$this->load->model("Overall_Model");
			$this->load->model('User_Model');
			$this->overall_command_service()->deleteDomain($domain, (int) $id_project);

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
	public function edit_domain()
	{
		$id_project = null;
		try {
			$now = $this->input->post('now');
			$old = $this->input->post('old');
			$id_project = $this->input->post('id_project');

			$this->validate_level($id_project, array(1, 3, 4));

			$this->load->model("Overall_Model");
			$this->load->model('User_Model');
			$this->overall_command_service()->editDomain($now, $old, (int) $id_project);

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
	public function add_language()
	{
		$id_project = null;
		try {
			$language = $this->input->post('language');
			$id_project = $this->input->post('id_project');

			$this->validate_level($id_project, array(1, 3, 4));

			$this->load->model("Overall_Model");
			$this->load->model('User_Model');
			$this->overall_command_service()->addLanguage($language, (int) $id_project);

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
	public function delete_language()
	{
		$id_project = null;
		try {
			$language = $this->input->post('language');
			$id_project = $this->input->post('id_project');

			$this->validate_level($id_project, array(1, 3, 4));

			$this->load->model("Overall_Model");
			$this->load->model('User_Model');
			$this->overall_command_service()->deleteLanguage($language, (int) $id_project);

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
	public function add_study_type()
	{
		$id_project = null;
		try {
			$study_type = $this->input->post('study_type');
			$id_project = $this->input->post('id_project');

			$this->validate_level($id_project, array(1, 3, 4));

			$this->load->model("Overall_Model");
			$this->load->model('User_Model');
			$this->overall_command_service()->addStudyType($study_type, (int) $id_project);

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
	public function delete_study_type()
	{
		$id_project = null;
		try {
			$study_type = $this->input->post('study_type');
			$id_project = $this->input->post('id_project');

			$this->validate_level($id_project, array(1, 3, 4));

			$this->load->model("Overall_Model");
			$this->load->model('User_Model');
			$this->overall_command_service()->deleteStudyType($study_type, (int) $id_project);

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
	public function add_keywords()
	{
		$id_project = null;
		try {
			$keywords = $this->input->post('keywords');
			$id_project = $this->input->post('id_project');

			$this->validate_level($id_project, array(1, 3, 4));

			$this->load->model("Overall_Model");
			$this->load->model('User_Model');
			$this->overall_command_service()->addKeywords($keywords, (int) $id_project);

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
	public function delete_keywords()
	{
		$id_project = null;
		try {
			$keywords = $this->input->post('keywords');
			$id_project = $this->input->post('id_project');

			$this->validate_level($id_project, array(1, 3, 4));

			$this->load->model("Overall_Model");
			$this->load->model('User_Model');
			$this->overall_command_service()->deleteKeywords($keywords, (int) $id_project);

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
	public function edit_keywords()
	{
		$id_project = null;
		try {
			$now = $this->input->post('now');
			$old = $this->input->post('old');
			$id_project = $this->input->post('id_project');

			$this->validate_level($id_project, array(1, 3, 4));

			$this->load->model("Overall_Model");
			$this->load->model('User_Model');
			$this->overall_command_service()->editKeywords($now, $old, (int) $id_project);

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
	public function add_date()
	{
		$id_project = null;
		try {
			$start_date = $this->input->post('start_date');
			$end_date = $this->input->post('end_date');
			$id_project = $this->input->post('id_project');

			$this->validate_level($id_project, array(1, 3, 4));

			$this->load->model("Overall_Model");
			$this->load->model('User_Model');
			$this->overall_command_service()->addDate($start_date, $end_date, (int) $id_project);

		} catch (Exception $e) {
			$this->session->set_flashdata('error', $e->getMessage());
			if (is_null($id_project) || empty($id_project)) {
				redirect(base_url());
			} else {
				redirect(base_url('planning/' . $id_project));
			}
		}
	}

	private function overall_command_service(): OverallCommandService
	{
		return new OverallCommandService(
			new CodeIgniterOverallCommandGateway($this->Overall_Model),
			new CodeIgniterActivityLogWriter($this->User_Model)
		);
	}
}
