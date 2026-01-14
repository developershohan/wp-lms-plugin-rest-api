<?php

namespace Shohan\ShLms;

if (! defined("ABSPATH")) exit;

class ShLms
{
    use App\Traits\Singleton;
    public function init()
    {
        $this->define_constants();

        add_action('plugins_loaded', array($this, 'init_plugin'));
    }
    public function define_constants()
    {

        define('SH_LMS_VERSION', '1.0.0');
        define('SH_LMS_PATH', plugin_dir_path(__DIR__));
        define('SH_LMS_URL', plugin_dir_url(__DIR__));
    }

    public function init_plugin()
    {
        $this->includes();
        $this->init_hooks();
    }

    public function includes()
    {
        shLmsCpt::instance()->init();
        SingleCourse::instance()->init();
        ShLmsShortcode::instance()->init();
        ShLmsRestApi::instance()->init();
        ShLmsPlayer::instance()->init();
    }

    public function init_hooks()
    {
        load_plugin_textdomain('sh-lms', false, SH_LMS_PATH . 'i18n/');
    }
}
