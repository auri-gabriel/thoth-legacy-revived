<?php

declare(strict_types=1);

define('BASEPATH', __DIR__ . '/../system/');
define('APPPATH', __DIR__ . '/../application/');

require_once APPPATH . 'libraries/domain/Term.php';
require_once APPPATH . 'libraries/RuntimeConfiguration.php';
require_once APPPATH . 'services/PasswordVerifier.php';
require_once APPPATH . 'services/ProjectAuthorization.php';
require_once APPPATH . 'services/ProjectMembershipReader.php';
require_once APPPATH . 'services/ProjectAccessService.php';
require_once APPPATH . 'services/ApplicationError.php';
require_once APPPATH . 'services/CreateProjectInput.php';
require_once APPPATH . 'services/ProjectProtocolGateway.php';
require_once APPPATH . 'services/ProjectProtocolCopier.php';
require_once APPPATH . 'services/ProjectProtocolService.php';
require_once APPPATH . 'services/CodeIgniterProjectProtocolGateway.php';
require_once APPPATH . 'services/ProjectCreationGateway.php';
require_once APPPATH . 'services/ActivityLogWriter.php';
require_once APPPATH . 'services/ProjectCreationService.php';
require_once APPPATH . 'services/CodeIgniterProjectCreationGateway.php';
require_once APPPATH . 'services/CodeIgniterActivityLogWriter.php';
require_once APPPATH . 'services/TransactionRunner.php';
require_once APPPATH . 'services/CodeIgniterTransactionRunner.php';
require_once APPPATH . 'services/ProjectPlanningReader.php';
require_once APPPATH . 'services/CodeIgniterProjectPlanningReader.php';
require_once APPPATH . 'services/ProjectPlanningQueryService.php';
require_once APPPATH . 'services/ProjectOverviewReader.php';
require_once APPPATH . 'services/CodeIgniterProjectOverviewReader.php';
require_once APPPATH . 'services/ProjectOverviewQueryService.php';
require_once APPPATH . 'services/SelectionStatusResolver.php';
require_once APPPATH . 'services/SelectionEvaluationGateway.php';
require_once APPPATH . 'services/CodeIgniterSelectionEvaluationGateway.php';
require_once APPPATH . 'services/SelectionEvaluationService.php';
require_once APPPATH . 'services/QualityScoreCalculator.php';
require_once APPPATH . 'services/QualityEvaluationGateway.php';
require_once APPPATH . 'services/CodeIgniterQualityEvaluationGateway.php';
require_once APPPATH . 'services/QualityEvaluationService.php';
require_once APPPATH . 'services/ExtractionStatusResolver.php';
require_once APPPATH . 'services/ProjectReportingReader.php';
require_once APPPATH . 'services/CodeIgniterProjectReportingReader.php';
require_once APPPATH . 'services/ProjectReportingQueryService.php';
require_once APPPATH . 'services/ProjectExportReader.php';
require_once APPPATH . 'services/ProjectExportQueryService.php';
require_once APPPATH . 'services/CodeIgniterProjectExportReader.php';
require_once APPPATH . 'services/HealthResponse.php';
require_once APPPATH . 'services/exports/LatexExportDataService.php';
