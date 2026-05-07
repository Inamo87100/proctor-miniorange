<?php


namespace MOPROCTO\LicenseLibrary\Utils;

use MOPROCTO\LicenseLibrary\Classes\Mo_License_Constants;
use MOPROCTO\LicenseLibrary\Classes\Mo_License_Dao;
use MOPROCTO\LicenseLibrary\Mo_License_Config;
use MOPROCTO\LicenseLibrary\Mo_License_Service;
if (defined("\x41\x42\x53\120\x41\x54\110")) {
    goto ja;
}
exit;
ja:
class Mo_License_View_Utility
{
    public static function get_expiry_admin_notice_class($Y8)
    {
        if ($Y8 > 10) {
            goto br;
        }
        if ($Y8 <= 10) {
            goto Ia;
        }
        goto k6;
        br:
        return "\156\x6f\x74\x69\x63\145\55\x77\x61\x72\156\x69\156\147";
        goto k6;
        Ia:
        return "\x6e\157\x74\x69\143\x65\55\145\162\162\157\162";
        k6:
        return '';
    }
    public static function get_admin_notice_html($EF, $j5)
    {
        $mA = Mo_License_Config::$notice_html[$EF];
        $mA["\143\x6f\x6e\x74\145\156\164"] = strtr($mA["\143\157\x6e\x74\x65\x6e\164"], $j5);
        return $mA;
    }
    public static function get_notice_day_key($Y8, $pF)
    {
        if (!$pF) {
            goto P2;
        }
        if ($Y8 < 0) {
            goto jO;
        }
        return Mo_License_Constants::TRIAL_ONGOING;
        goto mx;
        jO:
        return Mo_License_Constants::TRIAL_PERIOD_EXPIRED;
        mx:
        P2:
        if ($Y8 <= 60 && $Y8 > 30) {
            goto DZ;
        }
        if ($Y8 <= 30 && $Y8 > 10) {
            goto sy;
        }
        if ($Y8 <= 10 && $Y8 >= 0) {
            goto Fx;
        }
        if ($Y8 < 0 && $Y8 > -Mo_License_Config::GRACE_PERIOD_DAYS) {
            goto kr;
        }
        if ($Y8 <= -Mo_License_Config::GRACE_PERIOD_DAYS) {
            goto Py;
        }
        goto fb;
        DZ:
        return Mo_License_Constants::EXPIRY_IN_30_TO_60_DAYS;
        goto fb;
        sy:
        return Mo_License_Constants::EXPIRY_IN_10_TO_30_DAYS;
        goto fb;
        Fx:
        return Mo_License_Constants::EXPIRY_IN_10_DAYS;
        goto fb;
        kr:
        return Mo_License_Constants::GRACE_PERIOD_STARTED;
        goto fb;
        Py:
        return Mo_License_Constants::GRACE_PERIOD_EXPIRED;
        fb:
        return false;
    }
    public static function get_widget_notice($j5)
    {
        $th = '';
        $gS = Mo_License_Service::is_license_expired();
        if (true === $gS["\x53\124\101\x54\x55\x53"]) {
            goto TY;
        }
        if (false === $gS["\x53\124\x41\x54\125\x53"] && "\114\111\x43\x45\116\x53\x45\137\111\x4e\x5f\107\x52\x41\103\x45" === $gS["\x43\x4f\x44\x45"]) {
            goto uV;
        }
        if ($j5["\43\x23\162\145\155\x61\x69\156\151\156\x67\x5f\x64\141\171\163\x23\43"] < 60 && $j5["\x23\43\162\x65\155\x61\x69\x6e\x69\156\x67\137\144\x61\171\x73\43\43"] > 0) {
            goto eM;
        }
        if ($j5["\x23\43\162\145\x6d\141\151\x6e\151\x6e\147\x5f\x64\x61\x79\x73\x23\x23"] <= 0) {
            goto LD;
        }
        goto CE;
        TY:
        $th = "\x59\x6f\165\162\x20\x70\x6c\165\147\x69\x6e\40\154\151\143\145\x6e\x73\x65\x20\150\x61\x73\x20\x65\170\160\x69\x72\x65\x64\40\x61\x6e\x64\x20\164\150\145\40\x70\154\x75\x67\151\156\40\x68\141\x73\x20\x73\x74\157\160\x70\145\x64\x20\167\157\162\153\151\x6e\147\x2e\x20\x50\154\145\x61\x73\145\40\x3c\x61\40\150\x72\145\146\x3d\42" . Mo_License_Config::RENEWAL_FAQ . "\42\x20\x74\x61\162\x67\145\x74\x3d\42\137\142\154\x61\156\153\42\x3e\x72\145\x6e\145\167\x20\171\x6f\x75\x72\40\154\x69\143\145\x6e\x73\145\x3c\57\x61\76\x20\x69\x6d\x6d\x65\144\x69\141\x74\x65\x6c\171\x2e";
        goto CE;
        uV:
        $th = "\x59\157\165\162\x20\147\162\141\x63\x65\x20\160\145\162\151\157\x64\x20\x66\157\x72\x20\x72\145\156\145\167\x61\154\x20\151\x73\x20\143\x75\162\162\x65\x6e\x74\154\x79\40\141\x63\x74\151\x76\x65\56\x20" . esc_html($j5["\43\43\x67\x72\141\143\x65\x5f\x64\x61\x79\x73\137\x6c\x65\x66\x74\x23\x23"]) . "\40\144\141\171\x73\40\162\x65\155\141\x69\156\x69\156\x67\x20\142\145\x66\157\162\x65\x20\120\162\x6f\x63\x74\157\162\x69\x6e\x67\40\151\x73\x20\144\x69\x73\141\x62\x6c\145\x64\40\x6f\x6e\x20\171\x6f\x75\x72\40\163\x69\164\x65\56";
        goto CE;
        eM:
        $th = "\131\x6f\165\x72\x20\x70\x6c\x75\x67\x69\156\40\154\x69\x63\x65\x6e\163\145\40\x69\163\x20\147\157\151\x6e\147\x20\164\157\40\x65\x78\160\151\162\x65\x20\151\156\40" . esc_html($j5["\x23\x23\162\145\155\141\x69\156\151\x6e\147\137\x64\x61\171\163\x23\43"]) . "\x20\144\141\x79\163";
        goto CE;
        LD:
        $th = "\131\x6f\165\162\x20\160\x6c\165\147\x69\156\x20\x6c\x69\x63\x65\x6e\x73\145\x20\x68\141\163\40\x65\170\x70\151\162\x65\144\40\x61\x6e\144\40\x74\150\145\40\160\154\x75\147\151\x6e\x20\150\x61\x73\x20\x73\164\157\160\160\x65\x64\x20\167\157\x72\153\151\156\x67\56\40\x50\154\x65\141\x73\x65\40\74\141\40\150\x72\145\x66\x3d\x22" . Mo_License_Config::RENEWAL_FAQ . "\x22\40\x74\x61\x72\147\x65\x74\x3d\x22\x5f\x62\154\141\156\153\42\76\162\145\x6e\145\167\x20\171\157\x75\x72\40\x6c\x69\143\x65\156\x73\145\x3c\x2f\141\x3e\x20\151\x6d\155\145\144\x69\x61\x74\x65\154\x79\56";
        CE:
        return $th;
    }
    public static function show_expiry_notice($Y8, $pF)
    {
        $Oj = Mo_License_Dao::mo_get_option(Mo_License_Constants::EXPIRY_NOTICE_CLOSE_OPTION);
        if ($pF) {
            goto wB;
        }
        if (!isset($Y8) || $Y8 > 60) {
            goto bO;
        }
        if ($Y8 <= 10) {
            goto jp;
        }
        if (!$Oj && $Y8 <= 60) {
            goto XE;
        }
        if ($Oj && $Oj > 30 && $Y8 <= 30) {
            goto m9;
        }
        goto YM;
        wB:
        return true;
        goto YM;
        bO:
        return false;
        goto YM;
        jp:
        return true;
        goto YM;
        XE:
        return true;
        goto YM;
        m9:
        return true;
        YM:
        return false;
    }
}
