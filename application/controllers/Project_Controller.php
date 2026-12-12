<?php
defined('BASEPATH') or exit('No direct script access allowed');

require_once APPPATH . 'controllers/Pattern_Controller.php';
require_once APPPATH . 'services/CodeIgniterActivityLogWriter.php';
require_once APPPATH . 'services/CodeIgniterProjectCreationGateway.php';
require_once APPPATH . 'services/CodeIgniterProjectProtocolGateway.php';
require_once APPPATH . 'services/ProjectCreationService.php';
require_once APPPATH . 'services/CodeIgniterProjectCreationSourceReader.php';
require_once APPPATH . 'services/ProjectCreationSourceQueryService.php';
require_once APPPATH . 'services/CodeIgniterTransactionRunner.php';
require_once APPPATH . 'services/CodeIgniterProjectOverviewReader.php';
require_once APPPATH . 'services/CodeIgniterProjectPlanningReader.php';
require_once APPPATH . 'services/ProjectOverviewQueryService.php';
require_once APPPATH . 'services/ProjectPlanningQueryService.php';
require_once APPPATH . 'services/CodeIgniterProjectReportingReader.php';
require_once APPPATH . 'services/ProjectReportingQueryService.php';
require_once APPPATH . 'services/CodeIgniterSelectionConflictReader.php';
require_once APPPATH . 'services/SelectionConflictQueryService.php';
require_once APPPATH . 'services/CodeIgniterQualityConflictReader.php';
require_once APPPATH . 'services/QualityConflictQueryService.php';
require_once APPPATH . 'services/CodeIgniterProjectConductingReader.php';
require_once APPPATH . 'services/ProjectConductingQueryService.php';
require_once APPPATH . 'services/CodeIgniterProjectReviewReader.php';
require_once APPPATH . 'services/ProjectReviewQueryService.php';
require_once APPPATH . 'services/CodeIgniterProjectExportReader.php';
require_once APPPATH . 'services/ProjectExportQueryService.php';
require_once APPPATH . 'services/CodeIgniterProjectAdministrationReader.php';
require_once APPPATH . 'services/ProjectAdministrationQueryService.php';
require_once APPPATH . 'services/CodeIgniterProjectAdministrationCommandGateway.php';
require_once APPPATH . 'services/ProjectAdministrationCommandService.php';

/**
 * @property CI_Loader $load
 * @property CI_Input $input
 * @property CI_Session $session
 * @property Project_Model $Project_Model
 * @property Selection_Model $Selection_Model
 * @property Quality_Model $Quality_Model
 * @property User_Model $User_Model
 */
class Project_Controller extends Pattern_Controller
{

	public function __construct()
	{
		parent::__construct();
	}

	/**
	 * Project overview page
	 * URL: /projects/{id}
	 */
	public function open($id)
	{
		try {
			$this->validate_level($id, [1, 2, 3, 4]);
			$this->load->model('Project_Model');

			$data = (new ProjectOverviewQueryService(
				new CodeIgniterProjectOverviewReader($this->Project_Model)
			))->get((int) $id);

			$this->render(
				'pages/project/index',
				['data' => $data]
			);
		} catch (Exception $e) {
			$this->session->set_flashdata('error', $e->getMessage());
			redirect(base_url());
		}
	}

	/**
	 * Planning page
	 * URL: /project/planning/{id}
	 */
	public function planning($id)
	{
		try {
			$this->validate_level($id, [1, 2, 3, 4]);
			$this->load->model('Project_Model');

			$data = (new ProjectPlanningQueryService(
				new CodeIgniterProjectPlanningReader($this->Project_Model)
			))->get((int) $id);

			$this->render(
				'pages/project/planning/index',
				['data' => $data]
			);
		} catch (Exception $e) {
			$this->session->set_flashdata('error', $e->getMessage());
			redirect(base_url());
		}
	}

