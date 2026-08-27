<?php
/*
Plugin Name: PairLMS
Description: Full-featured WordPress LMS integrated with BuddyPress & WooCommerce. Courses, Lessons, Units, Drip, Quizzes, Assignments, Tags, Batches, and Dashboard.
Version: 1.0.0
Author: Kuldeep Singh
*/

if(!defined('ABSPATH')) exit;

define('PAIRLMS_PATH', plugin_dir_path(__FILE__));
define('PAIRLMS_URL', plugin_dir_url(__FILE__));

require_once PAIRLMS_PATH.'includes/class-pairlms-cpt.php';
require_once PAIRLMS_PATH.'includes/class-pairlms-taxonomies.php';
require_once PAIRLMS_PATH.'includes/class-pairlms-drip.php';
require_once PAIRLMS_PATH.'includes/class-pairlms-woocommerce.php';
require_once PAIRLMS_PATH.'includes/class-pairlms-quiz.php';
require_once PAIRLMS_PATH.'includes/class-pairlms-assignments.php';
require_once PAIRLMS_PATH.'includes/class-pairlms-admin.php';
require_once PAIRLMS_PATH.'includes/class-pairlms-frontend.php';
require_once PAIRLMS_PATH.'includes/class-pairlms-buddypress.php';

add_action('plugins_loaded', function(){
    PairLMS_CPT::init();
    PairLMS_Taxonomies::init();
    PairLMS_Drip::init();
    PairLMS_WooCommerce::init();
    PairLMS_Quiz::init();
    PairLMS_Assignments::init();
    PairLMS_Admin::init();
    PairLMS_Frontend::init();
    PairLMS_BuddyPress::init();
});
