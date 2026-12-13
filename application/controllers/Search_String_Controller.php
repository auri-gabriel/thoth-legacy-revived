<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require_once APPPATH . 'controllers/Pattern_Controller.php';
require_once APPPATH . 'services/shared/CodeIgniterActivityLogWriter.php';
require_once APPPATH . 'services/search/CodeIgniterSearchStringCommandGateway.php';
require_once APPPATH . 'services/search/SearchStringCommandService.php';
require_once APPPATH . 'services/search/CodeIgniterSearchStringGenerationGateway.php';
require_once APPPATH . 'services/search/SearchStringGenerationService.php';

class Search_String_Controller extends Pattern_Controller
{
	/**
	 *
	 */
	public function add_term()
	{
		$id_project = null;
		try {
			$term = $this->input->post('term');
			$id_project = $this->input->post('id_project');

			$this->validate_level($id_project, array(1, 3, 4));

			$this->load->model("Search_String_Model");
			$this->load->model('User_Model');
			$this->search_string_command_service()->addTerm($term, (int) $id_project);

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
	public function delete_term()
	{
		$id_project = null;
		try {
			$term = $this->input->post('term');
			$id_project = $this->input->post('id_project');

			$this->validate_level($id_project, array(1, 3, 4));

			$this->load->model("Search_String_Model");
			$this->load->model('User_Model');
			$this->search_string_command_service()->deleteTerm($term, (int) $id_project);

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
	public function edit_term()
	{
		$id_project = null;
		try {
			$now = $this->input->post('now');
			$old = $this->input->post('old');
			$id_project = $this->input->post('id_project');

			$this->validate_level($id_project, array(1, 3, 4));

			$this->load->model("Search_String_Model");
			$this->load->model('User_Model');
			$this->search_string_command_service()->editTerm($now, $old, (int) $id_project);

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
	public function add_synonym()
	{
		$id_project = null;
		try {
			$term = $this->input->post('term');
			$syn = $this->input->post('syn');
			$id_project = $this->input->post('id_project');

			$this->validate_level($id_project, array(1, 3, 4));

			$this->load->model("Search_String_Model");
			$this->load->model('User_Model');
			$this->search_string_command_service()->addSynonym($syn, $term, (int) $id_project);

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
	public function delete_synonym()
	{
		$id_project = null;
		try {
			$term = $this->input->post('term');
			$syn = $this->input->post('syn');
			$id_project = $this->input->post('id_project');

			$this->validate_level($id_project, array(1, 3, 4));

			$this->load->model("Search_String_Model");
			$this->load->model('User_Model');
			$this->search_string_command_service()->deleteSynonym($syn, $term, (int) $id_project);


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
	public function edit_synonym()
	{
		$id_project = null;
		try {
			$now = $this->input->post('now');
			$old = $this->input->post('old');
			$term = $this->input->post('term');
			$id_project = $this->input->post('id_project');

			$this->validate_level($id_project, array(1, 3, 4));

			$this->load->model("Search_String_Model");
			$this->load->model('User_Model');
			$this->search_string_command_service()->editSynonym($now, $old, $term, (int) $id_project);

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
	public function generate_string()
	{
		$id_project = null;
		try {
			$database = $this->input->post('database');
			$id_project = $this->input->post('id_project');

			$this->validate_level($id_project, array(1, 3, 4));

			$this->load->model("Search_String_Model");
			$this->load->model('User_Model');
			$string = (new SearchStringGenerationService(
				new CodeIgniterSearchStringGenerationGateway($this->Search_String_Model),
				new SearchStringGenerator(),
				new CodeIgniterActivityLogWriter($this->User_Model)
			))->generate((string) $database, (int) $id_project);

			echo $string;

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
	public function edit_search_strategy()
	{
		$id_project = null;
		try {
			$search_strategy = $this->input->post('search_strategy');
			$id_project = $this->input->post('id_project');

			$this->validate_level($id_project, array(1, 3, 4));

			$this->load->model("Search_String_Model");
			$this->load->model('User_Model');
			$this->search_string_command_service()->editSearchStrategy($search_strategy, (int) $id_project);

		} catch (Exception $e) {
			$this->session->set_flashdata('error', $e->getMessage());
			if (is_null($id_project) || empty($id_project)) {
				redirect(base_url());
			} else {
				redirect(base_url('planning/' . $id_project));
			}
		}
	}
	private function search_string_command_service(): SearchStringCommandService
	{
		return new SearchStringCommandService(
			new CodeIgniterSearchStringCommandGateway($this->Search_String_Model),
			new CodeIgniterActivityLogWriter($this->User_Model)
		);
	}
}
