<?php
defined('BASEPATH') or exit('No direct script access allowed');

require_once APPPATH . 'controllers/Pattern_Controller.php';
require_once APPPATH . 'services/CodeIgniterProjectConductingTabReader.php';
require_once APPPATH . 'services/ProjectConductingTabQueryService.php';

/**
 * Handles AJAX requests for each tab on the Conducting page.
 *
 * Each method validates access, fetches only the data its tab needs,
 * and renders the corresponding partial view.
 *
 * @property CI_Loader $load
 * @property CI_Input $input
 * @property Project_Model $Project_Model
 */
class Project_Conducting_Controller extends Pattern_Controller
{
	private function load_project_model_for_tab(int $id): void
	{
		$this->validate_level($id, [1, 2, 3, 4]);
		$this->load->model('Project_Model');
	}

	private function render_ajax_error(Exception $e): void
	{
		http_response_code(403);
		echo '<div class="text-danger">' . htmlspecialchars($e->getMessage()) . '</div>';
	}

	/**
	 * AJAX endpoint — Import tab
	 * URL: /project_conducting/conducting_import?id={id}
	 */
	public function conducting_import_studies()
	{
		$id = $this->input->get('id');
		try {
			$this->load_project_model_for_tab($id);

			$data = $this->tab_query_service()->getImportTab((int) $id);

			$this->render(
				'pages/project/conducting/tabs/tab_import_studies',
				['data' => $data]
			);
		} catch (Exception $e) {
			$this->render_ajax_error($e);
		}
	}

	/**
	 * AJAX endpoint — Study Selection tab
	 * URL: /project_conducting/conducting_selection?id={id}
	 */
	public function conducting_study_selection()
	{
		$id = $this->input->get('id');
		try {
			$this->load_project_model_for_tab($id);

			$data = $this->tab_query_service()->getSelectionTab((int) $id);

			$this->render(
				'pages/project/conducting/tabs/tab_study_selection',
				['data' => $data]
			);
		} catch (Exception $e) {
			$this->render_ajax_error($e);
		}
	}

	/**
	 * AJAX endpoint — Quality Assessment tab
	 * URL: /project_conducting/conducting_quality?id={id}
	 */
	public function conducting_quality_assessment()
	{
		$id = $this->input->get('id');
		try {
			$this->load_project_model_for_tab($id);

			$data = $this->tab_query_service()->getQualityTab((int) $id);

			$this->render(
				'pages/project/conducting/tabs/tab_quality_assessment',
				['data' => $data]
			);
		} catch (Exception $e) {
			$this->render_ajax_error($e);
		}
	}

	/**
	 * AJAX endpoint — Data Extraction tab
	 * URL: /project_conducting/conducting_extraction?id={id}
	 */
	public function conducting_data_extraction()
	{
		$id = $this->input->get('id');
		try {
			$this->load_project_model_for_tab($id);

			$data = $this->tab_query_service()->getExtractionTab((int) $id);

			$this->render(
				'pages/project/conducting/tabs/tab_data_extraction',
				['data' => $data]
			);
		} catch (Exception $e) {
			$this->render_ajax_error($e);
		}
	}

	private function tab_query_service(): ProjectConductingTabQueryService
	{
		return new ProjectConductingTabQueryService(
			new CodeIgniterProjectConductingTabReader($this->Project_Model)
		);
	}
}
