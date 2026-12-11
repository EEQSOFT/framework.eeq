<?php

session_start();

ini_set('register_globals', '0');
ini_set('default_charset', DEFAULT_CHARSET);
header('Content-Type: text/html; charset=' . DEFAULT_CHARSET);
mb_internal_encoding(DEFAULT_CHARSET);
date_default_timezone_set(DATE_DEFAULT_TIMEZONE);
set_time_limit(TIME_LIMIT);
ini_set('memory_limit', MEMORY_LIMIT);
ini_set('post_max_size', POST_MAX_SIZE);
ini_set('upload_max_filesize', UPLOAD_MAX_FILESIZE);

const ERROR_LOG_FILE = __DIR__ . '/../../error.log';
const CONFIG_FILE = __DIR__ . '/../../config/config.php';
const DATABASE_FILE = __DIR__ . '/../../config/database.php';
const ACTIONS_FILE = __DIR__ . '/../../config/actions.php';
const REDIRECTS_FILE = __DIR__ . '/../../config/redirects.php';
const SETTINGS_FILE = __DIR__ . '/../../config/settings.php';
const CORE_FILE = __DIR__ . '/core.php';
const DATA_FILE = __DIR__ . '/data.php';
const INSTALL_FILE = __DIR__ . '/../public/install.php';
const INSTALL_DATA_FILE = __DIR__ . '/../data/install.php';
const UPDATE_DATA_FILE = __DIR__ . '/../data/update.php';
const INDEX_FILE = __DIR__ . '/../public/index.php';
const ERROR_FILE = __DIR__ . '/../public/error.php';
const INFO_FILE = __DIR__ . '/../public/info.php';

const TEMPLATES_DIR = __DIR__ . '/../../templates/';
const TRANSLATIONS_DIR = __DIR__ . '/../../translations/';

const MAIN_LAYOUT = 'layout/main/main.php';
const DEFAULT_CONTENT = 'default/default.php';

const CORE_NAMESPACE = 'App\\Core\\';
const CONTROLLER_NAMESPACE = 'App\\Controller\\';
const AJAX_CONTROLLER_NAMESPACE = 'App\\Controller\\Ajax\\';
const API_CONTROLLER_NAMESPACE = 'App\\Controller\\Api\\';

const CONTROLLER_SUFFIX = 'Controller';
const ACTION_SUFFIX = 'Action';

$lang = $_GET['lang'] ?? '';

if (!in_array($lang, SUPPORTED_LANGUAGES, true)) {
    $title = 'Information';
    $message = 'Unsupported language';

    require INFO_FILE;

    exit;
}

$lang = ($lang !== '') ? $lang : DEFAULT_LANGUAGE;
$lp = ($lang !== DEFAULT_LANGUAGE) ? '/' . $lang : '';

require TRANSLATIONS_DIR . 'languages.php';
require TRANSLATIONS_DIR . 'languages.' . $lang . '.php';
require TRANSLATIONS_DIR . 'messages.' . $lang . '.php';
require TRANSLATIONS_DIR . 'validators.' . $lang . '.php';

require AUTOLOAD_FILE;
require DATA_FILE;
