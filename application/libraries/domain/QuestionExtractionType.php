<?php

declare(strict_types=1);

defined('BASEPATH') OR exit('No direct script access allowed');

enum QuestionExtractionType: string
{
	case Text = 'Text';
	case MultipleChoiceList = 'Multiple Choice List';
	case PickOneList = 'Pick One List';
}
