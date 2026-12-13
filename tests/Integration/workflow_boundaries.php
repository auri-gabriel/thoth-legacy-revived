<?php

declare(strict_types=1);

require_once __DIR__ . '/../../application/services/project/access/ProjectAccessService.php';
require_once __DIR__ . '/../../application/services/project/access/CodeIgniterProjectMembershipReader.php';
require_once __DIR__ . '/../../application/services/selection/SelectionConflictReader.php';
require_once __DIR__ . '/../../application/services/selection/CodeIgniterSelectionConflictReader.php';
require_once __DIR__ . '/../../application/services/selection/SelectionConflictQueryService.php';
require_once __DIR__ . '/../../application/services/quality/QualityConflictReader.php';
require_once __DIR__ . '/../../application/services/quality/CodeIgniterQualityConflictReader.php';
require_once __DIR__ . '/../../application/services/quality/QualityConflictQueryService.php';

ob_start();
$_SERVER['REQUEST_URI'] = '/health';
require __DIR__ . '/../../index.php';
ob_end_clean();

$codeIgniter = get_instance();
$codeIgniter->load->model('Project_Model');
$codeIgniter->load->model('Selection_Model');
$codeIgniter->load->model('Quality_Model');

$assert = static function (bool $condition, string $message): void {
	if (!$condition) {
		throw new RuntimeException($message);
	}
};

$paper = $codeIgniter->db
	->select('pd.id_project, papers.id, papers.id_paper')
	->from('project_databases pd')
	->join('bib_upload', 'bib_upload.id_project_database = pd.id_project_database')
	->join('papers', 'papers.id_bib = bib_upload.id_bib')
	->where('papers.status_selection', 1)
	->where('papers.status_qa', 1)
	->order_by('pd.id_project', 'ASC')
	->limit(1)
	->get()
	->row();

$assert($paper !== null, 'Workflow integration check requires an accepted paper.');

$projectId = (int) $paper->id_project;
$paperId = (int) $paper->id;

$otherProject = null;
foreach ($codeIgniter->db->select('id_project')->order_by('id_project', 'ASC')->get('project')->result() as $project) {
	if ((int) $project->id_project === $projectId) {
		continue;
	}

	$hasDatabase = $codeIgniter->db
		->where('id_project', (int) $project->id_project)
		->count_all_results('project_databases') > 0;
	if (!$hasDatabase) {
		continue;
	}

	$belongsToOtherProject = $codeIgniter->db
		->from('project_databases pd')
		->join('bib_upload', 'bib_upload.id_project_database = pd.id_project_database')
		->join('papers', 'papers.id_bib = bib_upload.id_bib')
		->where('pd.id_project', (int) $project->id_project)
		->where('papers.id', $paperId)
		->count_all_results() > 0;

	if (!$belongsToOtherProject) {
		$otherProject = (int) $project->id_project;
		break;
	}
}

$assert($otherProject !== null, 'Workflow integration check requires a project without the selected paper.');

$selection = new SelectionConflictQueryService(
	new CodeIgniterSelectionConflictReader($codeIgniter->Selection_Model)
);
$selectionInProject = $selection->getPaperConflict($paperId, $projectId);
$selectionOutsideProject = $selection->getPaperConflict($paperId, $otherProject);
$assert(isset($selectionInProject['title']), 'Selection conflict reader did not return the project paper.');
$assert(!isset($selectionOutsideProject['title']), 'Selection conflict reader returned a paper outside its project.');

$quality = new QualityConflictQueryService(
	new CodeIgniterQualityConflictReader($codeIgniter->Quality_Model)
);
$qualityInProject = $quality->getPaperConflict($paperId, $projectId);
$qualityOutsideProject = $quality->getPaperConflict($paperId, $otherProject);
$assert(isset($qualityInProject['title']), 'Quality conflict reader did not return the project paper.');
$assert(!isset($qualityOutsideProject['title']), 'Quality conflict reader returned a paper outside its project.');

$extractionCandidates = $codeIgniter->Project_Model->get_papers_ex($projectId);
$candidateIds = array_map(static fn(object $candidate): int => (int) $candidate->get_id(), $extractionCandidates);
$assert(in_array($paperId, $candidateIds, true), 'Extraction candidates do not include the accepted quality paper.');

$nonAcceptedCandidates = 0;
if ($candidateIds !== array()) {
	$nonAcceptedCandidates = $codeIgniter->db
		->from('papers')
		->join('bib_upload', 'bib_upload.id_bib = papers.id_bib')
		->join('project_databases', 'project_databases.id_project_database = bib_upload.id_project_database')
		->where('project_databases.id_project', $projectId)
		->where_in('id', $candidateIds)
		->where('status_qa !=', 1)
		->count_all_results();
}
$assert($nonAcceptedCandidates === 0, 'Extraction candidates include a paper without accepted quality status.');

$member = $codeIgniter->db
	->select('user.email')
	->from('members')
	->join('user', 'user.id_user = members.id_user')
	->where('members.id_project', $projectId)
	->limit(1)
	->get()
	->row();
$assert($member !== null, 'Workflow integration check requires a project member.');

$access = new ProjectAccessService(
	new CodeIgniterProjectMembershipReader($codeIgniter->Project_Model)
);
$memberDecision = $access->decide($member->email, $projectId, array(1, 2, 3, 4));
$assert($memberDecision['authorized'] === true, 'A project member was rejected by export authorization.');

$outsider = null;
foreach ($codeIgniter->db->select('email')->order_by('id_user', 'ASC')->get('user')->result() as $user) {
	$decision = $access->decide($user->email, $projectId, array(1, 2, 3, 4));
	if (!$decision['authorized']) {
		$outsider = $user->email;
		break;
	}
}
$assert($outsider !== null, 'Workflow integration check requires a non-member user.');

fwrite(
	STDOUT,
	"Workflow boundary integration check passed for project {$projectId}, paper {$paperId}, and outsider {$outsider}.\n"
);
