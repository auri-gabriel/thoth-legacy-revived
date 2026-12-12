<?php
defined('BASEPATH') or exit('No direct script access allowed');

require_once APPPATH . 'controllers/Pattern_Controller.php';
require_once APPPATH . 'services/exports/LatexExportService.php';
require_once APPPATH . 'services/exports/LatexExportDataService.php';
require_once APPPATH . 'services/exports/BibExportService.php';
require_once APPPATH . 'services/exports/DocxExportService.php';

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

            $project = $this->Project_Model->get_project_export($id_project);

            $service = new DocxExportService();
            $service->generate($project, $id_project);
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

            $project = $this->Project_Model->get_project_export_latex($id_project);

            // Some steps require extra data fetched here to keep services stateless
            $extra = (new LatexExportDataService())->load(
                $this->Project_Model,
                (int) $id_project,
                is_array($steps) ? $steps : array()
            );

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

            $papers = $this->Project_Model->export_bib($id_project, $step);

            $service = new BibExportService();
            echo $service->generate($papers);
        } catch (Exception $e) {
            $this->session->set_flashdata('error', $e->getMessage());
            redirect(base_url());
        }
    }

}
