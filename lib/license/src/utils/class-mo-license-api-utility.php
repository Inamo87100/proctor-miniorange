<?php


namespace MOPROCTO\LicenseLibrary\Utils;

use MOPROCTO\LicenseLibrary\Classes\Mo_License_Dao;
use MOPROCTO\LicenseLibrary\Mo_License_Config;
if (defined("\x41\102\x53\x50\x41\x54\x48")) {
    goto xo;
}
exit;
xo:
class Mo_License_API_Utility
{
    public static function get_current_time_in_millis($Dt)
    {
        $vA = Mo_License_Dao::mo_get_option(Mo_License_Config::API_KEY_OPTION);
        $Kt = round(microtime(true) * 1000);
        $Md = $Dt . number_format($Kt, 0, '', '') . $vA;
        $gi = hash("\163\x68\141\x35\x31\x32", $Md);
        $Kt = number_format($Kt, 0, '', '');
        return array("\x6d\151\154\x6c\151\124\x69\155\x65" => $Kt, "\150\x61\163\150" => $gi);
    }
    public static function get_api_headers($Dt, $N0, $gi)
    {
        return array("\x43\157\156\164\x65\x6e\164\55\x54\x79\x70\145" => "\141\160\160\x6c\151\x63\141\x74\151\x6f\x6e\57\152\163\x6f\156", "\x43\165\x73\x74\157\x6d\x65\x72\55\x4b\145\171" => $Dt, "\124\151\155\145\163\164\141\x6d\x70" => $N0, "\101\x75\164\x68\157\x72\151\x7a\x61\164\x69\x6f\156" => $gi);
    }
    public static function get_api_args($EG, $ww)
    {
        $pU = wp_json_encode($EG);
        return array("\155\x65\x74\x68\x6f\x64" => "\x50\117\123\x54", "\142\x6f\144\171" => $pU, "\164\151\155\x65\x6f\165\164" => "\x31\x30", "\x72\145\144\151\162\x65\x63\164\x69\157\156" => "\x35", "\150\x74\164\160\166\145\x72\163\151\157\x6e" => "\x31\x2e\x30", "\142\x6c\x6f\x63\x6b\151\156\x67" => true, "\x68\145\x61\x64\x65\x72\163" => $ww);
    }
    public static function mo_wp_remote_call($L_, $JG = array(), $BC = false)
    {
        if (!$BC) {
            goto Yz;
        }
        $QY = wp_remote_get($L_, $JG);
        goto jV;
        Yz:
        $QY = wp_remote_post($L_, $JG);
        jV:
        if (!is_wp_error($QY)) {
            goto Pm;
        }
        return false;
        goto IV;
        Pm:
        return $QY["\x62\x6f\144\x79"];
        IV:
    }
}
