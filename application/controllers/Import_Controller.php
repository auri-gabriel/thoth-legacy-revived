<?php

require_once APPPATH . 'controllers/Pattern_Controller.php';
require_once APPPATH . 'services/shared/CodeIgniterActivityLogWriter.php';
require_once APPPATH . 'services/project/import/CodeIgniterImportCommandGateway.php';
require_once APPPATH . 'services/project/import/ImportCommandService.php';

class Import_Controller extends Pattern_Controller
{
	/**
	 *
	 */
	public function bib_upload()
	{
		try {
			$papers = $this->input->post('papers');
			$database = $this->input->post('database');
			$id_project = $this->input->post('id_project');
			$name = $this->input->post('name');

			$this->validate_level($id_project, array(1, 3));

			$this->load->model("Import_Model");
			$this->load->model('User_Model');
			$this->import_command_service()->uploadBibliography($papers, $database, $name, (int) $id_project);

		} catch (Exception $e) {
			$this->session->set_flashdata('error', $e->getMessage());
			redirect(base_url());
		}

	}

	/**
	 *
	 */
	public function delete_bib()
	{
		try {
			$database = $this->input->post('database');
			$id_project = $this->input->post('id_project');
			$name = $this->input->post('name');

			$this->validate_level($id_project, array(1, 3));

			$this->load->model("Import_Model");
			$this->load->model('User_Model');
			$papers = $this->import_command_service()->deleteBibliography($database, $name, (int) $id_project);
			echo $papers;
		} catch (Exception $e) {
			$this->session->set_flashdata('error', $e->getMessage());
			redirect(base_url());
		}

	}
	private function import_command_service(): ImportCommandService
	{
		return new ImportCommandService(
			new CodeIgniterImportCommandGateway($this->Import_Model),
			new CodeIgniterActivityLogWriter($this->User_Model)
		);
	}
}
