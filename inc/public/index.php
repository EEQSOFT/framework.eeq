<?php

declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/config/config.php';
require_once dirname(__DIR__, 2) . '/inc/core/core.php';

use App\Core\{Config, CookieLogin, Data};

$config = new Config();
$cookieLogin = new CookieLogin();
$data = new Data();

$_GET['action'] ??= 'main_page';

$actions = require ACTIONS_FILE;
$redirects = require REDIRECTS_FILE;
$appSettings = require SETTINGS_FILE;

$settings = array_key_exists($_GET['action'], $actions)
    ? $actions[$_GET['action']] : null;

$cookieLogin->setCookieLogin();

$settings['role'] ??= ROLE_NONE;
$settings['option'] ??= OPTION_PAGE;
$settings['name'] ??= 'MainPage';

switch ($settings['role']) {
    case ROLE_USER:
        if (($_SESSION['user'] ?? '') === '') {
            header(
                'Location: ' . $config->getUrl() . $lp
                    . $redirects['login_page']
            );

            exit;
        }

        break;
    case ROLE_ADMIN:
        if (($_SESSION['admin'] ?? false) === false) {
            header(
                'Location: ' . $config->getUrl() . $lp
                    . $redirects['login_page']
            );

            exit;
        }

        break;
    default:
        break;
}

switch ($settings['option']) {
    case OPTION_PAGE:
    case OPTION_DOWNLOAD:
        $class = CONTROLLER_NAMESPACE
            . $settings['name'] . CONTROLLER_SUFFIX;
        $method = $settings['name'] . ACTION_SUFFIX;

        $controller = new $class();

        $array = $controller->$method(
            $data->prepareInput($_REQUEST),
            $_SESSION,
            $_FILES,
            $appSettings
        );

        if ($settings['option'] === OPTION_DOWNLOAD) exit;

        break;
    case OPTION_AJAX:
        $class = AJAX_CONTROLLER_NAMESPACE
            . $settings['name'] . CONTROLLER_SUFFIX;
        $method = $settings['name'] . ACTION_SUFFIX;

        $controller = new $class();

        $array = $controller->$method(
            $data->prepareInput($_REQUEST),
            $_SESSION,
            $appSettings
        );

        break;
    case OPTION_API:
        $class = API_CONTROLLER_NAMESPACE
            . $settings['name'] . CONTROLLER_SUFFIX;
        $method = $settings['name'] . ACTION_SUFFIX;

        $controller = new $class();

        $array = $controller->$method(
            $data->prepareInput(
                json_decode(file_get_contents('php://input'), true) ?? []
            ),
            $appSettings
        );

        if ($array['redirection'] ?? false) break;

        echo json_encode($array);

        exit;
    default:
        $array = [];

        $array['layout'] = MAIN_LAYOUT;
        $array['content'] = DEFAULT_CONTENT;
        $array['active_menu'] = '';
        $array['title'] = 'Empty Page';
        $array['desc'] = '...';
        $array['keywords'] = '';

        break;
}

if ($array['redirection'] ?? false) {
    header('Location: ' . $config->getUrl() . $lp . $array['path']);

    exit;
}

$array['canonical_url'] ??= 'http'
    . (((int) $_SERVER['SERVER_PORT'] === 443) ? 's' : '') . '://'
    . $_SERVER['HTTP_HOST'] . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$array['main_url'] = $config->getUrl();
$array['url'] = $array['main_url'] . $lp;

$array = $data->prepareOutput($array);

if ($settings['option'] === OPTION_AJAX) {
    include TEMPLATES_DIR . $array['content'];
} else {
    include TEMPLATES_DIR . ($array['layout'] ?? MAIN_LAYOUT);
}
