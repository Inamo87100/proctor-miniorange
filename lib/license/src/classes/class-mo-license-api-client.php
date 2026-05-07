<?php


namespace MOPROCTO\LicenseLibrary\Classes;

use MOPROCTO\LicenseLibrary\Mo_License_Config;
use MOPROCTO\LicenseLibrary\Utils\Mo_License_API_Utility;
if (defined("\x41\x42\123\120\x41\124\110")) {
    goto Pc;
}
exit;
Pc:
class Mo_License_API_Client
{
    public static function fetch_license_info()
    {
        $L_ = Mo_License_Constants::HOSTNAME . "\x2f\155\157\141\163\57\x72\x65\163\x74\x2f\143\165\163\164\157\x6d\x65\x72\x2f\154\151\x63\x65\x6e\x73\x65";
        $Dt = Mo_License_Dao::mo_get_option(Mo_License_Config::CUSTOMER_KEY_OPTION);
        if ($Dt) {
            goto LS;
        }
        return false;
        LS:
        $tH = Mo_License_API_Utility::get_current_time_in_millis($Dt);
        $EG = array("\x63\165\x73\x74\x6f\155\145\x72\111\x64" => $Dt, "\x61\x70\x70\154\151\143\141\164\151\x6f\156\x4e\141\155\145" => Mo_License_Config::APPLICATION);
        $ww = Mo_License_API_Utility::get_api_headers($Dt, $tH["\155\151\154\x6c\151\x54\x69\155\x65"], $tH["\150\x61\163\x68"]);
        $JG = Mo_License_API_Utility::get_api_args($EG, $ww);
        $QY = Mo_License_API_Utility::mo_wp_remote_call($L_, $JG);
        return $QY;
    }
}
