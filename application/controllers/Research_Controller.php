<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require_once APPPATH . 'controllers/Pattern_Controller.php';
require_once APPPATH . 'services/shared/CodeIgniterActivityLogWriter.php';
require_once APPPATH . 'services/project/research/CodeIgniterResearchQuestionCommandGateway.php';
require_once APPPATH . 'services/project/research/ResearchQuestionCommandService.php';

class Research_Controller extends Pattern_Controller
{
	/**
	 *
	 */
	public function add_research_question()
	{
		$id_project = null;
		try {
			$id_rq = $this->input->post('id_rq');
			$description = $this->input->post('description');
			$id_project = $this->input->post('id_project');

			$this->validate_level($id_project, array(1, 3, 4));

			$this->load->model("Research_Model");
			$this->load->model('User_Model');
			$this->question_command_service()->addQuestion($id_rq, $description, (int) $id_project);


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
	public function delete_research_question()
	{
		$id_project = null;
		try {
			$id_rq = $this->input->post('id_rq');
			$id_project = $this->input->post('id_project');

			$this->validate_level($id_project, array(1, 3, 4));

			$this->load->model("Research_Model");
			$this->load->model('User_Model');
			$this->question_command_service()->deleteQuestion($id_rq, (int) $id_project);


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
	public function edit_research_question()
	{
		$id_project = null;
		try {
			$now_id = $this->input->post('now_id');
			$now_question = $this->input->post('now_question');
			$old_id = $this->input->post('old_id');
			$id_project = $this->input->post('id_project');

			$this->validate_level($id_project, array(1, 3, 4));

			$this->load->model("Research_Model");
			$this->load->model('User_Model');
			$this->question_command_service()->editQuestion(
				$now_id,
				$now_question,
				$old_id,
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

	private function question_command_service(): ResearchQuestionCommandService
	{
		return new ResearchQuestionCommandService(
			new CodeIgniterResearchQuestionCommandGateway($this->Research_Model),
			new CodeIgniterActivityLogWriter($this->User_Model)
		);
	}
}
