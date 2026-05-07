<?php


namespace MOPROCTO\LicenseLibrary\Classes;

use MOPROCTO\LicenseLibrary\Mo_License_Config;
if (defined("\101\x42\x53\x50\x41\124\110")) {
    goto gC;
}
exit;
gC:
class Mo_License_Constants
{
    const VERSION = "\61\56\60\56\66";
    const HOSTNAME = "\150\164\164\160\163\72\57\x2f\154\157\x67\x69\156\56\x78\x65\x63\165\162\151\x66\x79\x2e\143\157\155";
    const EPOCH_DATE = "\112\141\156\165\x61\162\x79\x20\61\54\x20\x31\x39\67\x30";
    const LAST_CHECK_TIME_OPTION = Mo_License_Config::OPTION_PREFIX . "\154\156\x5f\143\x68\145\x63\x6b\x5f\x74";
    const LICENSE_EXPIRY_DATE_OPTION = Mo_License_Config::OPTION_PREFIX . "\x6c\x65\144";
    const EXPIRY_NOTICE_CLOSE_OPTION = Mo_License_Config::OPTION_PREFIX . "\145\x78\160\137\156\157\164\x69\143\145\x5f\x63\154\x6f\163\145";
    const LICENSE_EXPIRED_OPTION = Mo_License_Config::OPTION_PREFIX . "\x6c\151\143\x65\x6e\163\145\x5f\145\170\x70\x69\x72\x65\x64";
    const DASHBOARD_WIDGET_ID = Mo_License_Config::OPTION_PREFIX . "\154\x69\143\145\156\x73\145\137\x64\x65\x74\x61\151\154\163\x5f\167\151\144\x67\x65\164";
    const DASHBOARD_WIDGET_REFRESH_ID = Mo_License_Config::OPTION_PREFIX . "\x72\145\146\x72\145\x73\x68\137\x65\x78\x70\x69\x72\171";
    const ADMIN_NOTICE_DISMISS_ID = Mo_License_Config::OPTION_PREFIX . "\154\151\143\145\x6e\163\145\x5f\141\144\155\x69\x6e\x5f\156\x6f\164\151\x63\x65\137\144\151\163\x6d\151\163\163";
    const ADMIN_ERROR_MESSAGE = "\124\x68\145\40\154\x69\x6e\x6b\40\x79\157\x75\x20\146\x6f\x6c\154\157\x77\145\144\x20\150\141\163\40\145\170\160\x69\x72\145\144\x2e\40\117\x72\x20\171\157\165\x72\x20\x70\x6c\165\147\151\x6e\40\154\x69\143\x65\156\x73\145\x20\x69\163\40\151\x6e\166\x61\x6c\151\x64\x2e";
    const EXPIRY_IN_30_TO_60_DAYS = 60;
    const EXPIRY_IN_10_TO_30_DAYS = 30;
    const EXPIRY_IN_10_DAYS = 10;
    const GRACE_PERIOD_STARTED = 0;
    const GRACE_PERIOD_EXPIRED = "\x47\122\x41\103\105\137\x45\130\120\x49\x52\x45\x44";
    const TRIAL_ONGOING = "\124\122\x49\x41\114\x5f\117\116\x47\x4f\x49\116\107";
    const TRIAL_PERIOD_EXPIRED = "\x54\x52\111\101\x4c\137\x45\x58\x50\x49\x52\105\x44";
    const ENVIRONMENT_SPECIFIC_HOOKS = array("\144\141\163\150\x62\x6f\141\x72\144\x5f\167\x69\144\147\145\164" => array("\x6e\145\x74\167\x6f\x72\153" => "\x77\x70\x5f\156\x65\x74\x77\x6f\x72\x6b\x5f\x64\141\x73\150\x62\157\141\162\x64\137\163\x65\x74\x75\160", "\163\x74\141\x6e\x64\141\x6c\x6f\156\145" => "\x77\x70\137\x64\x61\163\150\142\x6f\141\x72\144\137\163\145\x74\x75\x70"), "\x61\x64\x6d\151\156\137\156\157\x74\x69\x63\145" => array("\x6e\145\x74\167\x6f\162\153" => "\156\145\164\x77\157\x72\x6b\137\141\x64\155\x69\x6e\137\x6e\x6f\x74\x69\x63\145\x73", "\x73\164\141\156\144\141\154\x6f\156\x65" => "\x61\144\155\151\156\x5f\156\x6f\164\x69\x63\145\163"));
    public static function get_constants()
    {
        try {
            $gB = new \ReflectionClass(static::class);
            return $gB->getConstants();
        } catch (\ReflectionException $Qi) {
            return array();
        }
    }
}
