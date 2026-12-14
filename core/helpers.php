<?php

/*
|--------------------------------------------------------------------------
| UI Helpers
|--------------------------------------------------------------------------
| Se cargan primero porque son utilizados por varios componentes.
*/

require_once __DIR__ . '/../UI/Helpers/Html.php';
require_once __DIR__ . '/../UI/Helpers/Format.php';
require_once __DIR__ . '/../UI/Helpers/Money.php';

/*
|--------------------------------------------------------------------------
| UI Components
|--------------------------------------------------------------------------
*/

require_once __DIR__ . '/../UI/Components/Buttons.php';
require_once __DIR__ . '/../UI/Components/Badges.php';
require_once __DIR__ . '/../UI/Components/Colors.php';
require_once __DIR__ . '/../UI/Components/Alerts.php';

require_once __DIR__ . '/../UI/Components/PageHeader.php';
require_once __DIR__ . '/../UI/Components/Toolbar.php';
require_once __DIR__ . '/../UI/Components/SearchBox.php';

require_once __DIR__ . '/../UI/Components/Table.php';
require_once __DIR__ . '/../UI/Components/Actions.php';
require_once __DIR__ . '/../UI/Components/Card.php';
require_once __DIR__ . '/../UI/Components/Section.php';
require_once __DIR__ . '/../UI/Components/DetailList.php';
require_once __DIR__ . '/../UI/Components/SummaryCards.php';

/*
|--------------------------------------------------------------------------
| UI Forms
|--------------------------------------------------------------------------
*/

require_once __DIR__ . '/../UI/Forms/Form.php';
require_once __DIR__ . '/../UI/Forms/Input.php';
require_once __DIR__ . '/../UI/Forms/Select.php';
require_once __DIR__ . '/../UI/Forms/Hidden.php';
require_once __DIR__ . '/../UI/Forms/Textarea.php';
