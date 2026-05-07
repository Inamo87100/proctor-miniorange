<?php


namespace MOPROCTO\LicenseLibrary\Utils;

use MOPROCTO\LicenseLibrary\Classes\Mo_License_API_Client;
use MOPROCTO\LicenseLibrary\Classes\Mo_License_Constants;
use MOPROCTO\LicenseLibrary\Classes\Mo_License_Library;
use MOPROCTO\LicenseLibrary\Mo_License_Config;
use MOPROCTO\LicenseLibrary\Classes\Mo_License_Dao;
if (defined("\101\x42\x53\120\x41\x54\x48")) {
    goto o7;
}
exit;
o7:
class Mo_License_Actions_Utility
{
    public static function fetch_license_expiry_date()
    {
        try {
            $Wc = Mo_License_API_Client::fetch_license_info();
            if (!empty($Wc)) {
                goto QT;
            }
            return false;
            QT:
            $Wc = json_decode($Wc, true);
            if (!(!empty($Wc["\x73\x74\141\164\x75\x73"]) && strcasecmp($Wc["\163\x74\x61\164\165\x73"], "\123\x55\x43\103\x45\123\x53") === 0)) {
                goto EH;
            }
            if (empty($Wc["\154\151\x63\x65\156\x73\145\x45\170\160\151\162\x79"])) {
                goto ZL;
            }
            $BO["\x6c\151\x63\x65\x6e\163\x65\105\x78\x70\x69\x72\x79"] = $Wc["\154\151\143\145\x6e\x73\x65\x45\x78\x70\x69\x72\x79"];
            $BO["\164\x72\x69\141\154"] = $Wc["\x74\x72\151\x61\x6c"];
            return $BO;
            ZL:
            return false;
            EH:
            return false;
        } catch (\Exception $Qi) {
            return false;
        }
    }
    public static function get_current_environment_hook_name($Fu)
    {
        return Mo_License_Constants::ENVIRONMENT_SPECIFIC_HOOKS[$Fu][Mo_License_Library::$environment_type];
    }
    public static function get_environment_type()
    {
        if (!function_exists("\151\x73\137\160\x6c\x75\x67\151\156\x5f\x61\x63\164\151\166\x65\x5f\146\157\x72\137\156\x65\x74\x77\x6f\162\153")) {
            require_once ABSPATH . "\57\167\x70\55\141\x64\x6d\151\x6e\x2f\x69\x6e\x63\154\165\144\x65\163\x2f\160\x6c\x75\x67\151\156\56\x70\150\160";
        }
        $Kp = explode("\57", Mo_License_Config::PLUGIN_FILE);
        $Kb = (array) Mo_License_Dao::mo_get_option("\x61\x63\164\151\x76\x65\x5f\163\151\164\x65\x77\151\144\145\137\160\154\x75\147\151\156\x73", array());
        if (is_plugin_active_for_network(Mo_License_Config::PLUGIN_FILE)) {
            goto m5;
        }
        if (!empty($Kb)) {
            goto Cg;
        }
        goto bw;
        m5:
        return "\x6e\145\164\167\x6f\x72\153";
        goto bw;
        Cg:
        foreach ($Kb as $gq => $Zd) {
            if (!(strpos($gq, $Kp[0]) !== false)) {
                goto Ey;
            }
            return "\156\x65\x74\167\157\162\x6b";
            Ey:
            go:
        }
        k0:
        bw:
        return "\x73\164\141\156\144\141\154\157\x6e\x65";
    }
}
