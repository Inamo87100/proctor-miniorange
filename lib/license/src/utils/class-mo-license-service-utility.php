<?php


namespace MOPROCTO\LicenseLibrary\Utils;

use MOPROCTO\LicenseLibrary\Classes\Mo_AESEncryption;
use MOPROCTO\LicenseLibrary\Classes\Mo_License_Dao;
use MOPROCTO\LicenseLibrary\Exceptions\Mo_License_Grace_Expired_Exception;
use MOPROCTO\LicenseLibrary\Exceptions\Mo_License_Invalid_Expiry_Date_Exception;
use MOPROCTO\LicenseLibrary\Exceptions\Mo_License_Missing_Customer_Email_Exception;
use MOPROCTO\LicenseLibrary\Exceptions\Mo_License_Missing_License_Key_Exception;
use MOPROCTO\LicenseLibrary\Exceptions\Mo_License_Missing_Or_Invalid_Customer_Key_Exception;
use MOPROCTO\LicenseLibrary\Exceptions\Mo_License_Unknown_Error_Exception;
use MOPROCTO\LicenseLibrary\Classes\Mo_License_Constants;
use MOPROCTO\LicenseLibrary\Mo_License_Config;
use MOPROCTO\LicenseLibrary\Mo_License_Service;
if (defined("\101\x42\123\120\101\x54\110")) {
    goto JN;
}
exit;
JN:
class Mo_License_Service_Utility
{
    public static function check_customer_login()
    {
        $w5 = Mo_License_Dao::mo_get_option(Mo_License_Config::CUSTOMER_EMAIL_OPTION);
        $Dt = Mo_License_Dao::mo_get_option(Mo_License_Config::CUSTOMER_KEY_OPTION);
        if (!$w5) {
            goto R7;
        }
        if (!$Dt || !is_numeric(trim($Dt))) {
            goto ZZ;
        }
        goto Pv;
        R7:
        throw new Mo_License_Missing_Customer_Email_Exception();
        goto Pv;
        ZZ:
        throw new Mo_License_Missing_Or_Invalid_Customer_Key_Exception();
        Pv:
    }
    public static function check_customer_login_and_license()
    {
        self::check_customer_login();
        $uM = Mo_License_Dao::mo_get_option(Mo_License_Config::LICENSE_KEY_OPTION);
        if ($uM) {
            goto Lb;
        }
        throw new Mo_License_Missing_License_Key_Exception();
        Lb:
    }
    public static function is_license_grace_expired()
    {
        $VE = self::mo_decrypt_data(Mo_License_Dao::mo_get_option(Mo_License_Constants::LICENSE_EXPIRY_DATE_OPTION));
        if ($VE) {
            goto g8;
        }
        throw new Mo_License_Invalid_Expiry_Date_Exception();
        g8:
        try {
            $DY = new \DateTime();
            $vP = strtotime($VE);
            $DY->setTimestamp($vP);
            $kZ = new \DateTime();
            $xF = strtotime("\x2b" . Mo_License_Config::GRACE_PERIOD_DAYS . "\x20\x64\x61\171\x73", strtotime($VE));
            $kZ->setTimestamp($xF);
        } catch (\Exception $Qi) {
            throw new Mo_License_Unknown_Error_Exception();
        }
        $pF = self::mo_procto_check_trial_license();
        if (!$pF) {
            goto AF;
        }
        if (new \DateTime() > $DY) {
            goto VQ;
        }
        return self::return_false_with_code("\x54\122\x49\101\114\137\101\103\x54\111\126\x45");
        goto Jh;
        VQ:
        return self::return_false_with_code("\124\122\111\101\x4c\x5f\105\130\x50\x49\x52\105\x44");
        Jh:
        AF:
        if (new \DateTime() > $kZ) {
            goto sD;
        }
        if (new \DateTime() > $DY) {
            goto tE;
        }
        goto kI;
        sD:
        throw new Mo_License_Grace_Expired_Exception();
        goto kI;
        tE:
        return self::return_false_with_code("\114\111\x43\x45\x4e\x53\105\x5f\111\x4e\137\x47\122\x41\103\x45");
        kI:
        return self::return_false_with_code("\x4c\x49\103\105\116\123\105\x5f\126\x41\x4c\111\x44");
    }
    public static function mo_procto_check_trial_license()
    {
        $NR = self::mo_decrypt_data(get_option("\155\x6f\137\160\162\157\x63\164\157\x5f\165\x74\151\x6c\x69\164\x79\137\x6b\145\x79\137\x73\164\141\164"));
        if (!(strcasecmp($NR, "\x74\162\151\x61\x6c") == 0)) {
            goto hy;
        }
        return true;
        hy:
        return false;
    }
    public static function return_true_with_code($zJ)
    {
        return array("\123\x54\x41\124\x55\x53" => true, "\103\117\x44\x45" => $zJ);
    }
    public static function return_false_with_code($zJ)
    {
        return array("\x53\124\101\x54\x55\x53" => false, "\x43\117\x44\x45" => $zJ);
    }
    public static function mo_decrypt_data($f1)
    {
        $el = Mo_License_Dao::mo_get_option(Mo_License_Config::CUSTOMER_TOKEN_OPTION);
        $ua = Mo_AESEncryption::decrypt_data($f1, $el);
        return $ua;
    }
    public static function mo_encrypt_data($f1)
    {
        $el = Mo_License_Dao::mo_get_option(Mo_License_Config::CUSTOMER_TOKEN_OPTION);
        $Fl = Mo_AESEncryption::encrypt_data($f1, $el);
        return $Fl;
    }
}
