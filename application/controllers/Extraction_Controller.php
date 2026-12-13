<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require_once APPPATH . 'controllers/Pattern_Controller.php';
require_once APPPATH . 'services/extraction/CodeIgniterExtractionAnswerGateway.php';
require_once APPPATH . 'services/extraction/ExtractionAnswerService.php';
require_once APPPATH . 'services/extraction/CodeIgniterExtractionPaperReader.php';
require_once APPPATH . 'services/extraction/ExtractionPaperQueryService.php';
require_once APPPATH . 'services/extraction/CodeIgniterExtractionStatusGateway.php';
require_once APPPATH . 'services/extraction/ExtractionStatusService.php';
require_once APPPATH . 'services/shared/CodeIgniterActivityLogWriter.php';
require_once APPPATH . 'services/extraction/CodeIgniterExtractionPlanningCommandGateway.php';
require_once APPPATH . 'services/extraction/ExtractionPlanningCommandService.php';

class Extraction_Controller extends Pattern_Controller
{
	/**
	 *
	 */
	public function add_question_extraction()
	{
		$id_project = null;
		try {
			$id = $this->input->post('id');
			$desc = $this->input->post('desc');
			$type = $this->input->post('type');
			$id_project = $this->input->post('id_project');

			$this->validate_level($id_project, array(1, 3, 4));

			$this->load->model("Extraction_Model");
			$this->load->model('User_Model');
			$this->planning_command_service()->addQuestion($id, $desc, $type, (int) $id_project);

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
	public function add_option()
	{
		$id_project = null;
		try {
			$id_qe = $this->input->post('id_qe');
			$desc = $this->input->post('desc');
			$id_project = $this->input->post('id_project');

			$this->validate_level($id_project, array(1, 3, 4));

			$this->load->model("Extraction_Model");
			$this->load->model('User_Model');
			$this->planning_command_service()->addOption($id_qe, $desc, (int) $id_project);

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
	public function delete_extraction()
	{
		$id_project = null;
		try {
			$id = $this->input->post('id');
			$id_project = $this->input->post('id_project');

			$this->validate_level($id_project, array(1, 3, 4));

			$this->load->model("Extraction_Model");
			$this->load->model('User_Model');
			$this->planning_command_service()->deleteQuestion($id, (int) $id_project);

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
	public function delete_option()
	{
		$id_project = null;
		try {
			$id_qe = $this->input->post('id_qe');
			$desc = $this->input->post('desc');
			$id_project = $this->input->post('id_project');

			$this->validate_level($id_project, array(1, 3, 4));

			$this->load->model("Extraction_Model");
			$this->load->model('User_Model');
			$this->planning_command_service()->deleteOption($id_qe, $desc, (int) $id_project);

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
	public function edit_de()
	{
		$id_project = null;
		try {
			$id = $this->input->post('id');
			$desc = $this->input->post('desc');
			$type = $this->input->post('type');
			$old_id = $this->input->post('old_id');
			$old_type = $this->input->post('old_type');
			$id_project = $this->input->post('id_project');

			$this->validate_level($id_project, array(1, 3, 4));

			$this->load->model("Extraction_Model");
			$this->load->model('User_Model');
			$this->planning_command_service()->editQuestion($id, $desc, $type, $old_id, $old_type, (int) $id_project);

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
	public function edit_option()
	{
		$id_project = null;
		try {
			$id_qe = $this->input->post('qe');
			$op = $this->input->post('now');
			$old_op = $this->input->post('old');
			$id_project = $this->input->post('id_project');

			$this->validate_level($id_project, array(1, 3, 4));

			$this->load->model("Extraction_Model");
			$this->load->model('User_Model');
			$this->planning_command_service()->editOption($id_qe, $op, $old_op, (int) $id_project);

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
	public function get_paper_ex()
	{
		try {
			$id = $this->input->post('id');
			$id_project = $this->input->post('id_project');

			$this->validate_level($id_project, array(1, 2, 3, 4));

			$this->load->model("Extraction_Model");
			$data = (new ExtractionPaperQueryService(
				new CodeIgniterExtractionPaperReader($this->Extraction_Model)
			))->getPaper((int) $id, (int) $id_project);

			echo json_encode($data);
		} catch (Exception $e) {
			$this->session->set_flashdata('error', $e->getMessage());
			redirect(base_url());
		}
	}

	/**
	 *
	 */
	public function edit_status_ex()
	{
		try {
			$id_paper = $this->input->post('id_paper');
			$id_project = $this->input->post('id_project');
			$status = $this->input->post('status');

			$this->validate_level($id_project, array(1, 3, 4));

			$this->load->model("Extraction_Model");
			$this->status_service()->updateStatus($id_paper, $status, $id_project);

			$activity = "Edited status extraction to paper " . $id_paper;
			$this->insert_log($activity, 3, $id_project);


		} catch (Exception $e) {
			$this->session->set_flashdata('error', $e->getMessage());
		}
	}

	/**
	 *
	 */
	public function edit_txt_qe()
	{
		try {
			$id_paper = $this->input->post('id_paper');
			$id_project = $this->input->post('id_project');
			$id_qe = $this->input->post('id_qe');
			$text = $this->input->post('text');
			$old = $this->input->post('old');

			$this->validate_level($id_project, array(1, 3, 4));

			$this->load->model("Extraction_Model");
			$result = $this->answer_service()->editText($id_paper, $id_qe, $text, $old, $id_project);

			if ($result['change']) {
				$activity = "Edited status extraction to paper " . $id_paper;
				$this->insert_log($activity, 3, $id_project);
			}

			echo json_encode($result);

		} catch (Exception $e) {
			$this->session->set_flashdata('error', $e->getMessage());
		}
	}

	/**
	 *
	 */
	public function edit_op_qe()
	{
		try {
			$id_paper = $this->input->post('id_paper');
			$id_project = $this->input->post('id_project');
			$id_qe = $this->input->post('id_qe');
			$op = $this->input->post('option');
			$old = $this->input->post('old');

			$this->validate_level($id_project, array(1, 3, 4));

			$this->load->model("Extraction_Model");
			$result = $this->answer_service()->editOption($id_paper, $id_qe, $op, $old, $id_project);

			if ($result['change']) {
				$activity = "Edited status extraction to paper " . $id_paper;
				$this->insert_log($activity, 3, $id_project);
			}

			echo json_encode($result);

		} catch (Exception $e) {
			$this->session->set_flashdata('error', $e->getMessage());
		}
	}

	/**
	 *
	 */
	public function edit_check_qe()
	{
		try {
			$id_paper = $this->input->post('id_paper');
			$id_project = $this->input->post('id_project');
			$id_qe = $this->input->post('id_qe');
			$op = $this->input->post('option');
			$old = $this->input->post('old');

			$this->validate_level($id_project, array(1, 3, 4));

			$this->load->model("Extraction_Model");
			$result = $this->answer_service()->editCheck($id_paper, $id_qe, $op, $old, $id_project);

			if ($result['change']) {
				$activity = "Edited status extraction to paper " . $id_paper;
				$this->insert_log($activity, 3, $id_project);
			}

			echo json_encode($result);

		} catch (Exception $e) {
			$this->session->set_flashdata('error', $e->getMessage());
		}
	}

	private function answer_service(): ExtractionAnswerService
	{
		return new ExtractionAnswerService(
			new CodeIgniterExtractionAnswerGateway($this->Extraction_Model)
		);
	}

	private function status_service(): ExtractionStatusService
	{
		return new ExtractionStatusService(
			new CodeIgniterExtractionStatusGateway($this->Extraction_Model)
		);
	}

	private function planning_command_service(): ExtractionPlanningCommandService
	{
		return new ExtractionPlanningCommandService(
			new CodeIgniterExtractionPlanningCommandGateway($this->Extraction_Model),
			new CodeIgniterActivityLogWriter($this->User_Model)
		);
	}

}
