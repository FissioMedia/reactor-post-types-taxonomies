<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/src/class-reactor-post-types-taxonomies-loader.php';

$loader = Reactor_Post_Types_Taxonomies_Loader::instance();

spl_autoload_register(array($loader, 'autoload'));

require_once __DIR__ . '/Support/WP_Stubs.php';
require_once __DIR__ . '/Support/wp-stubs.php';
require_once __DIR__ . '/Support/Builder_Test_Case.php';
