<?php
/**
 * Plugin Name: Simple Slider by KWWD
 * Plugin URI:  https://kwwdcoding.github.io/kwwd-simple-slider/index.html
 * Description: Custom image carousel slider with URL Shortify integration.
 * Version:     1.3.0
 * Author:      KWWD
 * Author URI:  https://www.kwwdcoding.com/
 * License:     GPL3
 * Licence URI: https://www.gnu.org/licenses/gpl-3.0.html
 * Requires at least: 6.0
 * Requires PHP: 8.0
 * Update URI: https://raw.githubusercontent.com/KWWDCoding/kwwd-simple-slider-for-wp/main/assets/';
 */

defined('ABSPATH') || exit;
define('KWWD_Slider_VERSION', '1.3.0');
/**************************************************************
 * UPDATE CHECKER (GITHUB Method)
 *************************************************************/
require_once plugin_dir_path(__FILE__) . 'includes/plugin-update-checker/plugin-update-checker.php';
use YahnisElsts\PluginUpdateChecker\v6\PucFactory;

$myUpdateChecker = PucFactory::buildUpdateChecker(
	'https://github.com/KWWDCoding/kwwd-simple-slider-for-wp/',
	__FILE__,
	'kwwd-simple-slider-for-wp'
);

//Set the branch that contains the stable release.
$myUpdateChecker->setBranch('main');

$myUpdateChecker->getVcsApi()->enableReleaseAssets();

/** PLUGIN ICONS ***/
$myUpdateChecker->addResultFilter(function($info) {
    if ($info) {
        $info->icons = array(
            '1x'      => 'https://raw.githubusercontent.com/KWWDCoding/kwwd-simple-slider-for-wp/main/assets/img/icon-128x128.png',
            '2x'      => 'https://raw.githubusercontent.com/KWWDCoding/kwwd-simple-slider-for-wp/main/assets/img/icon-256x256.png',
            'default' => 'https://raw.githubusercontent.com/KWWDCoding/kwwd-simple-slider-for-wp/main/assets/img/icon-128x128.png',
        );
    }
    return $info;
});

//Optional: If you're using a private repository, specify the access token like this:
//$myUpdateChecker->setAuthentication('your-token-here');
/***************** END PLUGIN UPDATE **************************/

define('KWWD_Slider_DIR',     plugin_dir_path(__FILE__));
define('KWWD_Slider_URL',     plugin_dir_url(__FILE__));

// URL Shortify settings
define('KWWDSlider_SHORTIFY_GROUP', 5);
define('KWWDSlider_IMG_MAX_WIDTH',  150);
define('KWWDSlider_IMG_MAX_HEIGHT', 225);

// ── Includes ──────────────────────────────────────────────────────────────────
require_once KWWD_Slider_DIR . 'includes/global-settings.php'; // Must come before db.php (KWWDSlider_get_active_slider_settings depends on it)
require_once KWWD_Slider_DIR . 'includes/db.php';
require_once KWWD_Slider_DIR . 'includes/shortcode.php';
require_once KWWD_Slider_DIR . 'includes/admin.php';

// ── Activation ────────────────────────────────────────────────────────────────
register_activation_hook(__FILE__, 'KWWD_Slider_activate');

function KWWD_Slider_activate() {
    KWWD_Slider_create_tables();
}

// ── Scripts & Styles ──────────────────────────────────────────────────────────
add_action('wp_enqueue_scripts', 'KWWD_Slider_frontend_assets');

function KWWD_Slider_frontend_assets() {
    wp_enqueue_style(
        'swiper',
        'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css',
        [],
        '11'
    );
    wp_enqueue_script(
        'swiper',
        'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js',
        [],
        '11',
        true
    );
    wp_enqueue_style(
        'kwwd-slider',
        KWWD_Slider_URL . 'assets/slider.css',
        ['swiper'],
        KWWD_Slider_VERSION
    );
    wp_enqueue_script(
        'kwwd-slider',
        KWWD_Slider_URL . 'assets/slider.js',
        ['swiper'],
        KWWD_Slider_VERSION,
        true
    );
}

add_action('admin_enqueue_scripts', 'KWWD_Slider_admin_assets');

function KWWD_Slider_admin_assets($hook) {
    if (strpos($hook, 'kwwd-slider') === false) return;
    wp_enqueue_media();
    wp_enqueue_style(
        'kwwd-slider-admin',
        KWWD_Slider_URL . 'assets/admin.css',
        [],
        KWWD_Slider_VERSION
    );
    wp_enqueue_script(
        'kwwd-slider-admin',
        KWWD_Slider_URL . 'assets/admin.js',
        ['jquery', 'jquery-ui-sortable'],
        KWWD_Slider_VERSION,
        true
    );
    wp_localize_script('kwwd-slider-admin', 'wkrnSlider', [
        'ajaxUrl' => admin_url('admin-ajax.php'),
        'nonce'   => wp_create_nonce('KWWD_Slider_nonce'),
    ]);
}
?>