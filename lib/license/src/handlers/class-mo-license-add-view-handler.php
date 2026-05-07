<?php


namespace MOPROCTO\LicenseLibrary\Handlers;

use MOPROCTO\LicenseLibrary\Classes\Mo_License_Constants;
use MOPROCTO\LicenseLibrary\Classes\Mo_License_Library;
use MOPROCTO\LicenseLibrary\Mo_License_Config;
use MOPROCTO\LicenseLibrary\Mo_License_Service;
use MOPROCTO\LicenseLibrary\Views\Mo_License_Notice_Views;
if (defined("\x41\102\x53\120\101\124\x48")) {
    goto BP;
}
exit;
BP:
class Mo_License_Add_View_Handler
{
    private $license_views;
    public function __construct($cs)
    {
        $this->license_views = $cs;
    }
    public function add_admin_license_notice()
    {
        if (!(Mo_License_Service::is_customer_license_verified() && current_user_can("\155\141\x6e\x61\147\x65\137\x6f\160\x74\x69\157\156\163"))) {
            goto ID;
        }
        $ub = $this->license_views->get_license_notice();
        echo $ub;
        ID:
    }
    public function add_dashboard_license_widget()
    {
        if (!(Mo_License_Service::is_customer_license_verified() && current_user_can("\x6d\x61\156\x61\x67\145\137\x6f\x70\164\151\x6f\x6e\163"))) {
            goto fi;
        }
        global $wp_meta_boxes;
        wp_add_dashboard_widget(Mo_License_Constants::DASHBOARD_WIDGET_ID, Mo_License_Config::PLUGIN_NAME, array($this->license_views, "\144\x69\163\160\154\141\171\137\144\x61\163\x68\142\x6f\141\162\144\x5f\167\x69\144\x67\x65\164"));
        $jn = "\x64\x61\163\150\142\x6f\x61\x72\144";
        if (!("\156\x65\x74\x77\x6f\x72\x6b" === Mo_License_Library::$environment_type)) {
            goto Wc;
        }
        $jn = "\144\x61\163\150\x62\x6f\x61\162\144\55\156\x65\164\x77\x6f\162\x6b";
        Wc:
        $YE = $wp_meta_boxes[$jn]["\156\x6f\162\x6d\x61\x6c"]["\x63\157\x72\x65"];
        $Ea = array(Mo_License_Constants::DASHBOARD_WIDGET_ID => $YE[Mo_License_Constants::DASHBOARD_WIDGET_ID]);
        unset($YE[Mo_License_Constants::DASHBOARD_WIDGET_ID]);
        $YE = !empty($YE) ? $YE : array();
        $qk = array_merge($Ea, $YE);
        $wp_meta_boxes[$jn]["\156\x6f\162\x6d\x61\154"]["\143\157\x72\x65"] = $qk;
        fi:
    }
    public function add_plugin_license_scripts()
    {
        wp_enqueue_style("\155\157\137\160\x72\157\143\x74\x6f\137\x6c\151\x63\x65\156\x73\x65\137\x76\x69\145\167\137\163\164\171\x6c\x65", MO_LICENSE_LIBRARY_PATH . "\166\151\x65\x77\163\x2f\151\156\x63\x6c\165\144\x65\163\x2f\x63\163\x73\x2f\154\x69\143\145\x6e\x73\145\55\166\151\145\x77\x73\x2d\163\164\x79\154\x65\x2e\155\x69\x6e\x2e\x63\163\x73", array(), Mo_License_Constants::VERSION);
    }
}
