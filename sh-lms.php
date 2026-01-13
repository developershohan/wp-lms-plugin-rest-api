<?php
/*
Plugin Name: SH LMS
Description: A plugin that uses Composer for dependency management.
Version: 1.0.0
Author: Your Name
*/

namespace Shohan\ShLms;

if (! defined("ABSPATH")) exit;

if (! class_exists(ShLms::class) && is_readable(__DIR__ . '/vendor/autoload.php')) {
    require_once __DIR__ . '/vendor/autoload.php';
}


if (class_exists(ShLms::class)) {
    ShLms::instance()->init();
}