	/**
	 * Conducting page
	 * Note: the conducting view includes all tab partials server-side,
	 * so all tab data must be fetched here upfront.
	 * URL: /project/conducting/{id}
	 */
	public function conducting($id)
	{
		try {
			$this->validate_level($id, [1, 2, 3, 4]);
			$this->load->model('Project_Model');

			$data = (new ProjectConductingQueryService(
				new CodeIgniterProjectConductingReader($this->Project_Model)
			))->get((int) $id);

			$this->render(
				'pages/project/conducting/index',
				['data' => $data]
			);
		} catch (Throwable $e) {
			show_error($e->getMessage());
		}
	}

	/**
	 * Reporting page
	 * URL: /project/reporting/{id}
	 */
	public function reporting($id)
	{
		try {
			$this->validate_level($id, [1, 2, 3, 4]);
			$this->load->model('Project_Model');


			$data = (new ProjectReportingQueryService(
				new CodeIgniterProjectReportingReader($this->Project_Model)
			))->get((int) $id);

			$this->render(
				'pages/project/reporting/index',
				['data' => $data]
			);
		} catch (Exception $e) {
			$this->session->set_flashdata('error', $e->getMessage());
			redirect(base_url());
		}
	}

	/**
	 * Review study selection page
	 * URL: /project/review_study_selection/{id}
	 */
	public function review_study_selection($id)
	{
		try {
			$this->validate_level($id, [1, 2, 3, 4]);
			$this->load->model('Project_Model');
			$this->load->model('Selection_Model');
			$this->load->model('Quality_Model');

			$data = (new ProjectReviewQueryService(new CodeIgniterProjectReviewReader(
				$this->Project_Model,
				new SelectionConflictQueryService(
				new CodeIgniterSelectionConflictReader($this->Selection_Model)
				),
				new QualityConflictQueryService(
					new CodeIgniterQualityConflictReader($this->Quality_Model)
				)
			)))->getSelectionReview((int) $id);

			$this->render(
				'pages/project/reviewer/study_selection',
				['data' => $data]
			);
		} catch (Exception $e) {
			$this->session->set_flashdata('error', $e->getMessage());
			redirect(base_url());
		}
	}

	/**
	 * Review quality assessment page
	 * URL: /project/review_qa/{id}
	 */
	public function review_qa($id)
	{
		try {
			$this->validate_level($id, [1, 2, 3, 4]);
			$this->load->model('Project_Model');
			$this->load->model('Selection_Model');
			$this->load->model('Quality_Model');

			$data = (new ProjectReviewQueryService(new CodeIgniterProjectReviewReader(
				$this->Project_Model,
				new SelectionConflictQueryService(
					new CodeIgniterSelectionConflictReader($this->Selection_Model)
				),
				new QualityConflictQueryService(
					new CodeIgniterQualityConflictReader($this->Quality_Model)
				)
			)))->getQualityReview((int) $id);

			$this->render(
				'pages/project/reviewer/quality_assessment',
				['data' => $data]
			);
		} catch (Exception $e) {
			$this->session->set_flashdata('error', $e->getMessage());
			redirect(base_url());
		}
	}

	/**
	 * Export page
	 * URL: /project/export/{id}
	 */
	public function export($id)
	{
		try {
			$this->validate_level($id, [1, 2, 3, 4]);
			$this->load->model('Project_Model');

			$data['project'] = (new ProjectExportQueryService(
				new CodeIgniterProjectExportReader($this->Project_Model)
			))->getDocxProject((int) $id);

			$this->render(
				'pages/project/export',
				['data' => $data]
			);
		} catch (Exception $e) {
			$this->session->set_flashdata('error', $e->getMessage());
			redirect(base_url());
		}
	}

	/**
	 * New project page
	 * URL: /project/new_project
	 */
	public function new_project()
	{
		try {
			$this->logged_in();
			$this->load->model('User_Model');

			$data['projects'] = (new ProjectCreationSourceQueryService(
				new CodeIgniterProjectCreationSourceReader($this->User_Model)
			))->getAvailableProjects($this->session->email);

			$this->render(
				'pages/project/new',
				['data' => $data]
			);
		} catch (Exception $e) {
			$this->session->set_flashdata('error', $e->getMessage());
			redirect(base_url());
		}
	}

