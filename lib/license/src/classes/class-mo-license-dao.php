<?php


namespace MOPROCTO\LicenseLibrary\Classes;

use MOPROCTO\LicenseLibrary\Mo_License_Config;
if (defined("\x41\102\x53\x50\x41\x54\x48")) {
    goto O1;
}
exit;
O1:
class Mo_License_Dao
{
    public static function mo_get_option($yq, $Bz = false, $c9 = true)
    {
        switch (Mo_License_Config::PLUGIN_TYPE) {
            case "\127\x50\137\123\x53":
                return get_option($yq, $Bz);
            case "\x57\120\x5f\x4d\123":
                return get_site_option($yq, $Bz, $c9);
        }
        pQ:
        dN:
    }
    public static function mo_update_option($yq, $Zd)
    {
        switch (Mo_License_Config::PLUGIN_TYPE) {
            case "\x57\x50\137\123\x53":
                return update_option($yq, $Zd);
            case "\x57\120\x5f\x4d\x53":
                return update_site_option($yq, $Zd);
        }
        lB:
        Et:
    }
    public static function mo_delete_option($yq)
    {
        switch (Mo_License_Config::PLUGIN_TYPE) {
            case "\127\x50\137\x53\123":
                return delete_option($yq);
            case "\127\x50\137\115\x53":
                return delete_site_option($yq);
        }
        pK:
        Ep:
    }
}
