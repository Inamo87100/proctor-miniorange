<?php
/**
 * The plugin bootstrap file
 *
 * This file is read by WordPress to generate the plugin information in the plugin
 * admin area. This file also includes all of the dependencies used by the plugin,
 * registers the activation and deactivation functions, and defines a function
 * that starts the plugin.
 *
 * @link              https://miniorange.com
 * @since             1.0.0
 * @package           Proctoring_For_Lms
 *
 * @wordpress-plugin
 * Plugin Name:       exam-and-quiz-online-proctoring-with-lms-integration
 * Description:       WP Proctoring tool can maintain academic integrity, prevent and deter cheating as well as help and support students to complete their virtual online examination successfully.
 * Version:           40.1.0.cus
 * Author:            miniOrange
 * Author URI:        https://miniorange.com
 * License:           miniOrange License
 * Text Domain:       exam-and-quiz-online-proctoring-with-lms-integration
 * Domain Path:       /languages
 */


if (defined("\x57\x50\x49\116\x43")) {
    goto Oz;
}
die;
Oz:
define("\120\122\117\103\124\x4f\122\x49\116\107\x5f\106\x4f\x52\137\114\x4d\x53\137\x56\x45\x52\x53\x49\117\x4e", "\x34\x30\x2e\x31\x2e\60\56\x63\165\x73");
define("\x4d\x4f\x5f\x54\105\x53\x54\x5f\x4d\x4f\x44\x45\137\120\x52\117\103\124\117\122\x49\x4e\107", false);
define("\x4d\117\137\x50\122\117\x43\124\117\x5f\x43\x55\123\x54\137\x52\x45\107", get_site_option("\x6d\157\137\x70\x72\157\143\x74\x6f\137\x76\x65\162\151\x66\x69\x65\144\137\x6c\151\x63\145\x6e\163\x65\137\153\145\171", false));
require_once ABSPATH . "\x77\160\55\x61\x64\155\151\x6e\x2f\151\156\x63\154\165\x64\145\163\57\160\x6c\x75\147\x69\156\x2e\x70\x68\160";
function activate_proctoring_for_lms()
{
    update_site_option("\x6d\x6f\x5f\x70\x72\157\143\164\x6f\x5f\x61\143\x74\x69\166\141\164\x65\144\x5f\164\151\155\x65", time());
    require_once plugin_dir_path(__FILE__) . "\151\x6e\143\x6c\165\x64\x65\x73" . DIRECTORY_SEPARATOR . "\143\x6c\141\x73\163\x2d\160\x72\157\x63\x74\x6f\x72\x69\x6e\147\55\x66\x6f\x72\55\154\155\163\55\x61\x63\164\151\x76\x61\164\x6f\162\x2e\160\150\x70";
    Proctoring_For_Lms_Activator::activate();
}
function deactivate_proctoring_for_lms()
{
    require_once plugin_dir_path(__FILE__) . "\151\156\x63\x6c\x75\x64\145\x73" . DIRECTORY_SEPARATOR . "\x63\154\141\x73\163\x2d\x70\162\157\x63\164\x6f\x72\151\156\x67\55\146\x6f\x72\55\154\155\x73\55\144\145\141\143\164\x69\x76\x61\x74\157\x72\56\x70\150\160";
    Proctoring_For_Lms_Deactivator::deactivate();
}
register_activation_hook(__FILE__, "\x61\x63\x74\x69\x76\141\164\145\x5f\160\162\157\x63\x74\x6f\162\x69\x6e\147\x5f\x66\157\162\137\x6c\x6d\x73");
register_deactivation_hook(__FILE__, "\144\x65\x61\x63\x74\x69\x76\x61\164\145\137\x70\162\x6f\x63\x74\x6f\162\151\156\147\x5f\146\157\x72\137\154\155\x73");
require plugin_dir_path(__FILE__) . "\151\x6e\143\x6c\x75\144\x65\163" . DIRECTORY_SEPARATOR . "\x63\x6c\141\163\x73\55\160\x72\x6f\x63\x74\157\162\151\x6e\x67\x2d\x66\157\162\55\x6c\x6d\x73\x2e\160\150\160";
function run_proctoring_for_lms()
{
    $oQ = new Proctoring_For_Lms();
    $oQ->run();
}
run_proctoring_for_lms();