	/**
	 * Edit project page
	 * URL: /project/edit/{id}
	 */
	public function edit($id)
	{
		try {
			$this->validate_level($id, [1]);
			$this->load->model('Project_Model');

			$data['project'] = (new ProjectAdministrationQueryService(
				new CodeIgniterProjectAdministrationReader($this->Project_Model)
			))->getEditProject((int) $id);

			$this->render(
				'pages/project/edit',
				['data' => $data]
			);
		} catch (Exception $e) {
			$this->session->set_flashdata('error', $e->getMessage());
			redirect(base_url());
		}
	}

	/**
	 * Add research members page
	 * URL: /project/add_research/{id}
	 */
	public function add_member($id)
	{
		try {
			$this->validate_level($id, [1]);
			$this->load->model('Project_Model');

			$data = (new ProjectAdministrationQueryService(
				new CodeIgniterProjectAdministrationReader($this->Project_Model)
			))->getMembersPage((int) $id);

			$this->render(
				'pages/project/add_member',
				['data' => $data]
			);
		} catch (Exception $e) {
			$this->session->set_flashdata('error', $e->getMessage());
			redirect(base_url());
		}
	}

    // -------------------------------------------------------------------------
    // POST actions
    // -------------------------------------------------------------------------

	/**
	 * Handle project creation form submission
	 * URL: /project/created_project
	 */
	public function created_project()
	{
		try {
			$this->logged_in();

			$title       = $this->input->post('title');
			$description = $this->input->post('description');
			$objectives  = $this->input->post('objectives');
			$protocol    = $this->input->post('protocol');

			$this->load->model('Project_Model');
			$this->load->model('User_Model');

			$input = new CreateProjectInput(
				$title,
				$description,
				$objectives,
				$protocol === '' ? null : (int) $protocol
			);

			$service = new ProjectCreationService(
				new CodeIgniterProjectCreationGateway($this->Project_Model),
				new ProjectProtocolService(new CodeIgniterProjectProtocolGateway($this)),
				new CodeIgniterActivityLogWriter($this->User_Model),
				new CodeIgniterTransactionRunner($this->db)
			);
			$id_project = $service->create($input, $this->session->email);

			redirect('projects/' . $id_project);
		} catch (Exception $e) {
			$this->session->set_flashdata('error', $e->getMessage());
			redirect(base_url());
		}
	}

	/**
	 * Handle project edit form submission
	 * URL: /project/edited_project
	 */
	public function edited_project()
	{
		try {
			$id_project  = $this->input->post('id_project');
			$title       = $this->input->post('title');
			$description = $this->input->post('description');
			$objectives  = $this->input->post('objectives');

			$this->validate_level($id_project, [1]);
			$this->load->model('Project_Model');
			$this->load->model('User_Model');

			$this->administration_command_service()->editProject(
				(string) $title,
				(string) $description,
				(string) $objectives,
				(int) $id_project
			);
		} catch (Exception $e) {
			$this->session->set_flashdata('error', $e->getMessage());
			redirect(base_url());
		}
	}

	/**
	 * Handle project deletion
	 * URL: /project/deleted_project
	 */
	public function deleted_project()
	{
		try {
			$id_project = $this->input->post('id_project');

			$this->validate_level($id_project, [1]);
			$this->load->model('Project_Model');
			$this->load->model('User_Model');

			$this->administration_command_service()->deleteProject((int) $id_project);
		} catch (Exception $e) {
			$this->session->set_flashdata('error', $e->getMessage());
			redirect(base_url());
		}
	}

	private function administration_command_service(): ProjectAdministrationCommandService
	{
		return new ProjectAdministrationCommandService(
			new CodeIgniterProjectAdministrationCommandGateway($this->Project_Model),
			new CodeIgniterActivityLogWriter($this->User_Model)
		);
	}
}
