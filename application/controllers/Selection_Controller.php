<?php

defined('BASEPATH') OR exit('No direct script access allowed');

require_once APPPATH . 'controllers/Pattern_Controller.php';
require_once APPPATH . 'services/SelectionStatusResolver.php';
require_once APPPATH . 'services/CodeIgniterSelectionEvaluationGateway.php';
require_once APPPATH . 'services/SelectionEvaluationService.php';

class Selection_Controller extends Pattern_Controller
{
	/**
	 *
	 */
	public function edit_status_selection()
	{
		try {
			$id_paper = $this->input->post('id_paper');
			$id_project = $this->input->post('id_project');
			$status = $this->input->post('status');

			$this->validate_level($id_project, array(1, 3, 4));

			$this->load->model("Selection_Model");
			$this->Selection_Model->edit_status_selection($id_paper, $status, $id_project);

			$activity = "Edited status selection to paper " . $id_paper;
			$this->insert_log($activity, 3, $id_project);
		} catch (Exception $e) {
			$this->session->set_flashdata('error', $e->getMessage());
		}
	}

	/**
	 *
	 */
	public function edit_status_selection_papers()
	{
		try {
			$ids_paper = $this->input->post('ids_paper');
			$id_project = $this->input->post('id_project');
			$status = $this->input->post('status');

			$this->validate_level($id_project, array(1, 3, 4));

			$this->load->model("Selection_Model");
			$this->Selection_Model->edit_status_selection_papers($ids_paper, $status, $id_project);

			$activity = "Edited status selection " . sizeof($ids_paper) . " papers";
			$this->insert_log($activity, 3, $id_project);

		} catch (Exception $e) {
			$this->session->set_flashdata('error', $e->getMessage());
		}
	}

	/**
	 *
	 */
	public function edit_status_paper()
	{
		try {
			$id_paper = $this->input->post('id_paper');
			$id_project = $this->input->post('id_project');
			$status = $this->input->post('status');

			$this->validate_level($id_project, array(1, 3, 4));

			$this->load->model("Selection_Model");
			$this->Selection_Model->edit_status_paper($id_paper, $status, $id_project);

			$activity = "Resolved conflict to paper " . $id_paper;
			$this->insert_log($activity, 3, $id_project);
		} catch (Exception $e) {
			$this->session->set_flashdata('error', $e->getMessage());
		}
	}

	/**
	 *
	 */
	public function evaluation_criteria()
	{
		try {
			$id_paper = $this->input->post('id_paper');
			$id_project = $this->input->post('id_project');
			$id_criteria = $this->input->post('id');
			$selected = $this->input->post('selected');
			$old_status = $this->input->post('old_status');

			$this->validate_level($id_project, array(1, 3));

			$this->load->model("Selection_Model");
			$isSelected = $selected === "true";
			$activity = ($isSelected ? "Selected" : "Deselected") . " criteria " . $id_criteria . " to paper " . $id_paper;
			$this->insert_log($activity, 3, $id_project);

			$data = (new SelectionEvaluationService(
				new CodeIgniterSelectionEvaluationGateway($this->Selection_Model),
				new SelectionStatusResolver()
			))->evaluate($id_paper, $id_criteria, $id_project, $isSelected, $old_status);

			echo json_encode($data);
		} catch (Exception $e) {
			$this->session->set_flashdata('error', $e->getMessage());
		}
	}

	/**
	 *
	 */
	public function update_note_selection()
	{
		try {
			$id_paper = $this->input->post('id_paper');
			$id_project = $this->input->post('id_project');
			$note = $this->input->post('note');

			$this->validate_level($id_project, array(1, 2, 3, 4));

			$this->load->model("Selection_Model");
			$this->Selection_Model->update_note_selection($id_paper, $note, $id_project);

			$activity = "Update note to paper " . $id_paper;
			$this->insert_log($activity, 3, $id_project);


		} catch (Exception $e) {
			$this->session->set_flashdata('error', $e->getMessage());
		}
	}

	/**
	 *
	 */
	public function get_paper_conflict()
	{
		try {
			$id = $this->input->post('id');
			$id_project = $this->input->post('id_project');

			$this->validate_level($id_project, array(1, 2, 3, 4));

			$this->load->model("Selection_Model");
			$data = $this->Selection_Model->get_paper_conflict($id, $id_project);

			echo json_encode($data);
		} catch (Exception $e) {
			$this->session->set_flashdata('error', $e->getMessage());
			redirect(base_url());
		}
	}

	/**
	 *
	 */
	public function get_paper_selection()
	{
		try {
			$id = $this->input->post('id');
			$id_project = $this->input->post('id_project');

			$this->validate_level($id_project, array(1, 2, 3, 4));

			$this->load->model("Selection_Model");
			$data = $this->Selection_Model->get_paper_selection($id, $id_project);

			echo json_encode($data);
		} catch (Exception $e) {
			$this->session->set_flashdata('error', $e->getMessage());
			redirect(base_url());
		}
	}
}
