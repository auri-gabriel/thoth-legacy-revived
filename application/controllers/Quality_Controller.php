<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require_once APPPATH . 'controllers/Pattern_Controller.php';
require_once APPPATH . 'services/quality/CodeIgniterQualityEvaluationGateway.php';
require_once APPPATH . 'services/quality/QualityEvaluationService.php';
require_once APPPATH . 'services/quality/CodeIgniterQualityCommandGateway.php';
require_once APPPATH . 'services/quality/QualityCommandService.php';
require_once APPPATH . 'services/shared/CodeIgniterActivityLogWriter.php';
require_once APPPATH . 'services/quality/CodeIgniterQualityPlanningCommandGateway.php';
require_once APPPATH . 'services/quality/QualityPlanningCommandService.php';
require_once APPPATH . 'services/quality/CodeIgniterQualityConflictReader.php';
require_once APPPATH . 'services/quality/QualityConflictQueryService.php';
require_once APPPATH . 'services/quality/CodeIgniterQualityPaperReader.php';
require_once APPPATH . 'services/quality/QualityPaperQueryService.php';

class Quality_Controller extends Pattern_Controller
{
	/**
	 *
	 */
	public function add_qa()
	{
		$id_project = null;
		try {
			$id = $this->input->post('id');
			$qa = $this->input->post('qa');
			$weight = $this->input->post('weight');
			$id_project = $this->input->post('id_project');

			$this->validate_level($id_project, array(1, 3, 4));

			$this->load->model("Quality_Model");
			$this->load->model('User_Model');
			$this->planning_command_service()->addQuestion($id, $qa, $weight, (int) $id_project);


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
	public function delete_qa()
	{

		$id_project = null;
		try {
			$id = $this->input->post('id');
			$id_project = $this->input->post('id_project');

			$this->validate_level($id_project, array(1, 3, 4));

			$this->load->model("Quality_Model");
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
	public function add_score_quality()
	{
		$id_project = null;
		try {
			$score_rule = $this->input->post('score_rule');
			$score = $this->input->post('score');
			$description = $this->input->post('description');
			$id_project = $this->input->post('id_project');
			$id_qa = $this->input->post('id_qa');

			$this->validate_level($id_project, array(1, 3, 4));

			$this->load->model("Quality_Model");
			$this->load->model('User_Model');
			$this->planning_command_service()->addScore($score_rule, $score, $description, (int) $id_project, $id_qa);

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
	public function edit_min_score_qa()
	{
		$id_project = null;
		try {
			$score = $this->input->post('min');
			$id = $this->input->post('qa');
			$id_project = $this->input->post('id_project');

			$this->validate_level($id_project, array(1, 3, 4));

			$this->load->model("Quality_Model");
			$this->load->model('User_Model');
			$this->planning_command_service()->editMinimumQuestionScore($score, $id, (int) $id_project);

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
	public function delete_score_quality()
	{
		$id_project = null;
		try {
			$score = $this->input->post('score');
			$id = $this->input->post('id_qa');
			$id_project = $this->input->post('id_project');

			$this->validate_level($id_project, array(1, 3, 4));

			$this->load->model("Quality_Model");
			$this->load->model('User_Model');
			$this->planning_command_service()->deleteScore($score, $id, (int) $id_project);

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
	public function edit_qa()
	{
		$id_project = null;
		try {
			$id = $this->input->post('id');
			$qa = $this->input->post('qa');
			$weight = $this->input->post('weight');
			$id_project = $this->input->post('id_project');
			$old_id = $this->input->post('old_id');

			$this->validate_level($id_project, array(1, 3, 4));

			$this->load->model("Quality_Model");
			$this->load->model('User_Model');
			$this->planning_command_service()->editQuestion($id, $qa, $weight, $old_id, (int) $id_project);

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
	public function edit_score_quality()
	{
		$id_project = null;
		try {
			$score_rule = $this->input->post('score_rule');
			$old_score_rule = $this->input->post('old_score_rule');
			$score = $this->input->post('score');
			$description = $this->input->post('description');
			$id_project = $this->input->post('id_project');
			$id_qa = $this->input->post('id_qa');

			$this->validate_level($id_project, array(1, 3, 4));

			$this->load->model("Quality_Model");
			$this->load->model('User_Model');
			$this->planning_command_service()->editScore(
				$score_rule,
				$old_score_rule,
				$score,
				$description,
				(int) $id_project,
				$id_qa,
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
	public function add_general_quality_score()
	{
		$id_project = null;
		try {
			$start_interval = $this->input->post('start_interval');
			$id_project = $this->input->post('id_project');
			$end_interval = $this->input->post('end_interval');
			$general_score_desc = $this->input->post('general_score_desc');

			$this->validate_level($id_project, array(1, 3, 4));

			$this->load->model("Quality_Model");
			$this->load->model('User_Model');
			$this->planning_command_service()->addGeneralScore($start_interval, $end_interval, $general_score_desc, (int) $id_project);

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
	public function delete_general_quality_score()
	{
		$id_project = null;
		try {
			$description = $this->input->post('description');
			$id_project = $this->input->post('id_project');

			$this->validate_level($id_project, array(1, 3, 4));

			$this->load->model("Quality_Model");
			$this->load->model('User_Model');
			$this->planning_command_service()->deleteGeneralScore($description, (int) $id_project);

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
	public function edit_general_score()
	{
		$id_project = null;
		try {
			$description = $this->input->post('desc');
			$id_project = $this->input->post('id_project');
			$old_desc = $this->input->post('old_desc');
			$start = $this->input->post('start');
			$end = $this->input->post('end');

			$this->validate_level($id_project, array(1, 3, 4));

			$this->load->model("Quality_Model");
			$this->load->model('User_Model');
			$this->planning_command_service()->editGeneralScore($description, $start, $end, $old_desc, (int) $id_project);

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
	public function edit_min_score()
	{
		$id_project = null;
		try {
			$score = $this->input->post('score');
			$id_project = $this->input->post('id_project');

			$this->validate_level($id_project, array(1, 3, 4));

			$this->load->model("Quality_Model");
			$this->load->model('User_Model');
			$this->planning_command_service()->editMinimumGeneralScore($score, (int) $id_project);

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
	public function get_paper_qa()
	{
		try {
			$id = $this->input->post('id');
			$id_project = $this->input->post('id_project');

			$this->validate_level($id_project, array(1, 2, 3, 4));

			$this->load->model("Quality_Model");
			$data = (new QualityPaperQueryService(
				new CodeIgniterQualityPaperReader($this->Quality_Model)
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
	public function edit_status_qa()
	{
		try {
			$id_paper = $this->input->post('id_paper');
			$id_project = $this->input->post('id_project');
			$status = $this->input->post('status');

			$this->validate_level($id_project, array(1, 3, 4));

			$this->load->model("Quality_Model");
			$this->command_service()->editStatus($id_paper, $status, $id_project);

			$activity = "Edited status quality to paper " . $id_paper;
			$this->insert_log($activity, 3, $id_project);


		} catch (Exception $e) {
			$this->session->set_flashdata('error', $e->getMessage());
		}
	}

	/**
	 *
	 */
	public function evaluation_qa()
	{
		try {
			$id_paper = $this->input->post('id_paper');
			$id_project = $this->input->post('id_project');
			$id_qa = $this->input->post('id_qa');
			$score = $this->input->post('score');

			$this->validate_level($id_project, array(1, 3));

			$this->load->model("Quality_Model");

			$data = (new QualityEvaluationService(
				new CodeIgniterQualityEvaluationGateway($this->Quality_Model)
			))->evaluateMember($id_paper, $id_qa, $score, $id_project);

			$activity = "Selected score " . $score . " to quality question " . $id_qa . " to paper " . $id_paper;
			$this->insert_log($activity, 3, $id_project);
			if ($data['change']) {
				$activity = "Edited status quality to paper " . $id_paper;
				$this->insert_log($activity, 3, $id_project);
			}

			echo json_encode($data);
		} catch (Exception $e) {
			$this->session->set_flashdata('error', $e->getMessage());
		}
	}

	/**
	 *
	 */
	public function evaluation_qa_conf()
	{
		try {
			$id_paper = $this->input->post('id_paper');
			$id_project = $this->input->post('id_project');
			$id_qa = $this->input->post('id_qa');
			$score = $this->input->post('score');

			$this->validate_level($id_project, array(1, 3, 4));

			$this->load->model("Quality_Model");

			$data = (new QualityEvaluationService(
				new CodeIgniterQualityEvaluationGateway($this->Quality_Model)
			))->evaluateConflict($id_paper, $id_qa, $score, $id_project);

			$activity = "Selected score " . $score . " to quality question " . $id_qa . " to paper " . $id_paper;
			$this->insert_log($activity, 3, $id_project);
			if ($data['change']) {
				$activity = "Edited status quality to paper " . $id_paper;
				$this->insert_log($activity, 3, $id_project);
			}

			echo json_encode($data);
		} catch (Exception $e) {
			$this->session->set_flashdata('error', $e->getMessage());
		}
	}

	/**
	 *
	 */
	public function update_note_qa()
	{
		try {
			$id_paper = $this->input->post('id_paper');
			$id_project = $this->input->post('id_project');
			$note = $this->input->post('note');

			$this->validate_level($id_project, array(1, 2, 3, 4));

			$this->load->model("Quality_Model");
			$this->command_service()->updateNote($id_paper, $note, $id_project);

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

			$this->load->model("Quality_Model");
			$data = (new QualityConflictQueryService(
				new CodeIgniterQualityConflictReader($this->Quality_Model)
			))->getPaperConflict($id, $id_project);

			echo json_encode($data);
		} catch (Exception $e) {
			$this->session->set_flashdata('error', $e->getMessage());
			redirect(base_url());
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

			$this->load->model("Quality_Model");
			$this->command_service()->resolveConflict($id_paper, $status, $id_project);

			$activity = "Resolved conflict to paper " . $id_paper;
			$this->insert_log($activity, 3, $id_project);
		} catch (Exception $e) {
			$this->session->set_flashdata('error', $e->getMessage());
		}
	}

	private function command_service(): QualityCommandService
	{
		return new QualityCommandService(
			new CodeIgniterQualityCommandGateway($this->Quality_Model)
		);
	}

	private function planning_command_service(): QualityPlanningCommandService
	{
		return new QualityPlanningCommandService(
			new CodeIgniterQualityPlanningCommandGateway($this->Quality_Model),
			new CodeIgniterActivityLogWriter($this->User_Model)
		);
	}
}

