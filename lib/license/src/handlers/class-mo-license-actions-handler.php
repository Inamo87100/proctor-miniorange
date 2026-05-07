<?php


namespace MOPROCTO\LicenseLibrary\Handlers;

use MOPROCTO\LicenseLibrary\Classes\Mo_License_Constants;
use MOPROCTO\LicenseLibrary\Classes\Mo_License_Dao;
use MOPROCTO\LicenseLibrary\Mo_License_Config;
use MOPROCTO\LicenseLibrary\Mo_License_Service;
use MOPROCTO\LicenseLibrary\Utils\Mo_License_Actions_Utility;
use MOPROCTO\LicenseLibrary\Views\Mo_License_Notice_Views;
if (defined("\x41\102\123\x50\x41\x54\110")) {
    goto Mv;
}
exit;
Mv:
class Mo_License_Actions_Handler
{
    private $license_expiry_date;
    public function __construct($qC)
    {
        $this->license_expiry_date = $qC;
    }
    public function run_license_cron()
    {
        if (Mo_License_Service::is_customer_license_verified()) {
            goto km;
        }
        return;
        km:
        $tS = Mo_License_Dao::mo_get_option(Mo_License_Constants::LAST_CHECK_TIME_OPTION);
        if (!$tS) {
            goto SS;
        }
        $tS = intval($tS);
        if (!(time() - $tS < 3600 * 24 * Mo_License_Config::LICENSE_CRON_INTERVAL)) {
            goto zl;
        }
        return;
        zl:
        SS:
        $BO = Mo_License_Actions_Utility::fetch_license_expiry_date();
        if (!$BO) {
            goto WA;
        }
        Mo_License_Service::update_license_expiry($BO["\x6c\151\x63\145\156\163\x65\x45\170\160\x69\162\171"]);
        Mo_License_Service::update_license_stat($BO["\x74\162\x69\141\x6c"]);
        Mo_License_Dao::mo_update_option(Mo_License_Constants::LAST_CHECK_TIME_OPTION, time());
        WA:
    }
    public function dismiss_admin_license_notice()
    {
        if (!(current_user_can("\155\x61\156\x61\x67\145\137\x6f\x70\164\151\x6f\156\x73") && !empty($_POST["\x6f\x70\164\x69\x6f\156"]) && Mo_License_Constants::ADMIN_NOTICE_DISMISS_ID === $_POST["\x6f\x70\x74\151\x6f\156"] && check_admin_referer(Mo_License_Constants::ADMIN_NOTICE_DISMISS_ID))) {
            goto zC;
        }
        $Y8 = Mo_License_Service::get_expiry_remaining_days($this->license_expiry_date);
        Mo_License_Dao::mo_update_option(Mo_License_Constants::EXPIRY_NOTICE_CLOSE_OPTION, $Y8);
        zC:
    }
    public function refresh_admin_widget_expiry()
    {
        if (!(current_user_can("\155\141\156\141\147\145\x5f\157\160\x74\x69\x6f\x6e\163") && !empty($_POST["\x6f\x70\164\x69\157\x6e"]) && Mo_License_Constants::DASHBOARD_WIDGET_REFRESH_ID === $_POST["\157\x70\164\151\x6f\156"] && check_admin_referer(Mo_License_Constants::DASHBOARD_WIDGET_REFRESH_ID))) {
            goto Q1;
        }
        Mo_License_Service::refresh_license_expiry();
        Q1:
    }
}
