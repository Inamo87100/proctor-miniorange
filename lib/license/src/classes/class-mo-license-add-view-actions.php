<?php


namespace MOPROCTO\LicenseLibrary\Classes;

use MOPROCTO\LicenseLibrary\Handlers\Mo_License_Add_View_Handler;
use MOPROCTO\LicenseLibrary\Mo_License_Config;
use MOPROCTO\LicenseLibrary\Utils\Mo_License_Actions_Utility;
if (defined("\101\x42\123\120\101\124\110")) {
    goto lj;
}
exit;
lj:
class Mo_License_Add_View_Actions
{
    private $license_add_view_handler;
    public function __construct($ei)
    {
        $this->license_add_view_handler = $ei;
        $this->add_license_views();
    }
    public function add_license_views()
    {
        add_action("\141\x64\x6d\x69\156\137\145\156\161\x75\145\165\x65\x5f\x73\143\x72\x69\x70\164\163", array($this->license_add_view_handler, "\141\144\144\137\160\154\165\x67\151\x6e\x5f\154\x69\143\145\x6e\x73\x65\137\163\143\162\x69\x70\164\163"));
        add_action(Mo_License_Actions_Utility::get_current_environment_hook_name("\x61\144\155\x69\156\137\x6e\157\164\151\143\x65"), array($this->license_add_view_handler, "\141\x64\x64\x5f\x61\144\155\x69\x6e\137\x6c\x69\143\x65\156\x73\x65\137\156\x6f\x74\x69\x63\x65"));
        if (!Mo_License_Config::ADD_DASHBOARD_WIDGET) {
            goto ol;
        }
        add_action(Mo_License_Actions_Utility::get_current_environment_hook_name("\x64\x61\x73\150\x62\x6f\x61\162\144\x5f\x77\x69\x64\147\x65\164"), array($this->license_add_view_handler, "\x61\144\x64\x5f\x64\x61\x73\x68\x62\157\141\x72\x64\137\x6c\x69\x63\x65\x6e\163\x65\137\167\x69\x64\147\145\164"));
        ol:
    }
}
