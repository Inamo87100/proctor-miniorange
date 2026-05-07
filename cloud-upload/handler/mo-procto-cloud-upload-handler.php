<?php


if (defined("\101\102\123\120\101\x54\x48")) {
    goto SN;
}
exit;
SN:
if (class_exists("\120\162\157\143\164\157\162\151\x6e\x67\x5f\x46\157\162\x5f\114\x6d\x73\137\103\x6c\157\165\x64\137\125\160\154\x6f\x61\x64")) {
    goto rD;
}
class Proctoring_For_Lms_Cloud_Upload
{
    public function __construct()
    {
        add_action("\x77\x70\x5f\x65\156\x71\165\145\165\145\137\x73\x63\x72\x69\160\x74\163", array($this, "\145\x6e\161\165\x65\x75\x65\137\163\x63\162\151\x70\164\163"));
        add_action("\155\x6f\x5f\160\162\x6f\143\x74\157\137\143\x75\x73\164\157\x6d\137\x74\141\142\x5f\x61\x63\164\x69\x6f\x6e", array($this, "\155\157\x5f\x70\162\157\x63\x74\x6f\x5f\141\x64\x64\137\x63\x75\163\x74\x6f\155\x5f\x74\141\x62"), 10, 2);
        add_action("\155\x6f\137\160\162\x6f\x63\164\157\x5f\x63\165\x73\x74\x6f\x6d\x5f\x73\x77\x69\164\143\x68\137\x63\141\x73\x65", array($this, "\x6d\x6f\x5f\160\162\x6f\143\x74\157\x5f\141\x64\144\x5f\x63\165\x73\x74\x6f\155\137\x73\167\151\164\x63\150\x5f\143\x61\x73\x65"), 10, 1);
        add_action("\167\x70\x5f\141\x6a\x61\x78\x5f\155\x6f\137\x70\162\157\143\164\x6f\137\143\154\x6f\165\x64\x5f\165\160\154\x6f\141\144\137\141\x6a\141\170", array($this, "\155\x6f\x5f\160\x72\157\x63\164\157\x5f\x63\x6c\x6f\165\x64\x5f\x75\x70\x6c\157\141\144\x5f\x61\152\x61\x78"));
        add_action("\x61\144\155\151\x6e\x5f\x69\x6e\151\164", array($this, "\155\x6f\x5f\160\x72\x6f\x63\164\x6f\137\145\166\145\x6e\164\x73"));
        add_filter("\x63\162\157\156\137\163\143\x68\145\144\x75\154\x65\163", array($this, "\155\157\137\160\162\x6f\x63\x74\157\137\x63\x72\x6f\156\137\x73\150\145\144\165\x6c\x65\x73"));
        add_action("\x6d\157\x5f\160\162\x6f\143\164\x6f\x5f\x63\157\x6e\x76\x65\x72\x73\151\x6f\156\137\145\166\x65\156\x74", array($this, "\x6d\157\x5f\160\x72\x6f\x63\164\x6f\137\x74\x72\x69\x67\147\x65\162\x65\144\137\x65\x76\x65\156\x74"));
        require_once plugin_dir_path(__FILE__) . "\166\151\x65\x77\57\x6d\157\x2d\x70\x72\157\143\164\157\x2d\x63\x6c\x6f\x75\x64\x2d\156\x61\x76\55\x74\x61\x62\56\x70\x68\x70";
    }
    public function mo_procto_cloud_upload_ajax()
    {
        if (!(!isset($_POST["\156\x6f\x6e\x63\145"]) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST["\156\157\156\143\x65"])), "\155\x6f\55\160\162\157\143\x74\157\x2d\143\x6c\157\165\144\55\x75\160\x6c\157\141\x64\55\156\x6f\156\143\x65"))) {
            goto kU;
        }
        wp_send_json("\111\116\x56\101\114\x49\x44\x5f\116\x4f\116\103\x45");
        kU:
        if (isset($_POST["\x73\x77\151\x74\x63\150\137\x63\x6c\157\x75\x64\137\x75\x70\x6c\x6f\141\144"])) {
            goto NQ;
        }
        $ii = isset($_POST["\x63\154\151\x65\156\x74\x5f\151\144"]) ? preg_replace("\57\134\x73\53\x2f", '', sanitize_text_field(wp_unslash($_POST["\x63\154\151\145\156\x74\x5f\x69\144"]))) : '';
        $L1 = isset($_POST["\143\x6c\151\145\156\164\x5f\x73\145\x63\162\145\x74"]) ? preg_replace("\57\x5c\163\x2b\57", '', sanitize_text_field(wp_unslash($_POST["\x63\154\151\x65\156\164\x5f\x73\145\143\x72\x65\164"]))) : '';
        $HN = isset($_POST["\162\145\144\151\162\x65\x63\164\x5f\x75\x72\151"]) ? preg_replace("\57\x5c\163\53\x2f", '', sanitize_text_field(wp_unslash($_POST["\162\x65\144\151\x72\x65\x63\164\137\165\162\x69"]))) : '';
        update_site_option("\x6d\x6f\x5f\160\162\157\143\x74\x6f\137\143\154\151\x65\156\x74\x5f\x69\144", $ii);
        update_site_option("\155\157\137\160\x72\157\143\x74\x6f\x5f\143\x6c\151\x65\x6e\164\x5f\x73\145\x63\162\145\164", $L1);
        update_site_option("\155\157\137\160\162\x6f\143\x74\x6f\x5f\x72\145\144\151\x72\x65\x63\x74\x5f\x75\162\x69", $HN);
        $BW = "\x68\x74\x74\x70\x73\x3a\57\57\x77\167\167\x2e\144\x72\157\160\142\x6f\x78\x2e\143\157\155\x2f\157\x61\165\164\x68\62\x2f\141\165\x74\x68\x6f\162\151\x7a\x65\77\x63\x6c\151\x65\x6e\164\x5f\x69\144\75" . $ii . "\x26\164\x6f\x6b\x65\x6e\x5f\x61\143\x63\x65\163\x73\x5f\164\171\160\145\x3d\157\146\x66\x6c\151\156\145\x26\162\145\x73\160\157\x6e\x73\145\137\164\171\160\145\75\143\157\144\145\46\162\x65\144\x69\162\x65\143\164\137\x75\162\x69\x3d" . $HN;
        wp_send_json($BW);
        goto mz;
        NQ:
        $jX = sanitize_text_field(wp_unslash($_POST["\x73\x77\x69\x74\x63\150\x5f\x63\154\157\x75\144\x5f\x75\160\154\157\141\144"]));
        update_site_option("\155\157\x5f\x70\162\x6f\143\164\x6f\137\143\154\157\165\x64\x5f\x75\160\x6c\157\141\x64\x5f\x73\x77\x69\164\x63\x68", $jX);
        wp_send_json("\x53\x77\151\x74\x63\150\x20\x73\x74\141\164\165\163\40\165\x70\144\x61\164\x65\x64\x20\x73\x75\x63\143\x65\x73\163\x66\165\154\x6c\x79\56");
        mz:
    }
    public function mo_procto_events()
    {
        if (wp_next_scheduled("\155\x6f\x5f\x70\162\x6f\143\x74\x6f\137\143\157\x6e\166\145\162\x73\151\x6f\x6e\x5f\145\166\145\156\164")) {
            goto nA;
        }
        wp_schedule_event(time(), "\x32\61\60\x6d\x69\156", "\x6d\157\x5f\160\x72\157\x63\164\157\137\143\x6f\x6e\x76\145\x72\163\x69\x6f\156\137\x65\166\x65\x6e\164");
        nA:
        wp_enqueue_script("\155\157\x5f\160\162\157\143\164\157\x5f\x63\x6c\x6f\165\144\x5f\x75\160\154\x6f\141\x64\x5f\143\162\x65\144\137\163\143\x72\x69\160\x74", plugin_dir_url(__FILE__) . "\x6a\x73\x2f\155\x6f\x5f\x70\162\157\143\164\x6f\x5f\x63\154\157\165\144\137\x63\x6f\156\146\x69\147\56\155\x69\156\56\152\163", array("\x6a\161\x75\145\162\171"), PROCTORING_FOR_LMS_VERSION, false);
        wp_localize_script("\155\x6f\x5f\x70\162\157\x63\x74\x6f\x5f\x63\154\x6f\165\x64\137\165\160\154\157\141\144\137\143\162\x65\144\x5f\163\143\162\x69\160\x74", "\x6d\x6f\x5f\x70\162\x6f\x63\x74\x6f\137\x75\x70\154\157\x61\144\x5f\x6f\142\152\145\x63\164", array("\155\157\137\x70\162\157\x63\x74\x6f\137\x61\x64\x6d\151\x6e\137\165\162\154" => admin_url("\x61\x64\155\x69\x6e\x2d\141\152\x61\x78\56\x70\x68\x70"), "\x6e\157\156\143\x65" => wp_create_nonce("\155\157\55\160\162\x6f\x63\x74\x6f\55\x63\x6c\157\x75\144\55\x75\160\154\157\x61\144\x2d\156\157\x6e\x63\x65"), "\x61\x63\x63\x65\163\163\x5f\x74\x6f\153\145\156" => get_site_option("\155\x6f\x5f\160\x72\157\143\x74\157\x5f\x61\143\143\x65\163\x73\137\164\157\153\x65\156"), "\165\x73\x65\x72\137\x65\x6d\x61\151\x6c" => wp_get_current_user()->user_email));
    }
    public function enqueue_scripts()
    {
        $bl = new LMSFactory(get_site_option("\155\x6f\x5f\160\162\157\x63\164\157\x5f\x73\145\x6c\x65\143\164\137\x6c\x6d\x73"));
        $kv = $bl->fetch_quiz_id();
        $Qz = apply_filters("\155\x6f\137\x70\162\x6f\143\x74\x6f\137\154\151\x63\x65\156\163\145\137\x63\x68\x65\143\153", '');
        if (!($kv && $Qz && get_site_option("\x6d\x6f\x5f\145\x6e\141\142\154\145\137\160\x72\x6f\x63\164\x6f\x72\151\x6e\x67") && in_array($kv, get_site_option("\x6d\157\x5f\x65\156\x61\142\154\x65\137\160\x72\x6f\x63\x74\x6f\162\x69\x6e\x67")))) {
            goto oH;
        }
        if (!(get_site_option("\155\x6f\137\145\156\141\142\154\145\x5f\x76\151\x64\145\x6f\x5f\x72\145\143\x6f\162\144") && in_array($kv, get_site_option("\x6d\157\x5f\x65\x6e\141\142\154\145\137\166\151\144\145\x6f\x5f\162\145\143\x6f\x72\144")) && get_site_option("\155\157\137\x70\162\157\143\x74\x6f\137\x61\143\143\145\x73\163\x5f\164\157\153\145\x6e") && get_site_option("\155\157\137\x70\162\157\x63\x74\x6f\x5f\143\x6c\157\x75\x64\x5f\165\160\x6c\157\141\x64\137\163\167\151\x74\143\150") === "\61")) {
            goto S1;
        }
        wp_enqueue_script("\155\x6f\x5f\160\x72\157\143\x74\157\x5f\x63\x6c\x6f\x75\x64\137\x75\x70\154\157\x61\x64", plugin_dir_url(__FILE__) . "\152\x73\x2f\x6d\x6f\x5f\x70\x72\x6f\143\164\157\137\143\154\157\x75\x64\x5f\x75\x70\x6c\x6f\141\144\x2e\155\151\156\x2e\152\x73", array("\x6a\161\x75\x65\162\171"), "\x34\x30\x2e\61\56\60\56\x63\x75\163", false);
        wp_localize_script("\155\157\137\160\x72\x6f\x63\164\157\x5f\x63\x6c\157\165\x64\x5f\165\x70\154\x6f\x61\x64", "\155\157\x5f\160\x72\157\143\x74\157\x5f\143\x6c\x6f\x75\x64\x5f\x75\160\154\157\x61\144\x5f\157\142\x6a\x65\x63\164", array("\154\155\x73" => get_site_option("\x6d\157\137\x70\162\157\143\164\157\x5f\163\145\154\145\143\164\x5f\154\155\163"), "\141\143\x63\145\163\x73\137\x74\157\153\x65\156" => get_site_option("\155\x6f\x5f\160\x72\x6f\x63\164\x6f\x5f\x61\143\143\145\x73\163\x5f\x74\x6f\153\145\156"), "\165\163\145\162\x5f\145\x6d\141\151\154" => wp_get_current_user()->user_email, "\161\x75\151\x7a\x5f\x69\144" => $kv));
        S1:
        oH:
    }
    public function mo_procto_add_custom_tab($qw, $ld)
    {
        if (!get_option("\x6d\x6f\137\x70\x72\x6f\143\x74\x6f\137\x63\154\157\x75\144\x5f\165\x70\154\x6f\x61\x64\137\x65\x78\151\163\x74\163")) {
            goto KP;
        }
        mo_procto_cloud_upload_get_nav_tab($qw, $ld);
        KP:
    }
    public function mo_procto_add_custom_switch_case($ja)
    {
        if (!("\x70\162\x6f\x63\x74\x6f\55\143\x6c\157\165\144\55\x75\x70\x6c\x6f\x61\144" === $ja && get_option("\155\157\x5f\160\x72\x6f\143\x74\157\x5f\143\x6c\157\165\144\x5f\165\x70\x6c\x6f\141\144\x5f\x65\170\151\x73\x74\x73"))) {
            goto Fw;
        }
        require_once plugin_dir_path(__FILE__) . "\x76\151\x65\167\x2f\155\157\55\160\162\157\x63\164\x6f\55\x63\x6c\x6f\x75\x64\x2d\x69\x6e\x70\x75\x74\x2e\x70\150\160";
        Fw:
    }
    public function mo_procto_cron_shedules($eN)
    {
        if (isset($eN["\62\61\x30\155\x69\x6e"])) {
            goto zo;
        }
        $eN["\x32\x31\60\155\x69\x6e"] = array("\151\156\164\x65\162\x76\141\x6c" => 210 * 60, "\144\151\163\160\154\x61\171" => __("\x4f\156\x63\x65\40\145\x76\145\x72\171\x20\63\40\150\x6f\165\162\40\x61\x6e\x64\40\63\60\40\x6d\151\156\165\x74\x65\x73"));
        zo:
        if (isset($eN["\63\x30\155\x69\x6e"])) {
            goto v_;
        }
        $eN["\x33\60\155\151\156"] = array("\151\156\x74\x65\x72\x76\x61\x6c" => 30 * 60, "\x64\x69\x73\x70\154\x61\171" => __("\x4f\156\x63\145\40\x65\x76\x65\x72\x79\x20\63\60\x20\155\x69\156\x75\164\x65\x73"));
        v_:
        return $eN;
    }
    public function mo_procto_triggered_event()
    {
        $QY = $this->mo_procto_get_renewed_access_token();
        if (!(null !== $QY)) {
            goto CH;
        }
        if (is_wp_error($QY)) {
            goto Pr;
        }
        $WE = wp_remote_retrieve_response_code($QY);
        if (!(200 === $WE)) {
            goto MR;
        }
        $tP = wp_remote_retrieve_body($QY);
        $JT = json_decode($tP);
        if (!(null !== $JT)) {
            goto Gj;
        }
        $Za = $JT->access_token;
        update_site_option("\155\157\137\160\162\157\143\x74\157\137\x61\x63\x63\145\163\x73\137\x74\x6f\x6b\145\156", $Za);
        Gj:
        MR:
        Pr:
        CH:
    }
    public function mo_procto_get_renewed_access_token()
    {
        $aX = get_site_option("\x6d\157\x5f\160\162\157\x63\x74\157\137\162\x65\146\162\x65\163\150\137\164\157\153\145\x6e");
        if (empty($aX)) {
            goto j2;
        }
        $ii = get_site_option("\155\x6f\x5f\x70\x72\x6f\143\x74\x6f\137\143\x6c\x69\x65\156\164\137\x69\144");
        $L1 = get_site_option("\x6d\x6f\137\160\162\x6f\x63\x74\x6f\137\143\x6c\x69\x65\156\164\137\x73\x65\x63\162\145\164");
        if (!(!empty($ii) && !empty($L1))) {
            goto BK;
        }
        $LT = $ii . "\x3a" . $L1;
        $s4 = base64_encode($LT);
        $c8 = "\102\141\163\151\x63\x20" . $s4;
        $L_ = "\150\x74\164\x70\x73\72\x2f\x2f\x61\160\x69\x2e\144\x72\x6f\160\142\157\x78\x2e\143\x6f\x6d\57\157\x61\165\x74\x68\62\57\164\157\x6b\x65\x6e";
        $FA = array("\147\162\x61\x6e\x74\x5f\164\x79\x70\x65" => "\x72\x65\x66\x72\145\x73\x68\x5f\164\x6f\x6b\x65\x6e", "\162\145\146\162\145\163\x68\137\164\157\153\145\156" => $aX);
        $Su = http_build_query($FA);
        $JG = array("\150\x65\141\x64\145\162\x73" => array("\x41\x75\164\150\157\x72\151\x7a\141\x74\x69\x6f\x6e" => $c8, "\x43\x6f\x6e\164\145\x6e\x74\x2d\x54\x79\x70\x65" => "\141\160\x70\x6c\x69\143\141\x74\x69\x6f\x6e\57\x78\55\x77\x77\x77\x2d\146\x6f\162\155\x2d\165\162\x6c\x65\156\x63\157\x64\145\x64"), "\x62\157\144\171" => $Su);
        $QY = wp_remote_post($L_, $JG);
        return $QY;
        BK:
        j2:
        return null;
    }
}
rD:
