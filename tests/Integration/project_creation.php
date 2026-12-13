<?php

declare(strict_types=1);

require_once __DIR__ . '/../../application/services/shared/TransactionRunner.php';
require_once __DIR__ . '/../../application/services/shared/ActivityLogWriter.php';
require_once __DIR__ . '/../../application/services/project/protocol/ProjectProtocolCopier.php';
require_once __DIR__ . '/../../application/services/project/creation/CreateProjectInput.php';
require_once __DIR__ . '/../../application/services/project/creation/ProjectCreationGateway.php';
require_once __DIR__ . '/../../application/services/project/creation/ProjectCreationService.php';
require_once __DIR__ . '/../../application/services/project/creation/CodeIgniterProjectCreationGateway.php';
require_once __DIR__ . '/../../application/services/shared/CodeIgniterActivityLogWriter.php';

ob_start();
$_SERVER['REQUEST_URI'] = '/health';
require __DIR__ . '/../../index.php';
ob_end_clean();

$codeIgniter = get_instance();
$codeIgniter->load->model('Project_Model');
$codeIgniter->load->model('User_Model');

$user = $codeIgniter->db
	->select('id_user, email')
	->from('user')
	->order_by('id_user', 'ASC')
	->limit(1)
	->get()
	->row();

if (!$user) {
	fwrite(STDERR, "Integration check requires at least one user.\n");
	exit(1);
}

$codeIgniter->session->set_userdata('email', $user->email);

$title = 'Integration Project ' . bin2hex(random_bytes(6));
$transaction = new class($codeIgniter->db, $title, (int) $user->id_user) implements TransactionRunner {
	public function __construct(
		private object $database,
		private string $expectedTitle,
		private int $expectedUserId
	)
	{
	}

	public function run(callable $operation): mixed
	{
		$this->database->trans_begin();

		try {
			$result = $operation();
			if (!$this->database->trans_status()) {
				throw new RuntimeException('Project creation transaction failed.');
			}

			$project = $this->database
				->where('id_project', $result)
				->get('project')
				->row();
			$member = $this->database
				->where('id_project', $result)
				->where('id_user', $this->expectedUserId)
				->where('level', 1)
				->get('members')
				->row();

			if (!$project || $project->title !== $this->expectedTitle || !$member) {
				throw new RuntimeException('Project creation integration check did not observe the expected project and owner membership inside the transaction.');
			}

			$this->database->trans_rollback();

			return $result;
		} catch (Throwable $exception) {
			$this->database->trans_rollback();
			throw $exception;
		}
	}
};

$protocol = new class implements ProjectProtocolCopier {
	public function copy(int $sourceId, int $targetId): void
	{
		throw new LogicException('Protocol copying is not part of this integration case.');
	}
};

$projectId = (new ProjectCreationService(
	new CodeIgniterProjectCreationGateway($codeIgniter->Project_Model),
	$protocol,
	new CodeIgniterActivityLogWriter($codeIgniter->User_Model),
	$transaction
))->create(
	new CreateProjectInput($title, 'Integration description', 'Integration objectives'),
	(string) $user->email
);

$persistedAfterRollback = $codeIgniter->db
	->where('title', $title)
	->count_all_results('project');

if ($persistedAfterRollback !== 0) {
	fwrite(STDERR, "Project creation integration check left data behind after rollback.\n");
	exit(1);
}

fwrite(STDOUT, "Project creation integration check passed and rolled back project {$projectId}.\n");
