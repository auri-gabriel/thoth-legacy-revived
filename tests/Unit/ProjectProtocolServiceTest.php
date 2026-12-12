<?php

declare(strict_types=1);

final class ProtocolCopyTestEnvironment
{
    public static object $instance;
}

function &get_instance(): object
{
    return ProtocolCopyTestEnvironment::$instance;
}

class ProtocolCopyRecorder
{
    /** @var array<int, array{method: string, arguments: array}> */
    public array $calls = array();

    public function __call(string $method, array $arguments): mixed
    {
        $this->calls[] = array('method' => $method, 'arguments' => $arguments);

        return null;
    }
}

final class ProjectProtocolModelRecorder extends ProtocolCopyRecorder
{
    public function __construct(private object $source)
    {
    }

    public function get_project_planning(int $projectId): object
    {
        $this->calls[] = array('method' => 'get_project_planning', 'arguments' => array($projectId));

        return $this->source;
    }

    public function get_id_database(string $name): int
    {
        $this->calls[] = array('method' => 'get_id_database', 'arguments' => array($name));

        return 10;
    }

    public function get_id_project_database(int $databaseId, int $projectId): int
    {
        $this->calls[] = array('method' => 'get_id_project_database', 'arguments' => array($databaseId, $projectId));

        return 11;
    }
}

final class ProtocolCopyLoader
{
    public function __construct(private object $client)
    {
    }

    public function model(string $name): void
    {
        $this->client->loadedModels[] = $name;
    }
}

final class ProjectProtocolServiceTest extends PHPUnit\Framework\TestCase
{
    public function testCopyMapsPlanningSectionsToTargetProject(): void
    {
        require_once APPPATH . 'services/ProjectProtocolService.php';

        $source = new class {
            public function get_domains(): array { return array('Software'); }
            public function get_languages(): array { return array('English'); }
            public function get_study_types(): array { return array('Experiment'); }
            public function get_keywords(): array { return array('legacy'); }
            public function get_start_date(): string { return '2024-01-01'; }
            public function get_end_date(): string { return '2024-12-31'; }
            public function get_research_questions(): array { return array(new class {
                public function get_id(): string { return 'RQ1'; }
                public function get_description(): string { return 'Question'; }
            }); }
            public function get_databases(): array { return array(new class {
                public function get_name(): string { return 'Scopus'; }
            }); }
            public function get_terms(): array { return array(new class {
                public function get_description(): string { return 'systematic'; }
                public function get_synonyms(): array { return array('review'); }
            }); }
            public function get_search_strings(): array { return array(new class {
                public function get_description(): string { return 'systematic review'; }
                public function get_database(): object { return new class {
                    public function get_name(): string { return 'Scopus'; }
                }; }
            }); }
            public function get_search_strategy(): string { return 'AND'; }
            public function get_inclusion_rule(): string { return 'All'; }
            public function get_exclusion_rule(): string { return 'Any'; }
            public function get_inclusion_criteria(): array { return array(new class {
                public function get_id(): string { return 'I1'; }
                public function get_description(): string { return 'Relevant'; }
                public function get_pre_selected(): bool { return true; }
            }); }
            public function get_exclusion_criteria(): array { return array(new class {
                public function get_id(): string { return 'E1'; }
                public function get_description(): string { return 'Duplicate'; }
                public function get_pre_selected(): bool { return false; }
            }); }
            public function get_quality_scores(): array { return array(new class {
                public function get_start_interval(): int { return 0; }
                public function get_end_interval(): int { return 10; }
                public function get_description(): string { return 'Approved'; }
            }); }
            public function get_score_min(): object { return new class {
                public function get_description(): string { return '5'; }
            }; }
            public function get_questions_quality(): array { return array(new class {
                public function get_id(): string { return 'Q1'; }
                public function get_description(): string { return 'Quality'; }
                public function get_weight(): int { return 1; }
                public function get_scores(): array { return array(new class {
                    public function get_score_rule(): string { return 'yes'; }
                    public function get_score(): int { return 1; }
                    public function get_description(): string { return 'Yes'; }
                }); }
                public function get_min_to_approve(): object { return new class {
                    public function get_score(): int { return 1; }
                }; }
            }); }
            public function get_questions_extraction(): array { return array(new class {
                public function get_id(): string { return 'X1'; }
                public function get_description(): string { return 'Result'; }
                public function get_type(): string { return 'Text'; }
                public function get_options(): array { return array(); }
            }); }
        };

        $client = new class($source) {
            public array $loadedModels = array();
            public ProjectProtocolModelRecorder $Project_Model;
            public ProtocolCopyRecorder $Overall_Model;
            public ProtocolCopyRecorder $Research_Model;
            public ProtocolCopyRecorder $Database_Model;
            public ProtocolCopyRecorder $Search_String_Model;
            public ProtocolCopyRecorder $Criteria_Model;
            public ProtocolCopyRecorder $Quality_Model;
            public ProtocolCopyRecorder $Extraction_Model;

            public function __construct(private object $source)
            {
                $this->load = new ProtocolCopyLoader($this);
                $this->Project_Model = new ProjectProtocolModelRecorder($source);
                foreach (array('Overall_Model', 'Research_Model', 'Database_Model', 'Search_String_Model', 'Criteria_Model', 'Quality_Model', 'Extraction_Model') as $model) {
                    $this->{$model} = new ProtocolCopyRecorder();
                }
            }

            public ProtocolCopyLoader $load;

        };

        ProtocolCopyTestEnvironment::$instance = $client;

        (new ProjectProtocolService())->copy(3, 9);

        self::assertContains('Project_Model', $client->loadedModels);
        self::assertContains('Overall_Model', $client->loadedModels);
        self::assertContains('Extraction_Model', $client->loadedModels);
        self::assertSame('add_domain', $client->Overall_Model->calls[0]['method']);
        self::assertSame(array('Software', 9), $client->Overall_Model->calls[0]['arguments']);
        self::assertSame('add_research_question', $client->Research_Model->calls[0]['method']);
        self::assertSame('add_question_extraction', $client->Extraction_Model->calls[0]['method']);
        self::assertNotContains('Project_Model_Papers', $client->loadedModels);
        self::assertNotContains('Project_Model_Members', $client->loadedModels);
    }

    public function testCopyFailsWhenSourceProtocolIsIncomplete(): void
    {
        $source = new class {
            public function get_domains(): array
            {
                return array();
            }
        };

        $client = new class($source) {
            public ProtocolCopyLoader $load;
            public ProjectProtocolModelRecorder $Project_Model;
            public ProtocolCopyRecorder $Overall_Model;

            public function __construct(object $source)
            {
                $this->load = new ProtocolCopyLoader($this);
                $this->Project_Model = new ProjectProtocolModelRecorder($source);
                $this->Overall_Model = new ProtocolCopyRecorder();
            }
        };

        ProtocolCopyTestEnvironment::$instance = $client;
        $this->expectException(Error::class);

        (new ProjectProtocolService())->copy(3, 9);
    }
}
