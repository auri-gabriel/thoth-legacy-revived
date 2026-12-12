<?php
defined('BASEPATH') or exit('No direct script access allowed');

require_once APPPATH . 'controllers/Pattern_Controller.php';
require_once APPPATH . 'services/exports/LatexExportService.php';
require_once APPPATH . 'services/exports/LatexExportDataService.php';
require_once APPPATH . 'services/exports/BibExportService.php';
require_once APPPATH . 'services/exports/DocxExportService.php';
require_once APPPATH . 'services/CodeIgniterProjectExportReader.php';
require_once APPPATH . 'services/ProjectExportQueryService.php';

/**
* Handles all project export actions: DOCX, LaTeX, and BibTeX.
*
* This controller is intentionally thin — it only validates access,
* fetches data from the model, and delegates rendering to the
* appropriate export service.
*
* @property CI_Loader $load
* @property CI_Input $input
* @property CI_Session $session
* @property Project_Model $Project_Model
*/
class Project_Export_Controller extends Pattern_Controller
{
	/**
	* Export project protocol as a DOCX file
	* URL: /project_export/export_doc
	* POST: id_project
	*/
	public function export_doc()
	{
		try {
			$id_project = $this->input->post('id_project');

			$this->validate_level($id_project, [1, 2, 3, 4]);
			$this->load->model('Project_Model');

			$query = new ProjectExportQueryService(
				new CodeIgniterProjectExportReader($this->Project_Model)
			);
			$project = $query->getDocxProject((int) $id_project);

			$service = new DocxExportService();
			$path = $service->generate($project, (int) $id_project);
			$this->output
				->set_content_type('application/vnd.openxmlformats-officedocument.wordprocessingml.document')
				->set_header('Content-Disposition: attachment; filename="P' . (int) $id_project . '.docx"')
				->set_output(file_get_contents($path));

			if (dirname($path) === rtrim(sys_get_temp_dir(), DIRECTORY_SEPARATOR)) {
				unlink($path);
			}
		} catch (Exception $e) {
			$this->session->set_flashdata('error', $e->getMessage());
			redirect(base_url());
		}
	}

	/**
	* Export selected sections as a LaTeX document
	* URL: /project_export/export_latex
	* POST: id_project, steps[]
	*/
	public function export_latex()
	{
		try {
			$id_project = $this->input->post('id_project');
			$steps      = $this->input->post('steps');

			$this->validate_level($id_project, [1, 3, 4]);
			$this->load->model('Project_Model');

			$query = new ProjectExportQueryService(
				new CodeIgniterProjectExportReader($this->Project_Model)
			);
			$steps = is_array($steps) ? $steps : array();
			$project = $query->getLatexProject((int) $id_project);
			$extra = $query->getLatexExtra((int) $id_project, $steps);

			$service = new LatexExportService();
			echo $service->generate($project, $steps, $extra);
		} catch (Exception $e) {
			$this->session->set_flashdata('error', $e->getMessage());
			redirect(base_url());
		}
	}

	/**
	* Export papers as a BibTeX file
	* URL: /project_export/export_bib
	* POST: id_project, step
	*/
	public function export_bib()
	{
		try {
			$id_project = $this->input->post('id_project');
			$step       = $this->input->post('step');

			$this->validate_level($id_project, [1, 2, 3, 4]);
			$this->load->model('Project_Model');

			$query = new ProjectExportQueryService(
				new CodeIgniterProjectExportReader($this->Project_Model)
			);
			$papers = $query->getBibPapers((int) $id_project, $step);

			$service = new BibExportService();
			echo $service->generate($papers);
		} catch (Exception $e) {
			$this->session->set_flashdata('error', $e->getMessage());
			redirect(base_url());
		}
	}

}
