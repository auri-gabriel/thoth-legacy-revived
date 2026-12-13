<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require_once APPPATH . 'controllers/Pattern_Controller.php';
require_once APPPATH . 'services/shared/CodeIgniterActivityLogWriter.php';
require_once APPPATH . 'services/project/criteria/CodeIgniterCriteriaCommandGateway.php';
require_once APPPATH . 'services/project/criteria/CriteriaCommandService.php';

class Criteria_Controller extends Pattern_Controller
{
	/**
	 *
	 */
	public function edit_exclusion_rule()
	{
		$id_project = null;
		try {
			$rule = $this->input->post('rule');
			$id_project = $this->input->post('id_project');

			$this->validate_level($id_project, array(1, 3, 4));

			$this->load->model("Criteria_Model");
			$this->load->model('User_Model');
			$this->criteria_command_service()->editExclusionRule($rule, (int) $id_project);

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
	public function edit_inclusion_rule()
	{
		$id_project = null;
		try {
			$rule = $this->input->post('rule');
			$id_project = $this->input->post('id_project');

			$this->validate_level($id_project, array(1, 3, 4));

			$this->load->model("Criteria_Model");
			$this->load->model('User_Model');
			$this->criteria_command_service()->editInclusionRule($rule, (int) $id_project);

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
	public function add_criteria()
	{
		$id_project = null;
		try {
			$id = $this->input->post('id');
			$type = $this->input->post('type');
			$description = $this->input->post('description');
			$id_project = $this->input->post('id_project');

			$this->validate_level($id_project, array(1, 3, 4));

			$this->load->model("Criteria_Model");
			$this->load->model('User_Model');
			$this->criteria_command_service()->addCriteria($id, $description, (int) $id_project, $type);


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
	public function selected_pre_select()
	{
		$id_project = null;
		try {

			$id = $this->input->post('id');
			$pre_selected = $this->input->post('pre_selected');
			$id_project = $this->input->post('id_project');

			$this->validate_level($id_project, array(1, 3, 4));

			$this->load->model("Criteria_Model");
			$this->load->model('User_Model');
			$this->criteria_command_service()->updatePreSelection(
				$id,
				$pre_selected,
				(int) $id_project,
				(string) $this->session->name
			);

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
	public function delete_criteria()
	{
		$id_project = null;
		try {
			$id = $this->input->post('id');
			$id_project = $this->input->post('id_project');

			$this->validate_level($id_project, array(1, 3, 4));

			$this->load->model("Criteria_Model");
			$this->load->model('User_Model');
			$this->criteria_command_service()->deleteCriteria($id, (int) $id_project);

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
	public function edit_criteria()
	{
		$id_project = null;
		try {

			$old_id = $this->input->post('old_id');
			$new_id = $this->input->post('new_id');
			$description = $this->input->post('description');
			$id_project = $this->input->post('id_project');
			$new_type = $this->input->post('new_type');
			$pre_selected = $this->input->post('pre_selected');

			$this->validate_level($id_project, array(1, 3, 4));

			$this->load->model("Criteria_Model");
			$this->load->model('User_Model');
			$this->criteria_command_service()->editCriteria(
				$old_id,
				$new_id,
				$description,
				$pre_selected,
				(int) $id_project,
				$new_type
			);

		} catch (Exception $e) {
			$this->session->set_flashdata('error', $e->getMessage());
			if (is_null($id_project) || empty($id_project)) {
				redirect(base_url());
			} else {
				redirect(base_url('planning/' . $id_project));
			}
		}
	}

	private function criteria_command_service(): CriteriaCommandService
	{
		return new CriteriaCommandService(
			new CodeIgniterCriteriaCommandGateway($this->Criteria_Model),
			new CodeIgniterActivityLogWriter($this->User_Model)
		);
	}
}
