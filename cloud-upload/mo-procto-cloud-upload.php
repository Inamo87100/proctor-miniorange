<?php


if (defined("\101\x42\123\x50\x41\124\x48")) {
    goto s2;
}
exit;
s2:
if (class_exists("\120\x72\x6f\x63\x74\x6f\162\x69\156\147\137\x43\154\x6f\165\144\137\125\160\154\x6f\x61\144\x5f\111\156\151\164\x69\x61\x6c\x69\172\145")) {
    goto lu;
}
class Proctoring_Cloud_Upload_Initialize
{
    public function __construct()
    {
        $this->mo_procto_handle_request();
        $this->initialize();
    }
    private function initialize()
    {
        $HY = new Proctoring_For_Lms_Account();
        $bv = plugin_dir_path(__FILE__) . "\x68\141\x6e\x64\154\x65\x72";
        if (file_exists($bv) && $HY->mo_procto_validate_user_plan()) {
            goto v1;
        }
        update_option("\155\157\x5f\x70\x72\x6f\143\x74\157\x5f\x63\154\157\165\144\x5f\x75\160\x6c\157\x61\x64\137\x65\x78\x69\x73\164\x73", 0);
        goto pv;
        v1:
        update_option("\155\x6f\x5f\x70\x72\x6f\x63\164\157\x5f\143\154\x6f\x75\x64\x5f\165\160\x6c\x6f\141\x64\137\x65\170\x69\x73\x74\163", 1);
        if (get_option("\x6d\x6f\137\160\x72\157\143\x74\157\137\143\x6c\157\x75\144\x5f\x75\x70\x6c\x6f\141\x64\137\163\x77\151\164\x63\150")) {
            goto C1;
        }
        update_option("\155\157\137\x70\x72\157\x63\x74\x6f\x5f\143\154\157\x75\144\x5f\x75\160\154\x6f\141\x64\x5f\x73\167\x69\x74\143\150", "\60");
        C1:
        require_once plugin_dir_path(__FILE__) . "\x68\141\x6e\144\154\145\x72\57\155\x6f\x2d\x70\x72\157\x63\164\157\x2d\143\154\x6f\165\x64\x2d\165\x70\x6c\x6f\x61\x64\55\150\141\x6e\144\154\x65\162\x2e\x70\150\x70";
        new Proctoring_For_Lms_Cloud_Upload();
        pv:
    }
    public function mo_procto_handle_request()
    {
        if (!isset($_GET["\x63\157\144\145"])) {
            goto Ix;
        }
        $QY = $this->mo_procto_get_new_access_token(sanitize_text_field(wp_unslash($_GET["\x63\157\144\x65"])));
        if (!(null !== $QY)) {
            goto Sr;
        }
        if (is_wp_error($QY)) {
            goto vy;
        }
        $WE = wp_remote_retrieve_response_code($QY);
        if (200 === $WE) {
            goto P4;
        }
        echo "\x45\x72\x72\157\x72\40\x6f\x63\143\x75\x72\x65\144\x2e";
        goto Xi;
        P4:
        $tP = wp_remote_retrieve_body($QY);
        $JT = json_decode($tP);
        if (null === $JT) {
            goto i4;
        }
        $Za = $JT->access_token;
        $aX = $JT->refresh_token;
        update_site_option("\x6d\157\137\x70\162\157\143\x74\157\137\x61\143\x63\x65\x73\x73\137\164\x6f\153\145\x6e", $Za);
        update_site_option("\155\157\137\x70\x72\x6f\143\164\x6f\x5f\162\x65\146\162\x65\x73\150\x5f\x74\157\153\x65\x6e", $aX);
        echo "\74\150\x34\x3e\x43\x6f\156\x66\151\147\165\162\145\x64\x20\123\x75\143\143\x65\x73\163\x66\165\x6c\x6c\171\x21\74\x2f\x68\64\76";
        echo "\x3c\142\x75\x74\x74\157\156\40\x6f\156\143\x6c\151\x63\153\x3d\42\x77\151\156\x64\157\x77\56\143\x6c\157\163\x65\50\51\x22\x3e\104\157\156\x65\74\x2f\x62\x75\x74\x74\x6f\156\x3e";
        goto K4;
        i4:
        echo "\x45\x72\162\157\162\40\157\143\143\165\162\145\144";
        K4:
        Xi:
        goto Gv;
        vy:
        echo "\x45\x72\162\x6f\x72\40\x6f\143\x63\165\162\x65\x64";
        Gv:
        Sr:
        exit;
        Ix:
    }
    public function mo_procto_get_new_access_token($zJ)
    {
        $ii = get_site_option("\x6d\157\137\160\162\157\143\x74\157\x5f\x63\154\x69\145\x6e\164\x5f\x69\x64");
        $L1 = get_site_option("\155\157\137\x70\162\x6f\143\164\x6f\137\143\154\151\x65\x6e\x74\x5f\163\145\143\162\x65\164");
        $V_ = get_site_option("\x6d\x6f\x5f\x70\x72\157\x63\x74\157\137\162\x65\144\x69\162\x65\x63\164\x5f\x75\x72\151");
        if (!(!empty($ii) && !empty($L1))) {
            goto Vn;
        }
        $LT = $ii . "\x3a" . $L1;
        $s4 = base64_encode($LT);
        $c8 = "\x42\141\x73\x69\143\x20" . $s4;
        $L_ = "\x68\x74\164\160\163\x3a\x2f\x2f\x61\160\x69\56\144\162\x6f\160\x62\x6f\x78\x2e\x63\x6f\155\57\x6f\x61\x75\x74\x68\62\x2f\164\157\153\x65\156";
        $FA = array("\x67\x72\141\156\x74\137\x74\x79\x70\145" => "\x61\x75\164\x68\x6f\x72\151\x7a\141\x74\151\157\156\x5f\x63\x6f\144\x65", "\143\157\144\145" => $zJ, "\x72\x65\144\151\x72\x65\x63\x74\x5f\165\162\151" => $V_);
        $Su = http_build_query($FA);
        $JG = array("\150\x65\x61\x64\x65\x72\163" => array("\x41\x75\x74\150\x6f\x72\x69\172\x61\164\x69\x6f\156" => $c8, "\103\157\x6e\164\x65\156\x74\x2d\124\171\160\x65" => "\x61\160\160\x6c\151\143\x61\164\151\x6f\x6e\x2f\170\55\x77\167\167\55\146\x6f\162\x6d\x2d\165\x72\x6c\x65\x6e\143\x6f\x64\145\x64"), "\142\x6f\x64\x79" => $Su);
        $QY = wp_remote_post($L_, $JG);
        return $QY;
        Vn:
        return null;
    }
}
lu:
