<?php


if (defined("\101\x42\123\x50\101\124\110")) {
    goto WJ;
}
exit;
WJ:
require_once plugin_dir_path(dirname(__FILE__)) . "\154\x69\x62" . DIRECTORY_SEPARATOR . "\154\x69\143\x65\156\x73\145" . DIRECTORY_SEPARATOR . "\163\x72\x63" . DIRECTORY_SEPARATOR . "\143\154\141\x73\x73\55\x6d\157\55\x6c\x69\143\145\x6e\x73\145\55\x73\145\162\x76\151\143\x65\56\x70\150\x70";
use MOPROCTO\LicenseLibrary\Mo_License_Service;
if (class_exists("\120\162\x6f\143\164\x6f\162\151\x6e\x67\137\106\x6f\162\x5f\114\155\163\137\x41\x63\x63\x6f\165\x6e\164")) {
    goto Sz;
}
class Proctoring_For_Lms_Account
{
    public function account()
    {
        if (!(current_user_can("\x6d\x61\156\141\x67\145\x5f\157\x70\x74\x69\157\x6e\163") && isset($_POST["\x6f\160\x74\x69\157\x6e"]))) {
            goto cg;
        }
        $yq = trim(sanitize_text_field(wp_unslash($_POST["\x6f\x70\x74\x69\157\x6e"])));
        switch ($yq) {
            case "\x6d\157\x5f\x70\162\x6f\x63\x74\157\x5f\154\x6f\147\151\x6e":
                $this->mo_procto_login();
                goto ES;
            case "\155\x6f\x5f\x70\x72\x6f\x63\x74\157\x5f\x6c\x69\x63\145\x6e\163\145\x5f\166\x65\x72\x69\x66\x69\x63\141\164\151\x6f\156":
                $this->mo_procto_verify_license();
                goto ES;
            case "\155\157\x5f\x70\x72\157\x63\164\157\137\162\145\x6d\157\x76\x65\x5f\141\x63\x63\157\165\156\x74":
                $this->mo_procto_remove_account();
                goto ES;
            case "\x6d\157\x5f\160\x72\x6f\x63\x74\x6f\137\x72\145\155\x6f\166\x65\x5f\165\163\x65\162\x6e\141\x6d\145\x5f\160\141\x73\x73\x77\x6f\162\x64":
                $this->mo_procto_remove_username_password();
                goto ES;
            case "\155\x6f\x5f\160\x72\x6f\x63\164\157\x5f\165\160\x64\x61\x74\145\137\154\151\143\x65\156\x73\x65":
                $this->mo_procto_update_licenses();
        }
        gl:
        ES:
        cg:
    }
    public function mo_procto_update_licenses()
    {
        $o3 = isset($_POST["\x6e\157\x6e\143\145"]) ? sanitize_text_field(wp_unslash($_POST["\156\x6f\156\143\145"])) : '';
        if (!wp_verify_nonce($o3, "\x6d\x6f\137\160\x72\157\x63\164\x6f\137\x75\x70\144\141\x74\145\x5f\x6c\151\143\145\x6e\x73\145\137\163\164\x61\164\x75\163")) {
            goto qI;
        }
        if (!current_user_can("\155\141\156\x61\147\145\x5f\x6f\160\x74\151\x6f\156\x73")) {
            goto WQ;
        }
        Mo_License_Service::refresh_license_expiry();
        WQ:
        goto PE;
        qI:
        do_action("\160\x72\157\143\164\157\x5f\x73\x68\157\x77\x5f\155\x65\163\x73\x61\147\x65\x5f\160\165\142\x6c\x69\x63", "\x53\x6f\x6d\x65\164\150\151\x6e\147\x20\127\145\156\164\40\127\x72\x6f\156\x67", "\x45\122\x52\x4f\x52");
        wp_send_json("\x4e\157\156\x63\145\x5f\x65\x72\x72\157\162");
        PE:
    }
    public function mo_procto_remove_username_password()
    {
        $o3 = isset($_POST["\x6e\157\156\x63\145"]) ? sanitize_text_field(wp_unslash($_POST["\156\157\156\143\145"])) : '';
        if (wp_verify_nonce($o3, "\155\157\x5f\160\162\157\143\164\x6f\137\156\x6f\156\x63\x65\x5f\162\x65\155\x6f\x76\145\137\165\163\145\162")) {
            goto V4;
        }
        wp_send_json("\116\x4f\x4e\x43\105\137\x45\122\122\117\122");
        V4:
        update_site_option("\155\x6f\x5f\160\162\x6f\143\x74\x6f\x5f\x76\x65\x72\151\146\x69\145\144\137\154\151\x63\x65\156\x73\x65\x5f\x6b\x65\171", 0);
        update_site_option("\155\157\137\x70\x72\x6f\x63\164\157\x5f\141\x64\x6d\151\x6e\137\x72\x65\x67\x69\163\164\x72\x61\x74\151\157\x6e\137\x73\x74\x61\164\x75\x73", "\115\x4f\137\120\x52\x4f\103\124\x4f\137\126\x45\122\111\106\131\137\x43\125\x53\124\x4f\x4d\105\122");
        delete_site_option("\x6d\157\137\160\x72\157\x63\164\157\x5f\154\153");
        delete_site_option("\155\157\x5f\160\x72\157\x63\164\157\137\143\165\x73\164\x6f\x6d\145\162\113\145\171");
        wp_send_json("\123\x55\x43\103\105\x53\123");
    }
    public function mo_procto_remove_account()
    {
        $o3 = isset($_POST["\156\157\x6e\143\x65"]) ? sanitize_text_field(wp_unslash($_POST["\156\157\156\x63\x65"])) : '';
        if (wp_verify_nonce($o3, "\155\157\137\x70\162\157\x63\164\157\x5f\162\x65\x6d\x6f\x76\x65\x5f\x61\x63\x63\157\x75\156\x74\x5f\x6c\x69\x63\145\x6e\163\145")) {
            goto k4;
        }
        do_action("\160\x72\157\x63\x74\x6f\137\163\150\157\x77\137\x6d\145\163\163\x61\x67\145\137\160\x75\x62\154\151\143", "\x53\x6f\155\145\x74\150\x69\x6e\x67\40\x57\x65\x6e\x74\40\x57\162\157\x6e\147", "\x45\x52\x52\x4f\x52");
        wp_send_json("\x4e\157\x6e\143\145\137\x65\162\x72\x6f\162");
        k4:
        $el = get_site_option("\155\157\137\160\162\x6f\143\x74\157\137\143\165\163\164\x6f\155\x65\162\137\164\x6f\x6b\x65\156");
        $zJ = $this->mo_procto_decrypt_data(get_site_option("\x6d\157\x5f\x70\x72\157\143\164\x6f\137\154\153"), $el);
        $QY = $this->mo_procto_update_status($zJ);
        delete_site_option("\155\x6f\137\x70\162\157\x63\x74\x6f\137\145\155\141\151\x6c");
        delete_site_option("\x6d\x6f\x5f\160\x72\x6f\143\164\157\137\143\165\163\164\x6f\x6d\145\162\113\145\171");
        delete_site_option("\155\x6f\x5f\x70\162\157\x63\164\x6f\137\x61\160\151\137\x6b\x65\171");
        delete_site_option("\155\x6f\137\160\x72\157\x63\164\x6f\x5f\143\165\163\x74\x6f\x6d\x65\x72\137\164\x6f\153\145\x6e");
        delete_site_option("\x6d\x6f\x5f\160\x72\x6f\143\164\157\137\166\x65\162\151\x66\x69\x65\144\x5f\x6c\x69\x63\x65\x6e\163\145\x5f\x6b\145\x79");
        delete_site_option("\x6d\x6f\137\160\x72\157\x63\x74\157\137\143\x6c\157\x75\x64\x5f\x75\x70\x6c\x6f\141\x64\x5f\145\x78\151\x73\x74\163");
        delete_site_option("\155\x6f\x5f\160\x72\157\x63\x74\x6f\x5f\x70\164\137\163\164\x61\x74");
    }
    public function mo_procto_verify_license()
    {
        $o3 = isset($_POST["\x6e\157\156\x63\145"]) ? sanitize_text_field(wp_unslash($_POST["\x6e\157\x6e\143\x65"])) : '';
        if (wp_verify_nonce($o3, "\155\x6f\137\160\162\x6f\143\164\x6f\137\x6e\x6f\156\x63\x65\137\166\x65\x72\x69\146\171\137\x6c\x6e")) {
            goto Fg;
        }
        wp_send_json("\116\x4f\x4e\103\105\137\x45\x52\122\117\x52");
        Fg:
        $QI = isset($_POST["\x6d\x6f\137\x70\162\x6f\x63\x74\157\137\x6c\151\x63\145\x6e\x63\x65\137\153\x65\x79"]) ? htmlspecialchars(trim(sanitize_text_field(wp_unslash($_POST["\155\x6f\137\160\162\157\x63\164\x6f\137\154\x69\143\145\156\x63\x65\137\153\x65\171"])))) : '';
        if (empty($QI)) {
            goto so;
        }
        $jg = $this->mo_procto_check_customer_lic();
        if ($jg) {
            goto Uo;
        }
        return;
        Uo:
        $jg = json_decode($jg, true);
        $iV = false;
        if (!isset($jg["\x6c\x69\x63\145\x6e\x73\x65\105\x78\160\151\x72\171"])) {
            goto E3;
        }
        $O1 = $jg["\154\x69\143\145\x6e\x73\145\105\x78\x70\x69\x72\x79"];
        $MH = strtotime($O1);
        $q4 = time();
        if (!($MH < $q4)) {
            goto N0;
        }
        $iV = true;
        N0:
        E3:
        if (strcasecmp($jg["\x73\164\141\164\165\163"], "\123\x55\x43\x43\x45\123\x53") == 0) {
            goto nl;
        }
        $L_ = Proctoring_For_Lms_Constants::HOST_NAME . "\57\155\157\141\163\x2f\x6c\157\147\151\156\77\x72\x65\x64\151\162\x65\143\164\125\162\x6c\x3d" . Proctoring_For_Lms_Constants::HOST_NAME . "\57\x6d\x6f\141\163\x2f\x69\156\x69\164\x69\141\154\x69\x7a\145\x70\x61\x79\155\x65\x6e\x74\46\162\145\x71\x75\x65\163\x74\117\162\x69\147\151\x6e\x3d" . Proctoring_For_Lms_Constants::PLAN_NAME . '';
        wp_send_json("\103\157\165\154\144\x20\x6e\157\x74\40\x66\x69\x6e\144\x20\x61\156\171\40\x70\154\x61\156\x20\x77\x69\164\x68\x20\164\150\x69\x73\40" . $this->mo_procto_add_link("\x43\x6c\x69\x63\x6b\40\150\145\x72\145", $L_) . "\40\x74\157\x20\x70\165\x72\143\x68\x61\x73\x65\40\x74\x68\145\x20\x70\x6c\141\x6e\56");
        goto fU;
        nl:
        $wL = 1;
        if ($wL) {
            goto NC;
        }
        $az = $jg["\156\157\117\x66\123\165\x62\x53\151\x74\145\163"];
        wp_send_json("\131\157\165\x20\150\141\x76\x65\x20\x70\x75\162\143\x68\141\x73\x65\x64\40\164\x68\145\x20\154\x69\143\x65\156\x73\145\x20\146\157\x72\x20\x3c\x62\x3e" . $jg["\x6e\x6f\x4f\x66\x53\x75\x62\123\151\164\x65\x73"] . "\x20\163\151\164\145\x73\x3c\x2f\142\76\x2e\40\102\165\x74\40\x79\157\165\40\150\x61\166\145\40\155\157\162\x65\40\163\x69\x74\x65\163\40\x69\x6e\x20\171\x6f\x75\162\x20\x6d\165\154\x74\x69\163\x69\x74\145\x20\x6e\145\164\167\x6f\x72\x6b\x2e");
        goto dY;
        NC:
        if ($wL) {
            goto ot;
        }
        $az = $jg["\156\x6f\117\x66\123\165\x62\123\x69\x74\145\x73"];
        ot:
        $el = get_site_option("\155\x6f\x5f\x70\162\x6f\x63\164\x6f\x5f\x63\165\x73\164\x6f\155\145\x72\x5f\164\x6f\153\x65\x6e");
        update_site_option("\x6d\157\x5f\x70\162\157\143\x74\x6f\137\x70\x74\x5f\163\x74\141\x74", $this->mo_procto_encrypt_data($jg["\x6c\x69\x63\x65\x6e\x73\x65\x50\154\141\x6e"], $el));
        $jg = json_decode($this->mo_procto_vl($QI, false), true);
        if (!$iV) {
            goto Ko;
        }
        $QY = $this->mo_procto_update_status($QI);
        $L_ = Proctoring_For_Lms_Constants::HOST_NAME . "\x2f\155\157\141\163\57\154\157\x67\151\x6e\77\162\x65\144\x69\162\145\x63\164\x55\162\x6c\x3d" . Proctoring_For_Lms_Constants::HOST_NAME . "\57\x6d\x6f\141\163\x2f\x69\x6e\151\164\151\x61\154\x69\172\x65\x70\141\171\x6d\x65\x6e\x74\x26\x72\x65\161\x75\x65\x73\164\117\162\x69\x67\x69\156\75" . Proctoring_For_Lms_Constants::PLAN_NAME . '';
        wp_send_json("\x59\x6f\x75\162\x20\120\x6c\141\x6e\x20\150\141\x73\40\142\x65\145\x6e\40\145\x78\x70\151\162\x65\x64\x20\x70\x6c\145\x61\x73\x65\40\162\x65\156\x65\167\x20\x79\157\x75\x72\x20\160\154\141\156\x2e" . $this->mo_procto_add_link("\x43\x6c\x69\x63\x6b\x20\x68\145\162\145", $L_) . "\x20\164\157\x20\x72\x65\156\145\167\40\171\157\165\162\40\x70\x6c\x61\x6e\x2e");
        goto bA;
        Ko:
        if (strcasecmp($jg["\163\164\x61\164\x75\163"], "\x53\125\x43\x43\105\123\123") == 0) {
            goto Av;
        }
        if (strcasecmp($jg["\x73\164\x61\x74\x75\163"], "\x46\x41\111\114\105\x44") == 0) {
            goto eP;
        }
        wp_send_json("\101\156\x20\145\162\162\157\x72\x20\x6f\143\x63\x75\162\x65\x64\40\x77\150\x69\154\x65\40\160\162\x6f\x63\145\x73\163\x69\156\147\x20\x79\157\165\162\x20\162\145\x71\x75\x65\163\164\56\x20\120\154\145\141\163\x65\40\124\162\171\x20\141\x67\x61\151\x6e\56");
        goto UD;
        Av:
        update_site_option("\155\157\x5f\160\x72\157\143\x74\157\x5f\166\x6c\137\143\x68\145\143\153\137\x74", time());
        if ($jg["\x69\163\124\162\151\x61\154"] == 1) {
            goto a0;
        }
        update_option("\x6d\157\137\160\x72\x6f\143\164\x6f\137\165\x74\x69\x6c\151\x74\x79\x5f\x6b\x65\171\137\163\x74\141\x74", $this->mo_procto_encrypt_data("\160\x72\x65\x6d\151\x75\155", $el));
        goto n_;
        a0:
        update_option("\x6d\157\x5f\160\x72\157\x63\164\x6f\x5f\x75\164\x69\154\x69\164\x79\137\153\x65\x79\137\x73\x74\x61\x74", $this->mo_procto_encrypt_data("\x74\162\151\141\154", $el));
        n_:
        $lX = get_site_option("\163\x69\164\145\x75\x72\154");
        update_site_option("\155\157\137\160\x72\x6f\x63\164\157\137\x6c\153", $this->mo_procto_encrypt_data($QI, $el));
        if ($wL) {
            goto dw;
        }
        update_site_option("\x6d\x6f\137\160\162\157\x63\157\x74\157\137\x6e\157\x5f\163\142\x73", $this->mo_procto_encrypt_data($az, $el));
        dw:
        $ws = "\x59\x6f\x75\162\x20\x6c\151\x63\145\x6e\163\x65\x20\151\x73\40\166\x65\x72\x69\x66\151\145\x64\56\x20\131\x6f\x75\40\x63\x61\x6e\40\156\x6f\x77\40\x73\145\x74\x75\160\40\x74\150\x65\x20\x70\154\165\x67\151\x6e\56";
        update_site_option("\x6d\157\x5f\x70\162\x6f\x63\x74\x6f\137\x6d\145\x73\163\141\147\x65", $ws);
        $current_user = wp_get_current_user();
        update_site_option("\155\x6f\137\x70\x72\x6f\143\x74\157\x5f\x6d\151\x6e\151\x6f\162\x61\x6e\x67\145\x5f\x61\x64\155\151\156", $current_user->ID);
        update_site_option("\x6d\157\137\160\162\x6f\x63\x74\x6f\137\x76\145\162\151\x66\x69\145\x64\137\154\x69\143\145\x6e\x73\x65\137\153\145\x79", 1);
        update_site_option("\155\157\x5f\160\x72\157\143\164\x6f\x5f\x63\x32\154\x30\132\x56\71\61\x63\155\167\x3d", $this->mo_procto_encrypt_data($lX, $el));
        update_site_option("\x6d\157\137\160\162\x6f\x63\x74\x6f\137\141\x64\155\x69\156\x5f\162\x65\x67\151\x73\x74\162\x61\164\x69\157\156\137\163\x74\x61\164\165\163", "\115\117\x5f\120\122\x4f\103\124\117\x5f\x43\x55\123\x54\117\x4d\x45\x52\137\122\x45\107\x49\123\124\x45\122\x45\x44\137\123\x55\x43\103\105\x53\123");
        wp_send_json("\123\x55\103\103\105\123\x53");
        goto UD;
        eP:
        if (strcasecmp($jg["\x6d\145\163\x73\x61\x67\x65"], "\103\157\x64\x65\40\x68\141\163\40\105\170\x70\151\162\x65\x64") == 0) {
            goto ci;
        }
        wp_send_json("\131\x6f\x75\x20\x68\141\x76\x65\40\145\x6e\x74\145\x72\x65\144\x20\141\156\40\x69\x6e\166\x61\154\151\144\40\154\x69\x63\x65\156\163\x65\x20\153\145\x79\56\x20\120\154\145\x61\x73\145\x20\x65\156\x74\145\162\40\141\40\166\141\154\x69\x64\40\154\x69\x63\x65\156\x73\145\x20\153\145\171\56");
        goto ly;
        ci:
        $L_ = Proctoring_For_Lms_Constants::HOST_NAME . "\x2f\x6d\x6f\x61\163\57\154\157\x67\x69\x6e\x3f\162\145\x64\x69\x72\x65\x63\x74\125\162\x6c\75" . Proctoring_For_Lms_Constants::HOST_NAME . "\x2f\155\x6f\x61\163\x2f\151\156\x69\164\151\141\154\151\172\145\160\x61\x79\x6d\x65\x6e\164\46\x72\x65\161\x75\x65\x73\x74\117\x72\x69\147\x69\x6e\x3d" . Proctoring_For_Lms_Constants::PLAN_NAME . '';
        wp_send_json("\x4c\x69\143\x65\156\x73\x65\x20\x6b\145\x79\x20\171\157\165\40\x68\141\x76\145\40\145\x6e\x74\x65\x72\145\144\40\x68\141\163\40\141\154\x72\x65\x61\144\171\x20\142\145\x65\156\x20\x75\163\x65\144\56\40\120\x6c\x65\141\163\145\x20\145\156\x74\x65\162\x20\141\40\x6b\x65\x79\40\x77\150\x69\x63\x68\x20\150\x61\x73\x20\156\157\x74\x20\x62\145\145\x6e\40\165\163\x65\x64\40\142\x65\146\x6f\x72\x65\x20\x6f\156\40\x61\x6e\171\x20\x6f\x74\x68\x65\162\x20\x69\156\x73\x74\x61\156\x63\145\x20\x6f\x72\40\x69\146\40\x79\157\165\x20\150\141\x76\x65\x20\145\x78\x61\x75\x73\x74\x65\x64\40\141\154\x6c\40\171\x6f\165\162\40\153\145\x79\163\40\164\150\145\156\40" . $this->mo_procto_add_link("\103\x6c\x69\x63\153\x20\x68\145\162\145", $L_) . "\x20\164\x6f\x20\x62\x75\171\x20\x6d\x6f\162\x65\56");
        ly:
        UD:
        bA:
        dY:
        fU:
        so:
    }
    public static function mo_procto_update_status($zJ)
    {
        $L_ = Proctoring_For_Lms_Constants::HOST_NAME . "\57\155\x6f\x61\x73\x2f\141\160\151\x2f\142\x61\x63\153\165\x70\x63\x6f\144\x65\57\165\160\144\x61\x74\145\x73\164\x61\x74\165\x73";
        $Dt = get_site_option("\155\157\137\160\x72\x6f\143\164\157\x5f\143\165\x73\164\157\155\145\x72\x4b\145\x79");
        $vA = get_site_option("\x6d\x6f\x5f\x70\162\157\143\x74\x6f\137\x61\160\x69\x5f\x6b\x65\171");
        $Kt = round(microtime(true) * 1000);
        $Md = $Dt . number_format($Kt, 0, '', '') . $vA;
        $gi = hash("\x73\150\x61\x35\61\62", $Md);
        $Kt = number_format($Kt, 0, '', '');
        $el = get_site_option("\x6d\x6f\137\x70\x72\x6f\x63\x74\157\137\x63\165\163\164\157\x6d\x65\162\x5f\x74\x6f\153\x65\x6e");
        $zJ = self::mo_procto_decrypt_data(get_site_option("\x6d\157\137\x70\x72\157\143\x74\157\137\154\153"), $el);
        $EG = array("\143\157\144\145" => $zJ, "\143\165\163\164\157\x6d\145\162\113\145\171" => $Dt, "\141\x64\x64\151\164\x69\157\x6e\141\x6c\106\x69\145\x6c\x64\163" => array("\146\151\x65\154\x64\x31" => home_url()));
        $pU = wp_json_encode($EG);
        $Kt = number_format($Kt, 0, '', '');
        $ww = array("\x43\157\x6e\x74\145\156\x74\55\124\171\x70\145" => "\141\x70\x70\x6c\x69\x63\x61\x74\151\157\x6e\57\152\163\x6f\156", "\x43\165\x73\x74\x6f\x6d\145\x72\55\x4b\x65\171" => $Dt, "\124\151\x6d\x65\163\x74\x61\155\160" => $Kt, "\101\x75\164\150\x6f\162\151\172\141\x74\x69\x6f\x6e" => $gi);
        $OL = new Proctoring_For_Lms_Curl();
        $QY = $OL->mo_procto_make_curl_call($L_, $pU, $ww);
        return $QY;
    }
    public function mo_procto_add_link($b0, $Ma)
    {
        $mA = "\x3c\x61\x20\x68\162\x65\146\x3d\47" . $Ma . "\x27\76" . $b0 . "\74\x2f\141\76";
        return $mA;
    }
    public function mo_procto_validate_user_plan()
    {
        $el = get_site_option("\155\x6f\137\160\162\x6f\x63\x74\x6f\137\x63\x75\x73\164\x6f\155\x65\x72\x5f\x74\157\x6b\145\x6e");
        $IE = get_site_option("\155\157\x5f\x70\x72\x6f\x63\x74\157\137\x70\164\x5f\163\164\x61\x74");
        if (!(!empty($el) && !empty($IE))) {
            goto ac;
        }
        return $this->mo_procto_decrypt_data($IE, $el) === "\167\x70\x5f\x70\162\157\x63\164\x6f\162\151\156\x67\x5f\x65\156\x74\x65\x72\x70\x72\x69\x73\145\x5f\x70\154\141\156" ? true : false;
        ac:
        return false;
    }
    public static function mo_procto_encrypt_data($f1, $el)
    {
        $EP = $f1;
        $B5 = "\x41\x45\x53\55\61\62\x38\55\x43\x42\103";
        $fG = openssl_cipher_iv_length($B5);
        $Mg = openssl_random_pseudo_bytes($fG);
        $BV = openssl_encrypt($EP, $B5, $el, $lS = OPENSSL_RAW_DATA, $Mg);
        $yU = hash_hmac("\x73\x68\141\x32\65\x36", $BV, $el, $vF = true);
        $Vi = base64_encode($Mg . $yU . $BV);
        return $Vi;
    }
    public static function mo_procto_decrypt_data($f1, $el)
    {
        $jZ = base64_decode($f1);
        $B5 = "\101\105\123\x2d\x31\x32\x38\55\x43\102\x43";
        $fG = openssl_cipher_iv_length($B5);
        $Mg = substr($jZ, 0, $fG);
        $yU = substr($jZ, $fG, $Eh = 32);
        $BV = substr($jZ, $fG + $Eh);
        $Gm = openssl_decrypt($BV, $B5, $el, $lS = OPENSSL_RAW_DATA, $Mg);
        $O7 = hash_hmac("\163\x68\141\x32\x35\66", $BV, $el, $vF = true);
        $nr = '';
        if (!(is_string($yU) && is_string($O7))) {
            goto tA;
        }
        if (!hash_equals($yU, $O7)) {
            goto OT;
        }
        $nr = $Gm;
        OT:
        tA:
        return $nr;
    }
    public function mo_procto_vl($zJ, $ma)
    {
        $L_ = Proctoring_For_Lms_Constants::HOST_NAME . "\57\155\x6f\141\x73\x2f\162\145\x73\x74\x2f\x63\165\163\x74\157\155\x65\162\x2f\x6c\151\x63\145\x6e\x73\145";
        $Dt = get_site_option("\x6d\x6f\137\160\x72\x6f\x63\164\157\137\143\165\x73\164\157\155\145\x72\113\145\x79");
        $vA = get_site_option("\155\157\x5f\160\x72\x6f\143\164\x6f\x5f\x61\x70\x69\x5f\153\145\171");
        $Kt = round(microtime(true) * 1000);
        $Md = $Dt . number_format($Kt, 0, '', '') . $vA;
        $gi = hash("\163\x68\x61\65\x31\x32", $Md);
        $Kt = number_format($Kt, 0, '', '');
        if ($ma) {
            goto kQ;
        }
        $L_ = Proctoring_For_Lms_Constants::HOST_NAME . "\x2f\x6d\x6f\x61\163\x2f\x61\160\x69\57\x62\141\x63\x6b\x75\x70\x63\157\x64\x65\x2f\x76\145\162\x69\x66\171";
        goto UU;
        kQ:
        $L_ = Proctoring_For_Lms_Constants::HOST_NAME . "\57\155\x6f\x61\x73\x2f\x61\160\151\x2f\142\141\143\x6b\165\x70\x63\157\x64\145\57\143\150\x65\x63\x6b";
        UU:
        $EG = array("\143\x6f\144\145" => $zJ, "\x63\165\163\164\x6f\x6d\145\162\113\x65\171" => $Dt, "\x61\144\x64\x69\x74\x69\x6f\x6e\x61\x6c\106\151\145\x6c\144\x73" => array("\146\151\x65\x6c\144\61" => home_url()));
        $pU = wp_json_encode($EG);
        $ww = array("\x43\157\156\x74\145\156\x74\55\x54\171\x70\145" => "\141\160\x70\x6c\x69\143\141\164\151\157\156\x2f\x6a\163\x6f\x6e", "\x43\x75\163\x74\157\155\145\x72\55\113\145\171" => $Dt, "\124\x69\x6d\145\163\164\141\x6d\160" => $Kt, "\x41\165\x74\x68\x6f\162\151\172\141\x74\x69\157\156" => $gi);
        $OL = new Proctoring_For_Lms_Curl();
        $QY = $OL->mo_procto_make_curl_call($L_, $pU, $ww);
        return $QY;
    }
    public function mo_procto_check_customer_lic()
    {
        $L_ = Proctoring_For_Lms_Constants::HOST_NAME . "\x2f\155\x6f\141\163\57\x72\145\163\x74\x2f\143\165\x73\164\157\155\145\x72\57\154\151\x63\145\x6e\163\145";
        $Dt = get_site_option("\155\x6f\x5f\x70\162\157\x63\x74\x6f\137\143\x75\x73\x74\157\155\145\162\113\145\171");
        $vA = get_site_option("\x6d\157\137\x70\x72\x6f\x63\164\x6f\137\x61\x70\x69\137\x6b\x65\171");
        $Kt = round(microtime(true) * 1000);
        $Md = $Dt . number_format($Kt, 0, '', '') . $vA;
        $gi = hash("\163\150\x61\x35\x31\x32", $Md);
        $Kt = number_format($Kt, 0, '', '');
        if (!is_multisite()) {
            goto FA;
        }
        $EG = array("\x63\x75\x73\164\157\155\145\162\111\144" => $Dt, "\141\x70\x70\154\151\143\x61\164\151\x6f\x6e\116\x61\x6d\145" => Proctoring_For_Lms_Constants::PLAN_TYPE);
        goto fq;
        FA:
        $EG = array("\143\165\x73\164\157\x6d\145\162\111\144" => $Dt, "\141\x70\160\154\151\x63\141\x74\x69\157\x6e\x4e\141\155\x65" => Proctoring_For_Lms_Constants::PLAN_TYPE);
        fq:
        $pU = wp_json_encode($EG);
        $ww = array("\103\157\156\x74\x65\x6e\x74\x2d\x54\171\x70\x65" => "\141\x70\160\x6c\x69\143\141\x74\151\157\x6e\x2f\152\x73\157\x6e", "\x43\165\163\164\x6f\x6d\x65\x72\x2d\x4b\145\x79" => $Dt, "\124\151\155\145\x73\x74\x61\x6d\x70" => $Kt, "\x41\x75\x74\150\157\162\151\x7a\x61\164\x69\157\156" => $gi);
        $OL = new Proctoring_For_Lms_Curl();
        $QY = $OL->mo_procto_make_curl_call($L_, $pU, $ww);
        return $QY;
    }
    public function mo_procto_login()
    {
        $o3 = isset($_POST["\x6e\157\x6e\143\x65"]) ? sanitize_text_field(wp_unslash($_POST["\x6e\x6f\156\x63\145"])) : '';
        if (wp_verify_nonce($o3, "\x6d\157\137\160\162\x6f\x63\x74\x6f\x5f\156\x6f\156\x63\x65\137\x6c\x6f\x67\151\156")) {
            goto VY;
        }
        wp_send_json("\116\x4f\x4e\x43\105\137\111\x53\x53\125\x45");
        VY:
        $w5 = isset($_POST["\165\x73\x65\x72\x6e\x61\155\145"]) ? sanitize_email(wp_unslash($_POST["\x75\163\145\162\156\141\155\x65"])) : '';
        $WU = isset($_POST["\160\x61\x73\163\167\x6f\162\x64"]) ? $_POST["\x70\141\x73\163\167\x6f\x72\x64"] : '';
        if (!($this->mo_procto_check_empty_or_null($w5) || $this->mo_procto_check_empty_or_null($WU))) {
            goto ME;
        }
        wp_send_json("\105\115\x50\124\131\137\x55\116\137\117\122\137\120\x53");
        ME:
        $this->mo_procto_get_current_customer($w5, $WU);
    }
    public function mo_procto_get_current_customer($w5, $WU)
    {
        $user = wp_get_current_user();
        $jg = $this->get_customer_key($w5, $WU);
        $Dt = json_decode($jg, true);
        if (json_last_error() == JSON_ERROR_NONE) {
            goto eE;
        }
        update_site_option("\x76\145\162\151\146\171\137\143\x75\x73\164\157\x6d\145\x72", "\x74\x72\165\145");
        wp_send_json("\x41\x43\103\117\x55\x4e\124\x5f\x45\x58\x49\x53\x54\123");
        goto uz;
        eE:
        if (!isset($Dt["\x70\x68\157\x6e\145"])) {
            goto yW;
        }
        update_site_option("\x61\144\155\151\x6e\137\160\x68\x6f\156\145", $Dt["\160\150\x6f\156\145"]);
        yW:
        update_site_option("\x6d\157\x5f\160\x72\x6f\143\164\157\137\x61\x64\x6d\151\x6e\137\162\x65\x67\151\x73\164\162\x61\164\151\x6f\x6e\x5f\x73\164\x61\164\x75\163", "\x4d\x4f\137\x50\122\x4f\x43\x54\x4f\x5f\x43\x55\123\124\117\x4d\105\122\137\126\x45\122\x49\106\x59\137\x4c\x49\103\x45\116\123\x45\137\x4b\x45\131");
        update_site_option("\155\x6f\137\x70\162\157\143\164\x6f\x5f\x65\155\x61\x69\x6c", $w5);
        $dB = isset($Dt["\x69\144"]) ? $Dt["\151\144"] : null;
        $fk = isset($Dt["\x61\160\x69\x4b\x65\171"]) ? $Dt["\x61\160\151\x4b\x65\171"] : null;
        $r4 = isset($Dt["\164\x6f\x6b\145\x6e"]) ? $Dt["\164\x6f\x6b\145\x6e"] : '';
        $EJ = isset($Dt["\141\x70\160\123\145\x63\162\x65\164"]) ? $Dt["\x61\x70\x70\x53\145\x63\162\x65\x74"] : '';
        if (null !== $dB && null !== $fk) {
            goto fw;
        }
        wp_send_json("\x41\103\x43\x4f\x55\x4e\x54\137\105\x58\111\123\x54\123");
        goto k9;
        fw:
        $this->mo_procto_save_success_customer_config($w5, $Dt["\151\x64"], $Dt["\141\160\x69\x4b\x65\x79"], $Dt["\164\157\x6b\x65\156"], $Dt["\x61\x70\x70\x53\x65\143\x72\145\164"]);
        wp_send_json("\122\x45\x47\x5f\123\x55\103\103\105\123\x53");
        k9:
        return;
        uz:
    }
    public function mo_procto_save_success_customer_config($w5, $Q6, $vA, $OV, $sf)
    {
        update_site_option("\x6d\157\137\160\162\x6f\x63\x74\157\137\x63\165\163\x74\x6f\155\145\162\x4b\145\x79", $Q6);
        update_site_option("\155\x6f\x5f\160\x72\157\x63\164\157\x5f\141\160\x69\x5f\153\145\171", $vA);
        update_site_option("\x6d\157\137\x70\162\x6f\143\164\157\137\x63\165\163\164\157\155\145\162\137\164\x6f\153\145\156", $OV);
        update_site_option("\x6d\157\137\160\x72\x6f\x63\x74\x6f\x5f\141\x70\160\137\163\145\143\162\x65\164", $sf);
        update_site_option("\x6d\157\137\160\x72\157\143\x74\x6f\137\x72\x65\147\x69\163\x74\162\x61\164\151\x6f\156\137\163\164\141\x74\165\x73", "\123\125\x43\x43\105\123\x53");
        delete_site_option("\x6d\x6f\x5f\x70\x72\157\x63\164\x6f\137\x76\145\162\x69\x66\x79\137\x63\165\x73\164\157\x6d\x65\162");
        delete_site_option("\x6d\x6f\137\x70\162\157\143\164\157\x5f\x70\141\163\x73\x77\x6f\x72\144");
    }
    public function get_customer_key($w5, $WU)
    {
        $L_ = Proctoring_For_Lms_Constants::HOST_NAME . "\57\x6d\157\x61\x73\x2f\162\145\x73\x74\57\x63\165\163\164\x6f\x6d\x65\162\x2f\153\145\x79";
        $EG = array("\145\155\x61\x69\154" => $w5, "\x70\x61\x73\163\167\157\x72\x64" => $WU);
        $YG = wp_json_encode($EG);
        $OL = new Proctoring_For_Lms_Curl();
        $QY = $OL->mo_procto_make_curl_call($L_, $YG);
        return $QY;
    }
    public function mo_procto_check_empty_or_null($Zd)
    {
        if (!(!isset($Zd) || empty($Zd))) {
            goto ke;
        }
        return true;
        ke:
        return false;
    }
}
Sz:
