<?php


namespace MOPROCTO\LicenseLibrary;

define("\x4d\117\137\x4c\111\103\x45\116\x53\x45\x5f\x4c\111\102\122\101\122\131\x5f\120\101\x54\110", plugin_dir_url(__FILE__));
use MOPROCTO\LicenseLibrary\Classes\Mo_License_Constants;
use MOPROCTO\LicenseLibrary\Classes\Mo_License_Dao;
use MOPROCTO\LicenseLibrary\Exceptions\Mo_License_Grace_Expired_Exception;
use MOPROCTO\LicenseLibrary\Exceptions\Mo_License_Invalid_Expiry_Date_Exception;
use MOPROCTO\LicenseLibrary\Exceptions\Mo_License_Missing_Customer_Email_Exception;
use MOPROCTO\LicenseLibrary\Exceptions\Mo_License_Missing_License_Key_Exception;
use MOPROCTO\LicenseLibrary\Exceptions\Mo_License_Missing_Or_Invalid_Customer_Key_Exception;
use MOPROCTO\LicenseLibrary\Exceptions\Mo_License_Unknown_Error_Exception;
use MOPROCTO\LicenseLibrary\Utils\Mo_License_Actions_Utility;
use MOPROCTO\LicenseLibrary\Utils\Mo_License_Service_Utility;
if (defined("\101\x42\x53\120\x41\124\110")) {
    goto Gh;
}
exit;
Gh:
class Mo_License_Service
{
    public static function is_license_expired()
    {
        try {
            Mo_License_Service_Utility::check_customer_login_and_license();
            $NR = Mo_License_Service_Utility::is_license_grace_expired();
        } catch (Mo_License_Grace_Expired_Exception $Qi) {
            return Mo_License_Service_Utility::return_true_with_code($Qi::MESSAGE);
        } catch (Mo_License_Invalid_Expiry_Date_Exception $Qi) {
            return Mo_License_Service_Utility::return_true_with_code($Qi::MESSAGE);
        } catch (Mo_License_Missing_License_Key_Exception $Qi) {
            return Mo_License_Service_Utility::return_true_with_code($Qi::MESSAGE);
        } catch (Mo_License_Missing_Customer_Email_Exception $Qi) {
            return Mo_License_Service_Utility::return_true_with_code($Qi::MESSAGE);
        } catch (Mo_License_Missing_Or_Invalid_Customer_Key_Exception $Qi) {
            return Mo_License_Service_Utility::return_true_with_code($Qi::MESSAGE);
        } catch (Mo_License_Unknown_Error_Exception $Qi) {
            return Mo_License_Service_Utility::return_true_with_code($Qi::MESSAGE);
        }
        return Mo_License_Service_Utility::return_false_with_code($NR["\103\117\104\x45"]);
    }
    public static function mo_procto_is_trial_license()
    {
        return Mo_License_Service_Utility::mo_procto_check_trial_license();
    }
    public static function is_customer_license_verified()
    {
        try {
            Mo_License_Service_Utility::check_customer_login_and_license();
        } catch (Mo_License_Missing_Customer_Email_Exception $Qi) {
            return false;
        } catch (Mo_License_Missing_Or_Invalid_Customer_Key_Exception $Qi) {
            return false;
        } catch (Mo_License_Missing_License_Key_Exception $Qi) {
            return false;
        }
        return true;
    }
    public static function is_customer_logged_into_plugin()
    {
        try {
            Mo_License_Service_Utility::check_customer_login();
        } catch (Mo_License_Missing_Customer_Email_Exception $Qi) {
            return false;
        } catch (Mo_License_Missing_Or_Invalid_Customer_Key_Exception $Qi) {
            return false;
        }
        return true;
    }
    public static function get_html_disabled_status($n0 = true)
    {
        if ($n0) {
            goto m3;
        }
        $Bs = self::is_customer_license_verified();
        goto aq;
        m3:
        $gS = self::is_license_expired();
        $Bs = !$gS["\123\x54\x41\x54\125\123"];
        aq:
        if (!(false === $Bs)) {
            goto xE;
        }
        return "\x64\151\x73\141\142\x6c\x65\144";
        xE:
        return '';
    }
    public static function refresh_license_expiry()
    {
        $BO = Mo_License_Actions_Utility::fetch_license_expiry_date();
        if (!$BO) {
            goto pr;
        }
        self::update_license_expiry($BO["\x6c\x69\143\x65\156\x73\145\105\x78\x70\x69\x72\171"]);
        self::update_license_stat($BO["\x74\x72\x69\141\154"]);
        return $BO["\x6c\151\x63\x65\156\x73\x65\105\x78\160\x69\162\171"];
        pr:
        return false;
    }
    public static function mo_check_admin_referer($Vp = -1, $xE = "\x5f\167\160\156\x6f\156\143\145", $n0 = true)
    {
        $Em = check_admin_referer($Vp, $xE);
        $gS = false;
        if ($n0) {
            goto MH;
        }
        $Bs = self::is_customer_license_verified();
        goto H1;
        MH:
        $gS = self::is_license_expired();
        $Bs = !$gS["\123\124\x41\x54\x55\123"];
        H1:
        if (!(!$Bs || !$Em)) {
            goto x0;
        }
        wp_die(esc_html(Mo_License_Constants::ADMIN_ERROR_MESSAGE));
        x0:
        return true;
    }
    public static function mo_check_ajax_referer($lD = -1, $xE = false, $QA = true, $n0 = true)
    {
        if ($n0) {
            goto m7;
        }
        $Bs = self::is_customer_license_verified();
        goto wd;
        m7:
        $gS = self::is_license_expired();
        $Bs = !$gS["\x53\x54\101\x54\x55\x53"];
        wd:
        $o8 = check_ajax_referer($lD, $xE, $QA);
        if (!(!$Bs || !$o8)) {
            goto FQ;
        }
        wp_send_json_error(array("\155\x65\163\163\x61\x67\145" => "\111\156\x76\141\x6c\x69\x64\x20\x4c\x69\143\145\156\x73\145\40\113\145\x79\x2e"), 403);
        exit;
        FQ:
        wp_send_json_success(array("\155\145\x73\x73\x61\147\145" => "\x52\x65\146\x65\x72\145\162\x20\x76\145\x72\x69\x66\x69\x65\144\40\163\165\x63\143\145\x73\x73\146\x75\154\x6c\x79\56"), 200);
    }
    public static function get_expiry_remaining_days($VE)
    {
        $dp = strtotime($VE);
        $NS = strtotime(gmdate("\x59\55\x6d\x2d\144"));
        $Fk = $dp - $NS;
        $Y8 = floor($Fk / (60 * 60 * 24));
        return $Y8;
    }
    public static function get_grace_days_left($VE)
    {
        $Y8 = self::get_expiry_remaining_days($VE);
        if (!($Y8 > 0)) {
            goto hv;
        }
        return false;
        hv:
        return Mo_License_Config::GRACE_PERIOD_DAYS + $Y8;
    }
    public static function get_disable_date($VE)
    {
        return gmdate("\115\40\x64\x2c\40\x59", strtotime($VE . "\53" . Mo_License_Config::GRACE_PERIOD_DAYS . "\x20\x64\x61\171\x73"));
    }
    public static function get_expiry_date()
    {
        $qC = Mo_License_Service_Utility::mo_decrypt_data(Mo_License_Dao::mo_get_option(Mo_License_Constants::LICENSE_EXPIRY_DATE_OPTION));
        $pF = Mo_License_Service_Utility::mo_decrypt_data(Mo_License_Dao::mo_get_option("\155\x6f\x5f\160\162\157\143\x74\157\137\165\164\151\154\x69\164\x79\x5f\153\x65\171\x5f\163\x74\141\x74")) == "\x74\x72\151\x61\x6c" ? true : false;
        if ($qC) {
            goto I6;
        }
        $BO = Mo_License_Actions_Utility::fetch_license_expiry_date();
        if (!$BO) {
            goto Tt;
        }
        $qC = $BO["\x6c\x69\x63\x65\x6e\x73\145\x45\x78\160\x69\x72\171"];
        $pF = $BO["\x74\162\x69\x61\x6c"];
        goto uy;
        Tt:
        $qC = Mo_License_Constants::EPOCH_DATE;
        uy:
        self::update_license_expiry($qC);
        self::update_license_stat($pF);
        I6:
        return $qC;
    }
    public static function get_formatted_license_expiry_date($Ni)
    {
        try {
            $zO = new \DateTime($Ni);
            $Ot = $zO->getTimestamp();
            $Ni = gmdate("\106\x20\152\54\40\x59", $Ot);
            return $Ni;
        } catch (\Exception $Qi) {
            return $Ni;
        }
    }
    public static function is_customer_license_valid($vQ = false, $n0 = true)
    {
        if ($n0) {
            goto J5;
        }
        $Bs = self::is_customer_license_verified();
        goto RV;
        J5:
        $gS = self::is_license_expired();
        $Bs = !$gS["\123\x54\x41\124\x55\123"];
        RV:
        if (!(true === $Bs)) {
            goto E2;
        }
        return $vQ ? '' : true;
        E2:
        return $vQ ? "\144\151\x73\141\x62\x6c\x65\144" : false;
    }
    public static function update_license_expiry($VE)
    {
        Mo_License_Dao::mo_update_option(Mo_License_Constants::LICENSE_EXPIRY_DATE_OPTION, Mo_License_Service_Utility::mo_encrypt_data(self::get_formatted_license_expiry_date($VE)));
        $w4 = self::is_license_expired();
        if (true === $w4["\x53\124\101\124\x55\x53"]) {
            goto JC;
        }
        if (!Mo_License_Dao::mo_get_option(Mo_License_Constants::LICENSE_EXPIRED_OPTION)) {
            goto JE;
        }
        self::reset_license_values();
        JE:
        goto uB;
        JC:
        Mo_License_Dao::mo_update_option(Mo_License_Constants::LICENSE_EXPIRED_OPTION, true);
        uB:
    }
    public static function update_license_stat($pF)
    {
        Mo_License_Dao::mo_update_option("\x6d\157\x5f\160\x72\x6f\x63\x74\157\137\x75\x74\151\154\151\x74\x79\137\153\x65\171\x5f\x73\x74\141\x74", $pF ? Mo_License_Service_Utility::mo_encrypt_data("\x74\162\x69\141\154") : Mo_License_Service_Utility::mo_encrypt_data("\160\x72\x65\x6d\151\165\155"));
    }
    public static function reset_license_values()
    {
        $S7 = Mo_License_Constants::get_constants();
        foreach ($S7 as $el => $Zd) {
            if (!(strpos($el, "\117\x50\124\111\117\x4e") !== false)) {
                goto fM;
            }
            Mo_License_Dao::mo_delete_option($Zd);
            fM:
            hM:
        }
        Zv:
    }
}
