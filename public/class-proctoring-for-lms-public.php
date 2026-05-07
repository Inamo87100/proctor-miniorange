<?php


if (defined("\101\x42\x53\120\101\x54\x48")) {
    goto ky;
}
exit;
ky:
if (class_exists("\x50\162\157\143\164\x6f\x72\x69\156\147\x5f\x46\x6f\162\x5f\x4c\x6d\163\x5f\120\165\x62\154\x69\143")) {
    goto Mm;
}
class Proctoring_For_Lms_Public
{
    private $plugin_name;
    private $version;
    public function __construct($mM, $aS)
    {
        $this->plugin_name = $mM;
        $this->version = $aS;
    }
    public function mo_procto_action()
    {
        if (!(!isset($_POST["\x6e\x6f\x6e\143\145"]) || !wp_verify_nonce(sanitize_key($_POST["\x6e\157\x6e\143\x65"]), "\155\x6f\x2d\x70\x72\x6f\x63\x74\157\55\x61\143\164\151\157\156\x2d\x6e\x6f\x6e\x63\x65"))) {
            goto dU;
        }
        wp_send_json("\x69\x6e\x76\141\154\x69\x64\x20\156\x6f\156\143\x65");
        dU:
        if (!isset($_POST["\x70\162\x6f\x63\x74\157\x72\151\156\x67\x5f\144\145\x74\145\x63\164\151\157\x6e"])) {
            goto CA;
        }
        $kv = isset($_POST["\161\x75\151\x7a\x5f\151\144"]) ? sanitize_text_field(wp_unslash($_POST["\161\165\151\172\x5f\151\x64"])) : '';
        $Xb = isset($_POST["\x6f\x70\x74\x69\157\156\137\151\x64\x65\156\x74\151\x66\x69\145\162"]) ? sanitize_text_field(wp_unslash($_POST["\x6f\160\164\151\157\x6e\137\151\x64\145\156\x74\x69\x66\x69\x65\x72"])) : '';
        $mG = new Proctoring_For_Lms_Account();
        if (!$mG->mo_procto_validate_user_plan()) {
            goto jm;
        }
        if (!(in_array($kv, get_site_option("\x6d\x6f\x5f\x6f\x62\x6a\145\143\164\137\144\145\164\x65\x63\164\151\x6f\x6e")) && "\155\165\x74\x69\160\154\x65\x5f\x66\x61\x63\145\x5f\x64\x65\x74\145\x63\x74\145\x64" === $Xb)) {
            goto Ls;
        }
        return;
        Ls:
        if (!("\x6d\165\164\x69\x70\154\145\x5f\x66\x61\143\x65\137\144\x65\x74\145\x63\x74\x65\x64" === $Xb)) {
            goto qP;
        }
        $Xb = "\155\165\x6c\x74\x69\x70\x6c\145\137\x70\x65\x72\163\157\156\x73\137\144\x65\164\x65\143\164\x65\144";
        qP:
        jm:
        $el = $Xb . "\x5f" . $kv;
        $go = wp_get_current_user()->ID;
        $q1 = get_user_meta($go, $el, $KD = true);
        $q1 = empty($q1) ? 1 : $q1 + 1;
        update_user_meta($go, $el, $q1);
        if (!("\x74\141\x62\137\163\167\151\x74\x63\x68" === $Xb)) {
            goto QD;
        }
        $Vy = "\143\x75\162\x72\x65\156\x74\137\x6c\x6f\147\x69\156\137\x74\x61\142\137\163\x77\151\164\143\150\137\143\157\x75\x6e\x74\137" . $kv;
        $eX = get_user_meta($go, $Vy, $KD = true);
        $eX = empty($eX) ? 1 : $eX + 1;
        $ur = get_site_option("\x6d\157\137\x74\141\x62\x5f\155\x61\x78\137\167\141\x72\x6e\151\x6e\x67");
        if (empty($ur)) {
            goto cE;
        }
        $wj = json_decode($ur, true);
        $T7 = 0;
        foreach ($wj as $el => $Zd) {
            if (!(intval($kv) === $el)) {
                goto oq;
            }
            $T7 = $Zd;
            oq:
            x5:
        }
        zI:
        if (0 < $T7 && $eX >= $T7) {
            goto Nx;
        }
        update_user_meta($go, $Vy, $eX);
        goto wT;
        Nx:
        update_user_meta($go, $Vy, 0);
        $QY = array("\141\143\x74\x69\157\x6e" => "\x6c\x6f\x67\x6f\x75\x74", "\162\x65\x64\151\162\145\143\x74\x5f\165\x72\x6c" => wp_login_url());
        wp_send_json($QY);
        wp_redirect(wp_login_url());
        return;
        wT:
        cE:
        QD:
        CA:
        if (!isset($_POST["\x6c\151\166\145\137\163\164\x72\x65\141\155"])) {
            goto y5;
        }
        $kv = isset($_POST["\161\x75\151\x7a\x5f\x69\x64"]) ? sanitize_text_field(wp_unslash($_POST["\x71\x75\151\x7a\x5f\151\x64"])) : '';
        $el = "\154\151\x76\145\x5f\x73\x74\162\x65\141\155\x5f\151\x64\137" . $kv;
        $go = wp_get_current_user()->ID;
        $CD = isset($_POST["\x73\164\162\145\x61\x6d\x5f\151\x64"]) ? sanitize_text_field(wp_unslash($_POST["\163\x74\162\x65\141\x6d\137\x69\144"])) : '';
        update_user_meta($go, $el, $CD);
        y5:
        if (!isset($_POST["\x73\164\x61\x72\164\137\161\x75\151\172"])) {
            goto Qe;
        }
        $kv = isset($_POST["\161\165\151\x7a\137\151\x64"]) ? sanitize_text_field(wp_unslash($_POST["\x71\x75\151\172\137\x69\x64"])) : '';
        $go = wp_get_current_user()->ID;
        $el = "\x69\163\x5f\161\x75\x69\x7a\x5f\163\164\141\162\164\x65\x64\x5f" . $kv;
        $q1 = get_user_meta($go, $el, $KD = true);
        if ('' === $q1) {
            goto qp;
        }
        update_user_meta($go, $el, $q1 + 1);
        goto tp;
        qp:
        add_user_meta($go, $el, 1);
        tp:
        Qe:
        if (!isset($_POST["\x73\x75\x62\155\151\164\137\161\165\x69\172"])) {
            goto lN;
        }
        $kv = isset($_POST["\x71\x75\151\172\x5f\x69\144"]) ? sanitize_text_field(wp_unslash($_POST["\161\x75\151\x7a\137\151\144"])) : '';
        $go = wp_get_current_user()->ID;
        $el = "\x69\163\x5f\x71\x75\151\x7a\137\163\165\142\155\151\164\x74\145\144\x5f" . $kv;
        $q1 = get_user_meta($go, $el, $KD = true);
        if ('' === $q1) {
            goto L3;
        }
        update_user_meta($go, $el, $q1 + 1);
        goto su;
        L3:
        add_user_meta($go, $el, 1);
        su:
        lN:
        if (!isset($_POST["\x67\x65\x74\137\151\x6d\x61\147\145\x5f\160\141\164\x68"])) {
            goto tx;
        }
        $kv = isset($_POST["\x71\165\x69\x7a\137\x69\144"]) ? sanitize_text_field(wp_unslash($_POST["\x71\165\151\172\x5f\x69\x64"])) : '';
        $w5 = wp_get_current_user()->user_email;
        $go = wp_get_current_user()->ID;
        $el = "\x69\163\x5f\151\x64\145\156\164\151\x66\151\145\x64\x5f\x66\x61\143\x65" . $kv;
        if (!('' === $kv)) {
            goto Rf;
        }
        wp_send_json_error("\x49\155\x61\147\145\40\x6e\157\164\x20\x66\x6f\165\x6e\x64");
        return;
        Rf:
        $Av = $this->mo_procto_check_face_image($kv);
        if ("\x4e\x6f\x74\x20\x46\157\x75\x6e\144" === $Av) {
            goto Z1;
        }
        $nJ = isset($_POST["\146\x61\143\145\137\x69\155\x67\x5f\x63\150\x65\143\x6b"]) ? filter_var(wp_unslash($_POST["\146\x61\x63\x65\x5f\151\x6d\x67\137\x63\150\x65\143\153"]), FILTER_VALIDATE_BOOLEAN) : false;
        if ($nJ) {
            goto al;
        }
        $mK = base64_encode(file_get_contents($Av));
        wp_send_json_success($mK);
        goto EA;
        al:
        wp_send_json_success("\x49\x6d\x61\x67\x65\40\106\x6f\165\156\x64");
        EA:
        goto LM;
        Z1:
        update_user_meta($go, $el, false);
        wp_send_json_error("\x49\x6d\x61\147\145\x20\156\x6f\x74\x20\146\x6f\x75\156\x64");
        LM:
        tx:
    }
    public function mo_procto_check_face_image(string $kv)
    {
        $w5 = wp_get_current_user()->user_email;
        $AO = wp_upload_dir();
        $d2 = $AO["\142\141\163\145\144\151\162"] . DIRECTORY_SEPARATOR . $kv . DIRECTORY_SEPARATOR . $w5 . DIRECTORY_SEPARATOR . basename("\x66\x61\143\145\x2d\x69\x6d\141\x67\x65\56\160\156\x67");
        if (file_exists($d2)) {
            goto fD;
        }
        return "\x4e\x6f\x74\x20\x46\157\x75\156\x64";
        goto Wi;
        fD:
        return $d2;
        Wi:
    }
    public function mo_procto_check_session_limit($user, $as, $WU)
    {
        if (!(get_site_option("\155\x6f\x5f\160\162\x6f\x63\164\x6f\137\162\x65\x73\164\x72\151\x63\x74\x5f\x73\145\163\163\151\x6f\156") && !is_wp_error($user) && !user_can($user, "\x6d\x61\156\141\x67\145\x5f\157\160\x74\x69\x6f\x6e\163"))) {
            goto sZ;
        }
        $Fp = get_site_option("\x6d\x6f\137\x70\x72\x6f\143\164\157\137\162\x65\x73\x74\x72\151\x63\x74\x5f\x73\x65\163\x73\151\x6f\156");
        $Hw = WP_Session_Tokens::get_instance($user->ID);
        $oW = count($Hw->get_all());
        if (!($oW >= (int) $Fp)) {
            goto Ma;
        }
        if (get_site_option("\155\157\137\x70\162\157\x63\164\157\x5f\155\141\x78\137\154\x69\155\151\x74\137\x61\x63\x74\151\157\x6e")) {
            goto ma;
        }
        return new WP_Error("\x61\x75\x74\x68\145\x6e\164\x69\143\141\164\x69\157\156\x5f\146\x61\x69\154\145\x64", __("\74\163\164\x72\x6f\x6e\x67\x3e\105\x52\122\117\x52\74\57\163\164\162\157\x6e\x67\x3e\x3a\x20\x59\157\165\x20\150\x61\x76\145\40\x72\145\x61\143\x68\x65\144\x20\x74\150\145\40\x6d\141\170\151\x6d\165\x6d\x20\x73\145\163\163\x69\x6f\156\40\x6c\151\155\151\164\x2e\x20\x50\x6c\145\141\x73\145\x20\x6c\157\x67\157\x75\164\40\146\x72\x6f\x6d\x20\157\x74\150\x65\162\40\x64\145\x76\151\x63\145\x73\x2e"));
        goto lX;
        ma:
        $Hw->destroy_all();
        lX:
        Ma:
        sZ:
        return $user;
    }
    public function mo_procto_handle_video()
    {
        if (!(!isset($_POST["\x6e\x6f\x6e\143\145"]) || !wp_verify_nonce(sanitize_key($_POST["\156\157\156\x63\145"]), "\x6d\x6f\55\x70\162\x6f\x63\164\x6f\55\x75\x70\154\157\141\144\x2d\144\x61\x74\x61"))) {
            goto yV;
        }
        wp_send_json("\151\156\166\x61\x6c\151\x64\40\x6e\x6f\156\x63\145");
        return;
        yV:
        $oO = wp_get_current_user()->user_email;
        $go = wp_get_current_user()->ID;
        $AO = wp_upload_dir();
        $kv = isset($_POST["\161\165\x69\x7a\x5f\x69\144"]) ? sanitize_text_field(wp_unslash($_POST["\x71\x75\151\x7a\137\151\x64"])) : '';
        $t7 = $AO["\142\141\163\x65\x64\x69\162"] . DIRECTORY_SEPARATOR . $kv . DIRECTORY_SEPARATOR . $oO;
        if (file_exists($t7)) {
            goto ux;
        }
        wp_mkdir_p($t7);
        ux:
        $cA = isset($_POST["\146\x6e\141\155\145"]) ? sanitize_text_field(wp_unslash($_POST["\146\x6e\x61\x6d\145"])) : '';
        $hF = isset($_POST["\x65\x78\164\145\x6e\163\151\x6f\x6e"]) ? sanitize_text_field(wp_unslash($_POST["\145\x78\164\145\156\163\x69\x6f\156"])) : "\x2e\x6d\160\64";
        if (isset($_FILES[$cA]["\164\155\160\x5f\156\141\155\145"])) {
            goto X2;
        }
        wp_send_json("\x65\x72\x72\x6f\162");
        goto wq;
        X2:
        $Hy = sanitize_text_field($_FILES[$cA]["\x74\155\x70\x5f\x6e\x61\x6d\x65"]);
        $Om = $t7 . DIRECTORY_SEPARATOR . "\x70\x72\x6f\x63\164\x6f\162\151\x6e\147" . $hF;
        $Cv = file_get_contents($Hy);
        file_put_contents($Om, $Cv, FILE_APPEND);
        wq:
    }
    public function mo_procto_handle_images()
    {
        if (!(!isset($_POST["\156\x6f\x6e\143\x65"]) || !wp_verify_nonce(sanitize_key($_POST["\x6e\157\x6e\143\145"]), "\x6d\x6f\x2d\160\162\x6f\143\164\x6f\x2d\x61\x63\x74\151\157\x6e\55\x6e\157\156\x63\145"))) {
            goto ET;
        }
        wp_send_json("\x69\x6e\x76\141\154\151\144\x20\156\x6f\x6e\x63\145");
        return;
        ET:
        $oO = wp_get_current_user()->user_email;
        $go = wp_get_current_user()->ID;
        $AO = wp_upload_dir();
        $kv = isset($_POST["\161\x75\151\172\137\151\x64"]) ? sanitize_text_field(wp_unslash($_POST["\161\165\151\172\x5f\151\144"])) : '';
        $bW = isset($_POST["\157\x66\146\x6c\151\x6e\145\x5f\x75\x70\157\141\x64"]) ? sanitize_text_field(wp_unslash($_POST["\157\x66\146\154\x69\156\145\137\x75\x70\157\141\144"])) : '';
        $t7 = $AO["\142\141\x73\145\144\x69\162"] . DIRECTORY_SEPARATOR . $kv . DIRECTORY_SEPARATOR . $oO;
        $uf = $AO["\142\x61\163\x65\144\151\x72"] . DIRECTORY_SEPARATOR . $kv . DIRECTORY_SEPARATOR . $oO . DIRECTORY_SEPARATOR . "\117\x66\x66\154\151\156\x65\40\125\160\154\157\141\144";
        if (!("\x73\164\x61\162\x74" === $bW)) {
            goto c1;
        }
        if (file_exists($uf)) {
            goto ua;
        }
        wp_mkdir_p($uf);
        ua:
        if (!(isset($_FILES["\x66\151\x6c\145"]) && $_FILES["\146\151\x6c\145"]["\145\x72\162\157\162"] == UPLOAD_ERR_OK)) {
            goto EK;
        }
        $SZ = $_FILES["\146\151\154\x65"]["\x74\155\x70\x5f\156\141\155\145"];
        $G8 = isset($_POST["\157\x66\146\154\x69\x6e\145\x49\155\141\x67\145\103\157\165\156\x74"]) ? sanitize_text_field(wp_unslash($_POST["\x6f\x66\146\154\x69\156\x65\111\155\x61\147\145\x43\x6f\165\x6e\164"])) : '';
        $r0 = $uf . DIRECTORY_SEPARATOR . basename("\x66\x61\143\x65\x5f" . $G8 . "\56\x70\x6e\147");
        if (!file_exists($r0)) {
            goto WC;
        }
        unlink($r0);
        WC:
        if (move_uploaded_file($SZ, $r0)) {
            goto d2;
        }
        echo "\105\x72\x72\157\x72\40\155\157\166\151\156\147\x20\164\150\x65\x20\146\x69\x6c\145\x2e";
        goto Nb;
        d2:
        echo "\106\151\x6c\145\x20\x75\160\154\x6f\141\x64\145\144\40\x73\x75\x63\143\x65\163\163\146\x75\x6c\x6c\x79\x2e";
        Nb:
        EK:
        return;
        c1:
        if (file_exists($t7)) {
            goto XR;
        }
        wp_mkdir_p($t7);
        XR:
        if (isset($_FILES["\x66\141\143\x65\x2d\151\155\x61\x67\x65"]["\164\155\160\137\156\x61\x6d\145"]) && is_uploaded_file(sanitize_text_field($_FILES["\146\x61\x63\145\x2d\x69\x6d\x61\147\x65"]["\x74\x6d\160\x5f\x6e\141\x6d\x65"])) && isset($_FILES["\x69\x64\55\151\155\141\147\145"]["\164\155\x70\137\x6e\x61\x6d\x65"]) && is_uploaded_file(sanitize_text_field($_FILES["\x69\144\55\151\155\x61\x67\x65"]["\x74\x6d\160\137\x6e\x61\x6d\x65"]))) {
            goto Ok;
        }
        if (isset($_FILES["\146\141\x63\x65\55\151\x6d\x61\x67\x65"]["\x74\155\160\137\x6e\141\155\145"]) && is_uploaded_file(sanitize_text_field($_FILES["\146\x61\x63\x65\x2d\151\155\x61\x67\145"]["\x74\155\160\137\x6e\x61\155\145"]))) {
            goto Qc;
        }
        if (isset($_FILES["\151\x64\x2d\x69\x6d\141\147\x65"]["\164\155\x70\x5f\156\141\x6d\145"]) && is_uploaded_file(sanitize_text_field($_FILES["\151\144\55\151\x6d\141\x67\x65"]["\x74\155\160\x5f\156\x61\155\145"]))) {
            goto VA;
        }
        wp_send_json("\x65\162\162\x6f\162");
        goto bd;
        Ok:
        $KV = sanitize_text_field($_FILES["\x66\x61\x63\145\55\x69\x6d\141\147\x65"]["\164\x6d\x70\x5f\156\x61\x6d\x65"]);
        $NB = sanitize_text_field($_FILES["\151\x64\55\151\x6d\x61\147\x65"]["\x74\155\x70\x5f\156\141\x6d\145"]);
        $wz = $t7 . DIRECTORY_SEPARATOR . basename("\x66\141\143\x65\55\x69\155\x61\147\x65\56\160\156\147");
        $Se = $t7 . DIRECTORY_SEPARATOR . basename("\x69\144\x2d\151\155\x61\147\x65\56\160\x6e\x67");
        if (move_uploaded_file($KV, $wz) && move_uploaded_file($NB, $Se)) {
            goto s0;
        }
        wp_send_json("\145\162\x72\x6f\x72");
        goto aN;
        s0:
        $uB = "\x69\163\137\x69\x64\145\156\164\151\146\151\145\x64\137\146\141\143\145" . $kv;
        $R2 = "\151\x73\x5f\x69\144\145\156\164\151\x66\151\145\144\x5f\151\144" . $kv;
        update_user_meta($go, $uB, true, false);
        update_user_meta($go, $R2, true, false);
        wp_send_json("\163\165\x63\143\x65\163\163");
        aN:
        goto bd;
        Qc:
        $KV = sanitize_text_field($_FILES["\146\x61\x63\x65\55\151\x6d\x61\x67\145"]["\164\155\x70\137\x6e\141\155\145"]);
        $wz = $t7 . DIRECTORY_SEPARATOR . basename("\146\141\x63\145\x2d\x69\x6d\141\147\145\56\x70\x6e\147");
        if (move_uploaded_file($KV, $wz)) {
            goto DR;
        }
        wp_send_json("\145\162\x72\157\x72");
        goto qQ;
        DR:
        $uB = "\151\163\x5f\151\x64\145\x6e\164\x69\x66\151\145\144\x5f\146\141\x63\x65" . $kv;
        update_user_meta($go, $uB, true, false);
        wp_send_json("\163\x75\143\x63\x65\163\x73");
        qQ:
        goto bd;
        VA:
        $NB = sanitize_text_field($_FILES["\x69\144\x2d\151\155\x61\x67\x65"]["\x74\155\x70\x5f\x6e\141\155\145"]);
        $Se = $t7 . DIRECTORY_SEPARATOR . basename("\151\x64\x2d\151\155\x61\x67\x65\x2e\x70\x6e\147");
        if (move_uploaded_file($NB, $Se)) {
            goto YK;
        }
        wp_send_json("\145\162\162\157\162");
        goto nT;
        YK:
        $R2 = "\x69\x73\x5f\151\x64\x65\x6e\x74\x69\146\151\145\x64\x5f\x69\x64" . $kv;
        update_user_meta($go, $R2, true, false);
        wp_send_json("\x73\x75\143\143\x65\163\x73");
        nT:
        bd:
    }
    public function mo_procto_image_upload()
    {
        if (!(!isset($_POST["\156\x6f\156\143\x65"]) || !wp_verify_nonce(sanitize_key($_POST["\156\x6f\156\x63\145"]), "\155\x6f\55\x70\x72\157\143\x74\157\55\x75\160\x6c\157\141\x64\x2d\x64\x61\x74\141"))) {
            goto S7;
        }
        wp_send_json("\151\156\x76\141\x6c\x69\144\x20\156\x6f\156\x63\145");
        return;
        S7:
        $oO = wp_get_current_user()->user_email;
        $go = wp_get_current_user()->ID;
        $AO = wp_upload_dir();
        $kv = isset($_POST["\161\x75\x69\x7a\x5f\x69\x64"]) ? sanitize_text_field(wp_unslash($_POST["\161\x75\x69\x7a\x5f\x69\144"])) : '';
        $KX = isset($_POST["\x75\x70\x6c\157\141\x64"]) ? sanitize_text_field(wp_unslash($_POST["\165\160\154\x6f\x61\144"])) : '';
        $aD = isset($_POST["\151\155\x61\x67\x65\103\157\x75\x6e\164"]) ? sanitize_text_field(wp_unslash($_POST["\151\x6d\x61\x67\x65\103\157\x75\x6e\164"])) : '';
        $t7 = $AO["\x62\x61\163\x65\144\151\x72"] . DIRECTORY_SEPARATOR . $kv . DIRECTORY_SEPARATOR . $oO;
        $uZ = $AO["\x62\x61\163\x65\144\x69\x72"] . DIRECTORY_SEPARATOR . $kv . DIRECTORY_SEPARATOR . $oO . DIRECTORY_SEPARATOR . "\x49\155\x61\147\145\40\115\157\x6e\151\164\157\162\x69\156\x67";
        $pK = date("\131\x2d\x6d\x2d\x64\40\x48\56\x69\56\163");
        if (!("\163\x74\x61\x72\x74" === $KX)) {
            goto Na;
        }
        if (file_exists($uZ)) {
            goto Ci;
        }
        wp_mkdir_p($uZ);
        Ci:
        if (!(isset($_FILES["\x66\x69\x6c\x65"]) && $_FILES["\x66\x69\154\x65"]["\x65\x72\162\x6f\162"] == UPLOAD_ERR_OK)) {
            goto x3;
        }
        $SZ = sanitize_text_field($_FILES["\146\151\x6c\145"]["\x74\155\160\137\156\141\155\x65"]);
        $T0 = $pK . "\56\160\156\147";
        $r0 = $uZ . DIRECTORY_SEPARATOR . basename($T0);
        if (!file_exists($r0)) {
            goto YI;
        }
        unlink($r0);
        YI:
        if (move_uploaded_file($SZ, $r0)) {
            goto ku;
        }
        echo "\105\x72\x72\157\162\40\x6d\x6f\166\151\156\x67\x20\x74\x68\145\x20\146\x69\x6c\x65\x2e";
        goto fX;
        ku:
        echo "\x46\151\x6c\145\x20\x75\x70\x6c\x6f\141\144\x65\x64\x20\x73\165\x63\x63\145\x73\163\146\165\154\x6c\x79\56";
        fX:
        x3:
        return;
        Na:
    }
    public function mo_check_session_status()
    {
        $go = get_current_user_id();
        if ($go) {
            goto Hc;
        }
        $z2 = false;
        goto pJ;
        Hc:
        $Hw = WP_Session_Tokens::get_instance($go);
        $oW = count($Hw->get_all());
        $Fp = get_site_option("\155\157\137\x70\x72\x6f\143\x74\x6f\137\x72\145\x73\x74\162\x69\143\164\x5f\163\145\x73\163\x69\x6f\x6e");
        $z2 = $oW <= (int) $Fp;
        if (!($Fp === false || $Fp === '' || $Fp === "\60")) {
            goto Dh;
        }
        $z2 = true;
        Dh:
        pJ:
        $jb = wp_login_url();
        echo json_encode(array("\166\x61\x6c\151\144\x5f\163\x65\163\x73\x69\x6f\156" => $z2, "\x6c\157\147\151\x6e\x5f\165\162\x6c" => $jb));
        wp_die();
    }
    public function mo_procto_exam_started($kv, $go, $Mj)
    {
        update_user_meta($go, "\x6d\x6f\137\160\162\x6f\143\x74\157\137\x74\x75\164\157\162\x5f\x61\164\164\x65\x6d\160\x74\x5f\x69\144", $Mj);
    }
    public function mo_procto_learndash_quiz_submit()
    {
        setcookie("\x6d\157\137\160\x72\x6f\143\x74\x6f\x5f\x6c\145\141\162\156\x64\141\x73\150\137\161\x75\x69\x7a\x5f\143\x6f\155\x70\154\x65\x74\x65\144", "\61", 0, "\57");
    }
    public function mo_procto_intercept_ajax()
    {
        if (!($_SERVER["\x52\105\x51\125\105\123\124\137\x4d\105\124\x48\117\x44"] === "\120\117\123\124" && isset($_POST["\141\143\164\151\157\x6e"]) && $_POST["\x61\143\164\x69\x6f\x6e"] === "\x73\164\x6d\x5f\154\x6d\163\x5f\x75\163\145\x72\x5f\x61\156\x73\167\x65\162\x73")) {
            goto xs;
        }
        setcookie("\155\x6f\x5f\x70\x72\157\143\x74\x6f\x5f\155\x61\x73\x74\145\162\x73\x74\x75\144\171\137\161\165\151\x7a\137\x63\157\155\x70\154\x65\164\x65\144", "\61", 0, "\57");
        xs:
    }
    public function is_tutor_exam_started($kv, $go)
    {
        global $wpdb;
        $Mj = get_user_meta($go, "\155\x6f\137\x70\x72\157\x63\x74\x6f\x5f\x74\x75\x74\x6f\x72\x5f\141\x74\164\x65\x6d\160\x74\x5f\x69\x64", true);
        $SF = $wpdb->get_row($wpdb->prepare("\x53\105\x4c\x45\x43\x54\x20\52\x20\x66\162\x6f\x6d\40{$wpdb->prefix}\164\165\x74\x6f\x72\x5f\x71\x75\151\x7a\x5f\x61\x74\x74\x65\155\x70\164\x73\x20\x57\x48\x45\122\x45\40\161\165\151\x7a\x5f\151\144\x20\75\40\45\144\x20\x41\116\104\x20\x75\163\x65\x72\137\151\144\40\x3d\40\45\x64\x20\101\116\x44\40\141\x74\164\x65\x6d\160\x74\x5f\151\x64\x20\75\x20\45\144\x3b\40", array($kv, $go, $Mj)));
        return isset($SF->attempt_status) && $SF->attempt_status === "\x61\x74\x74\x65\x6d\x70\164\x5f\163\x74\x61\x72\164\x65\x64";
    }
    public function is_master_study_quiz_completed($kv, $go)
    {
        global $wpdb;
        $SF = $wpdb->get_row($wpdb->prepare("\x53\105\x4c\x45\x43\x54\40\52\x20\x66\162\x6f\x6d\x20{$wpdb->prefix}\x73\x74\x6d\x5f\154\155\163\x5f\165\163\145\162\137\161\x75\x69\172\x7a\x65\x73\x20\x57\110\105\122\105\x20\161\165\151\x7a\137\151\x64\x20\x3d\40\x25\144\40\101\116\x44\40\165\163\145\162\x5f\151\x64\40\x3d\40\45\x64\x20", array($kv, $go)));
        return null !== $SF;
    }
    public function mo_procto_custom_action_hook()
    {
        if (!(!isset($_POST["\x6e\x6f\156\x63\145"]) || !wp_verify_nonce(sanitize_key($_POST["\156\157\156\143\x65"]), "\155\x6f\x2d\x70\162\157\143\x74\x6f\55\141\143\164\151\x6f\156\55\156\157\x6e\x63\145"))) {
            goto l4;
        }
        wp_send_json("\x69\156\x76\x61\x6c\151\x64\x20\x6e\157\x6e\143\145");
        return;
        l4:
        $go = get_current_user_id();
        $kv = isset($_POST["\x71\x75\x69\x7a\x5f\151\x64"]) ? sanitize_text_field(wp_unslash($_POST["\161\x75\151\x7a\x5f\151\x64"])) : '';
        $yq = isset($_POST["\157\x70\x74\151\x6f\156"]) ? sanitize_text_field(wp_unslash($_POST["\x6f\x70\x74\x69\157\x6e"])) : '';
        switch ($yq) {
            case "\145\x6e\144\x5f\164\145\163\164":
                $el = "\x61\x64\155\151\156\137\x65\156\144\x65\x64\x5f\x74\x65\163\x74\137" . $kv;
                $fZ = get_user_meta($go, $el, true);
                $QY = "\x31" === $fZ ? "\x31" : "\60";
                goto rv;
        }
        D6:
        rv:
        wp_send_json($QY);
    }
    public function enqueue_styles()
    {
        $bl = new LMSFactory(get_site_option("\x6d\x6f\137\160\x72\x6f\x63\x74\157\x5f\x73\145\154\145\143\164\137\154\155\x73"));
        $kv = $bl->fetch_quiz_id();
        $go = wp_get_current_user()->ID;
        $WB = get_site_option("\155\x6f\x5f\x70\x72\x6f\x63\164\157\137\163\145\x6c\145\143\164\137\x6c\x6d\163");
        switch ($WB) {
            case "\x74\165\164\157\162":
                if ($this->is_tutor_exam_started($kv, $go)) {
                    goto Hf;
                }
                return;
                Hf:
                goto Eo;
            case "\x6d\x61\163\164\145\x72\x5f\x73\x74\165\144\x79":
                if (!$this->is_master_study_quiz_completed($kv, $go)) {
                    goto FP;
                }
                return;
                FP:
                goto Eo;
        }
        kJ:
        Eo:
        $Qz = apply_filters("\x6d\x6f\x5f\x70\162\x6f\x63\x74\x6f\137\154\151\143\x65\156\x73\x65\137\143\x68\x65\143\153", '');
        if (!($kv && MO_PROCTO_CUST_REG && $Qz && get_site_option("\x6d\157\137\x65\x6e\x61\142\154\x65\x5f\x70\162\157\143\x74\157\x72\x69\156\x67") && in_array($kv, get_site_option("\155\x6f\137\145\156\x61\142\x6c\145\137\160\x72\x6f\x63\164\x6f\x72\x69\x6e\x67")) && !wp_style_is("\x6d\157\137\160\162\157\x63\164\157\137\160\165\x62\154\x69\143\x5f\163\x69\144\145\x5f\x63\163\x73", "\145\x6e\161\165\x65\165\145\x64"))) {
            goto zf;
        }
        if (is_user_logged_in()) {
            goto gM;
        }
        wp_safe_redirect(wp_login_url());
        gM:
        wp_enqueue_style("\x6d\157\x5f\160\x72\157\143\x74\x6f\137\160\x75\142\x6c\x69\x63\x5f\163\x69\144\145\137\x63\163\163", plugin_dir_url(__FILE__) . "\143\163\163\57\155\x6f\x2d\160\162\157\x63\164\157\x2d\154\x6d\x73\55\x70\165\x62\x6c\151\143\x2e\155\151\x6e\x2e\x63\163\x73", array(), $this->version, "\141\x6c\x6c");
        wp_enqueue_style("\x6d\x6f\137\x70\162\157\x63\164\157\137\x73\x74\141\x72\164\x65\162\137\x63\x73\x73", plugin_dir_url(__FILE__) . "\x63\x73\163\57\x6d\x6f\55\160\162\157\143\x74\x6f\x2d\x73\164\x61\x72\164\x65\162\x2e\x6d\x69\156\56\143\x73\x73", array(), $this->version, "\x61\154\x6c");
        include plugin_dir_path(__FILE__) . "\x70\x61\162\x74\151\141\x6c\163" . DIRECTORY_SEPARATOR . "\155\x6f\x2d\160\x72\157\143\164\157\55\163\x74\x61\162\164\55\x65\x78\141\155\x2e\160\x68\x70";
        $MV = "\151\163\137\151\x64\145\156\x74\x69\146\151\145\x64\137\x66\141\x63\x65" . $kv;
        $Zc = "\x69\x73\x5f\x69\x64\145\156\x74\151\x66\151\145\x64\x5f\151\144" . $kv;
        $n4 = get_site_option("\155\x6f\x5f\x63\x61\160\164\x75\162\145\x5f\163\164\165\x64\x65\156\164\x5f\x66\141\x63\x65");
        $ih = get_site_option("\155\157\137\x63\x61\160\164\165\x72\x65\137\163\x74\165\x64\145\156\164\x5f\111\x44");
        if (!(get_site_option("\x6d\x6f\x5f\x63\x61\160\164\x75\162\x65\x5f\x73\164\x75\144\145\x6e\164\137\146\x61\x63\x65") && in_array($kv, get_site_option("\155\x6f\137\143\141\x70\164\165\162\145\x5f\x73\x74\x75\144\145\x6e\164\137\146\x61\143\x65")) && !get_user_meta($go, $MV, $KD = true) || get_site_option("\x6d\157\x5f\x63\x61\x70\x74\x75\x72\x65\137\163\164\x75\x64\x65\x6e\164\137\x49\104") && in_array($kv, get_site_option("\155\157\x5f\x63\141\x70\x74\x75\162\145\x5f\163\x74\x75\144\145\156\x74\x5f\111\x44")) && !get_user_meta($go, $Zc, $KD = true))) {
            goto ER;
        }
        wp_enqueue_style("\x6d\157\x5f\x70\x72\157\x63\164\157\137\x63\x61\x70\x74\x75\162\145\137\151\x6d\141\x67\x65\137\143\163\x73", plugin_dir_url(__FILE__) . "\x63\x73\163\x2f\x6d\157\55\160\x72\x6f\143\164\x6f\55\143\141\x70\x74\165\162\145\x2d\151\x6d\x61\147\x65\56\x6d\151\x6e\x2e\x63\163\x73", array(), $this->version, "\x61\154\154");
        include plugin_dir_path(__FILE__) . "\x70\141\x72\164\x69\141\154\x73" . DIRECTORY_SEPARATOR . "\x6d\x6f\55\x70\x72\157\x63\164\x6f\x2d\143\141\x70\164\x75\x72\x65\x2d\151\x6d\x61\147\x65\x2e\160\x68\160";
        ER:
        zf:
    }
    public function enqueue_scripts()
    {
        $bl = new LMSFactory(get_site_option("\x6d\x6f\137\160\x72\x6f\x63\x74\157\137\x73\145\154\145\143\164\x5f\154\x6d\x73"));
        $kv = $bl->fetch_quiz_id();
        $go = wp_get_current_user()->ID;
        $WB = get_site_option("\155\157\x5f\160\162\157\x63\x74\x6f\x5f\x73\145\x6c\145\x63\164\137\x6c\x6d\163");
        switch ($WB) {
            case "\164\x75\x74\157\162":
                if ($this->is_tutor_exam_started($kv, $go)) {
                    goto PD;
                }
                return;
                PD:
                goto I3;
            case "\155\x61\x73\164\145\162\137\x73\x74\165\x64\171":
                if (!$this->is_master_study_quiz_completed($kv, $go)) {
                    goto vO;
                }
                return;
                vO:
                goto I3;
        }
        Yd:
        I3:
        $Qz = apply_filters("\155\157\137\x70\162\157\x63\x74\x6f\137\x6c\151\143\145\156\163\x65\x5f\143\x68\145\143\153", '');
        if (!($kv && MO_PROCTO_CUST_REG && $Qz && get_site_option("\x6d\x6f\137\145\x6e\141\142\154\x65\x5f\x70\162\x6f\x63\164\157\162\x69\156\x67") && in_array($kv, get_site_option("\155\x6f\x5f\145\156\141\x62\x6c\x65\x5f\x70\x72\x6f\x63\x74\x6f\162\x69\x6e\x67")))) {
            goto iI;
        }
        $WO = new Proctoring_For_Lms_Account();
        if (is_user_logged_in()) {
            goto x4;
        }
        wp_safe_redirect(wp_login_url());
        x4:
        wp_enqueue_script("\155\157\x5f\160\162\x6f\x63\164\x6f\x5f\151\156\x74\145\147\x72\141\164\151\x6f\x6e\137\150\141\x6e\x64\x6c\145\x72", plugin_dir_url(__FILE__) . "\x6a\x73\57\165\164\151\x6c\163\x2f\155\x6f\137\x70\162\157\143\164\157\x5f\154\x6d\163\137\151\156\164\x65\x67\162\141\164\151\157\x6e\x2e\155\x69\156\56\x6a\163", array("\152\161\x75\x65\162\171"), $this->version, false);
        wp_localize_script("\155\157\x5f\160\162\x6f\143\164\157\x5f\151\x6e\164\145\x67\162\x61\x74\151\x6f\156\x5f\150\x61\156\x64\154\x65\x72", "\x6d\157\x5f\x70\x72\x6f\x63\164\x6f\x5f\151\156\x74\x65\x67\x72\x61\164\x69\157\156\x5f\157\142\152\145\143\164", array("\145\170\x61\x6d\137\x73\x75\142\x6d\x69\x74\x5f\163\164\141\164\x75\163" => "\156\157\164\x5f\163\165\142\155\x69\x74\x74\145\144"));
        wp_enqueue_script("\155\x6f\137\x70\x72\x6f\143\x74\x6f\x5f\163\x74\x61\162\164\137\x65\170\x61\x6d\137\163\x63\162\x69\160\164", plugin_dir_url(__FILE__) . "\152\163\57\155\x6f\55\x70\x72\x6f\x63\164\x6f\55\163\x74\x61\x72\x74\55\145\170\141\x6d\x2e\x6d\151\x6e\x2e\152\163", array("\152\x71\x75\x65\x72\171"), $this->version, false);
        wp_enqueue_script("\x6d\x6f\x5f\160\162\157\x63\164\157\137\151\x6d\141\147\145\x5f\143\141\x70\x74\x75\162\x65\137\x73\143\162\151\x70\x74", plugin_dir_url(__FILE__) . "\x6a\x73\57\151\x6d\x61\x67\x65\143\141\160\x74\x75\x72\x65\x2e\x6d\151\156\56\x6a\x73", array("\152\161\165\145\x72\x79"), $this->version, false);
        $yj = get_site_option("\x6d\157\137\166\x65\x72\151\x66\x79\x5f\x73\x74\165\x64\x65\x6e\164\x5f\146\x61\x63\x65") && in_array($kv, get_site_option("\x6d\157\137\166\145\x72\151\x66\x79\x5f\x73\x74\165\x64\145\x6e\164\x5f\x66\141\x63\x65")) ? true : false;
        wp_localize_script("\155\x6f\137\160\162\157\x63\x74\x6f\137\x73\164\141\x72\x74\137\145\170\141\155\137\x73\x63\x72\x69\x70\164", "\155\x6f\137\160\162\x6f\143\x74\x6f\137\163\x74\x61\x72\164\137\157\142\152\145\143\x74", array("\155\157\x5f\160\162\157\x63\x74\157\137\x73\164\x61\162\164\137\x75\x72\x6c" => admin_url("\x61\144\x6d\x69\x6e\x2d\x61\x6a\141\x78\56\160\x68\x70"), "\x6e\x6f\156\x63\x65" => wp_create_nonce("\x6d\x6f\55\x70\162\x6f\x63\164\157\x2d\141\143\x74\x69\x6f\x6e\x2d\156\x6f\x6e\x63\x65"), "\160\154\165\x67\x69\x6e\x50\141\x74\150" => plugin_dir_url(__FILE__), "\x6c\155\x73" => get_site_option("\155\x6f\137\x70\x72\x6f\143\164\157\x5f\163\145\154\x65\143\164\137\154\155\163"), "\x71\165\x69\x7a\x5f\x69\x64" => $kv, "\155\x6f\137\x70\162\x6f\x63\x74\157\x5f\155\x65\163\163\141\147\145\x5f\141\162\162\141\x79" => Proctoring_For_Lms_Constants::get_message_array(), "\x76\x65\162\x69\146\x79\137\146\141\x63\x65" => $yj, "\157\142\152\x65\143\164\x5f\x64\x65\164\145\143\x74\151\x6f\156" => get_site_option("\155\157\137\x6f\x62\x6a\145\x63\164\137\144\x65\x74\145\143\x74\151\157\156") && in_array($kv, get_site_option("\155\x6f\137\x6f\x62\x6a\x65\x63\x74\137\144\145\x74\145\x63\x74\151\157\x6e")) ? true : false, "\164\141\142\137\163\167\x69\x74\x63\150\x5f\x6d\145\x73\163\x61\x67\x65" => '' == get_site_option("\x6d\157\137\x70\x72\157\x63\164\x6f\x5f\x63\165\x73\164\157\155\137\x77\x61\x72\x6e\151\x6e\x67") ? "\x54\x61\x62\40\123\x77\151\x74\x63\x68\x20\x69\x73\40\122\x65\x73\164\162\x69\x63\x74\x65\x64\56" : get_site_option("\155\x6f\x5f\x70\x72\157\x63\x74\157\x5f\143\x75\163\164\x6f\x6d\x5f\167\141\x72\x6e\151\x6e\x67"), "\143\141\x6d\145\x72\141\137\x6f\x66\x66\137\155\145\163\163\x61\x67\145" => '' == get_site_option("\155\x6f\137\x70\162\157\143\x74\157\137\x63\165\163\164\x6f\155\137\x77\141\x72\156\x69\x6e\x67\x5f\146\x6f\162\137\x63\x61\155\145\162\141") ? "\x43\141\x6d\145\162\x61\40\x70\x65\162\x6d\151\163\163\151\x6f\156\163\40\156\157\164\40\x64\145\x74\145\x63\x74\145\x64\56" : get_site_option("\155\157\137\x70\162\157\x63\164\157\137\x63\x75\x73\164\x6f\x6d\137\167\x61\x72\156\151\156\x67\137\146\157\x72\137\x63\141\155\x65\162\x61")));
        wp_enqueue_script("\x6d\157\137\x70\162\x6f\143\164\x6f\x5f\163\160\151\x6e\x6e\x65\162\137\x73\x63\162\x69\160\164", plugin_dir_url(__FILE__) . "\x6a\x73\x2f\165\164\x69\154\163\57\x6d\157\x5f\160\x72\157\x63\x74\157\x5f\163\160\x69\x6e\x6e\x65\x72\x2e\155\151\x6e\56\152\x73", array("\152\161\x75\145\x72\171"), $this->version, false);
        wp_enqueue_script("\155\157\137\x70\162\x6f\x63\164\157\137\145\162\162\x6f\162\x5f\x6d\145\x73\x73\x61\x67\x65\x5f\163\x63\x72\x69\x70\x74", plugin_dir_url(__FILE__) . "\x6a\163\57\165\164\x69\x6c\x73\57\155\157\137\x70\x72\x6f\143\x74\x6f\x5f\x72\x6f\x74\141\164\x65\137\x65\162\x72\157\162\137\x6d\145\x73\x73\x61\147\145\x2e\155\151\x6e\x2e\152\x73", array("\x6a\x71\165\x65\162\171"), $this->version, false);
        $MV = "\151\x73\137\x69\144\145\156\x74\151\x66\x69\145\144\x5f\146\x61\x63\145" . $kv;
        $Zc = "\x69\x73\137\x69\144\145\156\164\x69\x66\151\145\144\x5f\151\x64" . $kv;
        if (!(get_site_option("\155\157\x5f\x63\x61\160\x74\165\x72\x65\137\163\164\x75\144\x65\156\164\x5f\146\141\x63\145") && in_array($kv, get_site_option("\155\157\137\143\x61\160\164\x75\162\145\137\x73\x74\x75\144\x65\x6e\164\x5f\x66\x61\x63\x65")) && !get_user_meta($go, $MV, $KD = true) || get_site_option("\x6d\157\x5f\143\141\x70\164\165\162\145\x5f\x73\x74\x75\144\x65\x6e\164\137\x49\104") && in_array($kv, get_site_option("\155\157\137\143\x61\x70\164\x75\x72\x65\137\x73\x74\x75\144\x65\x6e\x74\137\111\104")) && !get_user_meta($go, $Zc, $KD = true))) {
            goto S5;
        }
        if (!$WO->mo_procto_validate_user_plan()) {
            goto t_;
        }
        if (!(get_site_option("\155\x6f\x5f\x76\145\162\151\x66\x79\137\x73\x74\165\x64\145\x6e\164\x5f\x66\141\143\x65") && in_array($kv, get_site_option("\155\157\x5f\x76\x65\162\151\x66\x79\137\x73\x74\165\x64\145\x6e\x74\137\146\x61\x63\x65")))) {
            goto M1;
        }
        wp_enqueue_script("\155\157\x5f\160\x72\x6f\143\164\x6f\137\x66\x61\143\x65\x61\160\151\x6a\x73", plugin_dir_url(__FILE__) . "\x6a\x73\x2f\x66\141\x63\x65\141\x70\x69\x2e\x6d\x69\x6e\x2e\x6a\x73", array("\152\161\x75\145\162\171"), $this->version, false);
        wp_enqueue_script("\155\157\x5f\160\x72\157\143\x74\157\137\164\x61\163\x6b\x5f\x76\x69\163\x69\x6f\x6e\x5f\x73\143\x72\x69\x70\164", plugin_dir_url(__FILE__) . "\152\x73\57\x76\x69\x73\x69\157\x6e\55\142\x75\156\144\154\145\x2e\x6a\163", array("\x6a\x71\165\145\x72\x79"), $this->version, false);
        wp_enqueue_script("\x6d\157\137\160\x72\x6f\143\164\x6f\137\157\x62\x6a\145\x63\164\137\144\145\x74\x65\143\x74\151\157\156\x5f\x73\x63\162\151\160\x74", plugin_dir_url(__FILE__) . "\x6a\163\57\x6d\157\137\x70\162\x6f\x63\x74\x6f\137\x6f\142\152\145\143\x74\x5f\x64\x65\x74\x65\143\164\x69\x6f\156\x2e\155\151\156\56\x6a\163", array("\x6a\161\x75\x65\x72\171"), $this->version, false);
        wp_localize_script("\x6d\x6f\137\x70\x72\157\143\x74\x6f\x5f\146\x61\143\145\141\160\x69\x6a\x73", "\x6d\157\x5f\x70\162\157\143\x74\157\137\160\x75\x62\x6c\x69\143\137\143\x6f\156\146", array("\x70\x6c\x75\x67\151\x6e\120\x61\x74\x68" => plugin_dir_url(__FILE__)));
        M1:
        t_:
        wp_enqueue_script("\x6d\157\137\160\x72\x6f\x63\164\x6f\x5f\x63\141\160\164\165\x72\145\x5f\163\143\x72\x69\160\164", plugin_dir_url(__FILE__) . "\152\x73\x2f\155\x6f\137\x70\x72\x6f\x63\x74\157\137\x63\x61\160\164\165\162\145\x5f\151\155\141\147\145\x73\56\x6d\x69\156\56\152\163", array("\x6a\161\165\x65\x72\171"), $this->version, false);
        S5:
        if (!(get_site_option("\155\157\137\x65\x6e\141\x62\x6c\145\x5f\154\151\166\145\137\x76\151\144\x65\x6f") && in_array($kv, get_site_option("\x6d\x6f\x5f\x65\x6e\141\x62\x6c\x65\x5f\x6c\x69\x76\145\137\166\151\x64\145\x6f")))) {
            goto b3;
        }
        wp_enqueue_script("\x6d\157\137\160\x72\157\143\164\x6f\x5f\160\145\145\162\x6a\163\x5f\x73\x63\x72\x69\160\164", plugin_dir_url(__FILE__) . "\152\163\57\x70\145\145\x72\x6a\163\56\155\x69\156\56\x6a\163", array("\152\x71\x75\x65\162\x79"), $this->version, false);
        wp_enqueue_script("\x6d\157\x5f\x70\x72\157\143\164\157\x5f\154\151\166\145\x5f\166\x69\144\145\x6f\x5f\x73\143\162\151\160\x74", plugin_dir_url(__FILE__) . "\x6a\x73\57\x6c\x69\166\x65\55\166\151\x64\x65\x6f\56\x6d\x69\x6e\x2e\x6a\x73", array("\x6a\x71\165\145\x72\x79"), $this->version, false);
        wp_localize_script("\155\x6f\x5f\160\x72\x6f\x63\164\157\x5f\x6c\151\166\x65\x5f\x76\151\x64\x65\x6f\x5f\x73\143\x72\x69\x70\164", "\155\157\x5f\160\x72\x6f\x63\164\x6f\x5f\x61\x6a\141\170\x5f\x6f\x62\152\145\x63\164", array("\155\157\x5f\160\x72\157\x63\x74\157\137\x61\152\141\170\x5f\x75\x72\154" => admin_url("\141\144\155\x69\x6e\x2d\141\152\141\x78\56\160\150\x70"), "\156\157\156\x63\x65" => wp_create_nonce("\155\157\55\160\162\157\x63\164\157\55\x61\x63\x74\151\x6f\156\55\x6e\157\x6e\x63\x65"), "\161\165\x69\x7a\137\151\144" => $kv, "\x6d\x6f\137\160\x72\x6f\x63\164\x6f\x5f\x6d\145\x73\x73\x61\147\x65\x5f\141\162\x72\141\171" => Proctoring_For_Lms_Constants::get_message_array()));
        b3:
        if (!(get_site_option("\x6d\157\137\x64\x69\x73\x61\142\154\145\x5f\155\x6f\x75\163\145\137\x72\151\147\150\x74\x5f\x62\165\x74\164\157\156") && in_array($kv, get_site_option("\155\157\137\144\x69\163\x61\142\154\145\137\x6d\x6f\165\163\145\137\162\151\x67\150\164\x5f\142\x75\x74\x74\x6f\156")))) {
            goto Oj;
        }
        wp_enqueue_script("\155\157\x5f\x70\x72\x6f\x63\x74\x6f\137\162\x65\x73\x74\162\x69\x63\164\137\x72\x69\147\x68\x74\137\142\x75\x74\x74\157\x6e\137\163\x63\162\151\x70\x74", plugin_dir_url(__FILE__) . "\152\163\x2f\x6d\157\137\x70\162\x6f\143\164\x6f\137\162\x65\163\x74\162\x69\143\164\137\x72\151\147\150\x74\137\x62\165\164\164\157\156\x2e\x6d\x69\156\56\152\163", array("\x6a\x71\x75\145\x72\171"), $this->version, false);
        Oj:
        if (!(get_site_option("\x6d\157\x5f\x72\145\163\164\162\x69\143\x74\137\151\x6e\x73\160\145\x63\164\137\142\x72\x6f\x77\163\x65\162") && in_array($kv, get_site_option("\x6d\x6f\137\x72\145\x73\x74\162\151\x63\164\x5f\x69\x6e\163\160\145\143\x74\137\142\x72\x6f\x77\163\145\162")))) {
            goto e9;
        }
        wp_enqueue_script("\x6d\157\x5f\160\x72\157\143\164\x6f\137\x72\145\163\164\162\151\x63\x74\137\x69\156\163\160\145\x63\164\137\x73\x63\162\x69\160\164", plugin_dir_url(__FILE__) . "\152\x73\57\x6d\157\x5f\160\x72\157\143\x74\157\x5f\x72\145\x73\x74\162\x69\143\x74\137\151\x6e\163\x70\x65\x63\164\x2e\x6d\x69\156\x2e\152\163", array("\x6a\161\x75\x65\162\x79"), $this->version, false);
        e9:
        if (!(get_site_option("\x6d\x6f\137\x72\x65\163\x74\x72\x69\x63\164\x5f\x74\141\142\137\x73\167\151\164\143\150") && in_array($kv, get_site_option("\x6d\x6f\137\x72\145\163\164\162\x69\x63\164\x5f\x74\141\142\x5f\163\167\x69\164\143\x68")))) {
            goto td;
        }
        wp_enqueue_script("\155\157\x5f\160\162\x6f\x63\x74\x6f\137\x61\x64\155\x69\156\137\x73\x65\164\x74\151\x6e\147\163\137\x73\143\x72\151\x70\x74", plugin_dir_url(__FILE__) . "\152\163\57\x6d\x6f\x5f\160\x72\157\143\164\157\137\162\145\163\x74\162\x69\143\x74\137\160\x61\147\x65\x2e\155\x69\156\56\152\x73", array("\152\161\x75\145\162\x79"), $this->version, false);
        td:
        if (!(get_site_option("\155\x6f\x5f\x74\145\170\x74\x5f\x64\x69\x73\141\142\154\x65") && in_array($kv, get_site_option("\155\x6f\x5f\x74\145\x78\164\x5f\144\151\163\x61\x62\154\x65")))) {
            goto nd;
        }
        wp_enqueue_script("\x6d\157\137\x70\x72\x6f\143\x74\157\x5f\164\145\x78\164\x5f\163\145\x6c\145\x63\x74\x69\157\156\137\x62\x6c\157\x63\153\137\x73\143\x72\151\x70\x74", plugin_dir_url(__FILE__) . "\x6a\163\57\155\157\137\x70\x72\x6f\x63\x74\157\x5f\x74\145\170\x74\x5f\163\145\x6c\145\143\164\x69\157\x6e\137\142\154\x6f\x63\x6b\56\155\151\156\56\152\163", array("\x6a\x71\x75\x65\x72\171"), $this->version, false);
        nd:
        if (!(get_site_option("\x6d\157\x5f\x63\157\155\160\x6c\145\x74\x65\137\154\157\143\x6b") && in_array($kv, get_site_option("\x6d\x6f\137\x63\x6f\155\160\154\145\164\x65\x5f\x6c\157\x63\153")))) {
            goto R2;
        }
        wp_enqueue_script("\x6d\157\x5f\160\x72\157\143\x74\x6f\x5f\x66\x75\154\154\163\143\x72\145\x65\156\x5f\x73\x63\x72\151\160\x74", plugin_dir_url(__FILE__) . "\152\163\57\155\x6f\x5f\160\162\157\143\x74\157\x5f\146\165\154\x6c\x73\x63\x72\145\145\156\56\x6d\x69\156\x2e\152\x73", array("\152\x71\x75\x65\162\x79"), $this->version, false);
        R2:
        if (!(get_site_option("\155\x6f\x5f\x65\x6e\x61\x62\x6c\145\137\151\155\x61\147\x65\x5f\x6d\157\x6e\x69\164\157\x72\151\x6e\x67") && in_array($kv, get_site_option("\x6d\157\x5f\145\x6e\141\x62\154\x65\x5f\x69\155\x61\147\x65\137\155\x6f\156\x69\164\x6f\162\x69\x6e\147")))) {
            goto GC;
        }
        wp_enqueue_script("\x6d\x6f\x5f\160\x72\x6f\x63\164\157\137\151\x6d\x61\147\x65\137\155\x6f\x6e\x69\164\x6f\x72\151\x6e\x67\137\x73\143\x72\151\x70\x74", plugin_dir_url(__FILE__) . "\x6a\x73\x2f\155\x6f\137\x70\x72\157\x63\164\x6f\x5f\151\x6d\x61\147\145\137\x6d\157\156\x69\164\157\162\x69\156\147\56\155\x69\x6e\56\152\163", array("\152\161\165\145\x72\171"), $this->version, false);
        $wv = get_site_option("\x6d\157\x5f\160\x72\157\143\164\x6f\137\x63\x61\160\164\165\x72\x65\x5f\151\156\164\x65\x72\166\141\x6c\163");
        if (empty($wv)) {
            goto jr;
        }
        $gs = json_decode($wv, true);
        $uu = 180000;
        foreach ($gs as $el => $Zd) {
            if (!(intval($kv) === $el)) {
                goto RZ;
            }
            $uu = $Zd;
            RZ:
            bm:
        }
        fS:
        jr:
        wp_localize_script("\155\x6f\137\160\162\x6f\143\164\x6f\x5f\151\155\141\147\x65\137\155\157\156\151\164\157\162\x69\x6e\x67\137\x73\x63\x72\151\x70\x74", "\155\157\137\160\x72\x6f\143\164\x6f\137\155\x6f\156\x69\164\157\x72\151\x6e\147\x5f\157\x62\x6a\145\x63\x74", array("\x6d\157\137\160\162\157\143\x74\x6f\137\x6d\157\x6e\151\x74\x6f\x72\x69\156\147\137\x75\x72\154" => admin_url("\141\x64\155\151\156\55\x61\x6a\x61\x78\x2e\x70\x68\x70"), "\156\157\156\x63\x65" => wp_create_nonce("\x6d\157\x2d\x70\162\x6f\143\x74\157\x2d\x75\x70\x6c\x6f\141\x64\55\x64\x61\164\141"), "\x71\165\x69\172\x5f\151\x64" => $kv, "\x69\156\164\x65\x72\x76\x61\154" => $uu));
        GC:
        if (!$WO->mo_procto_validate_user_plan()) {
            goto pM;
        }
        if (!(get_site_option("\x6d\x6f\137\x65\x6e\141\x62\154\145\137\146\x61\143\145\137\x72\145\143\x6f\x67\156\151\x74\x69\x6f\x6e") && in_array($kv, get_site_option("\155\x6f\x5f\145\156\141\x62\x6c\145\x5f\x66\x61\x63\x65\137\162\x65\143\157\147\156\151\164\151\157\156")))) {
            goto Bd;
        }
        $qr = $this->mo_procto_check_face_image($kv);
        if (!("\x4e\x6f\x74\40\x46\157\165\156\144" === $qr)) {
            goto QK;
        }
        update_user_meta($go, $MV, false);
        QK:
        wp_enqueue_script("\x6d\157\x5f\160\x72\x6f\x63\x74\x6f\x5f\146\x61\x63\x65\141\160\151\x6a\163", plugin_dir_url(__FILE__) . "\152\163\x2f\x66\141\x63\145\x61\x70\x69\56\x6d\x69\156\x2e\x6a\x73", array("\x6a\161\165\145\162\171"), $this->version, false);
        wp_enqueue_script("\155\x6f\x5f\160\162\x6f\143\x74\x6f\x5f\146\141\x63\145\137\162\145\143\x6f\147\156\x69\164\x69\157\x6e\x5f\x73\x63\x72\151\x70\164", plugin_dir_url(__FILE__) . "\x6a\163\x2f\155\x6f\137\x70\x72\x6f\x63\164\157\137\x66\x61\x63\x65\137\162\x65\x63\x6f\x67\x6e\151\x74\151\157\156\56\x6d\x69\156\x2e\152\163", array("\152\x71\165\x65\x72\x79"), $this->version, false);
        wp_localize_script("\x6d\157\137\160\162\x6f\x63\x74\157\x5f\x66\x61\143\x65\137\162\145\x63\157\x67\156\x69\x74\x69\157\156\137\x73\143\x72\151\x70\x74", "\x6d\157\x5f\160\162\157\143\x74\157\137\146\x61\x63\x65\137\x72\145\x63\157\147\x6e\x69\172\145\x5f\143\157\156\146\151\147", array("\160\x6c\165\147\151\156\x50\x61\164\150" => plugin_dir_url(__FILE__), "\x65\155\141\151\154" => wp_get_current_user()->user_email, "\146\141\x63\145\137\156\x6f\x74\137\x64\x65\164\143\164\x65\144\x5f\x6d\x65\x73\163\x61\x67\x65" => "\x4e\x6f\x20\146\x61\143\x65\x20\x64\145\x74\x65\143\164\145\x64\56\40\x45\156\163\x75\x72\145\x20\x79\157\x75\162\40\x66\x61\143\x65\40\151\163\40\x63\154\x65\141\162\154\x79\x20\x76\x69\163\x69\x62\154\145\x20\151\x6e\x20\x74\150\x65\x20\167\145\142\x63\x61\x6d\x20\x2e", "\x6d\165\x6c\x74\151\x66\141\143\x65\137\144\145\x74\145\143\164\145\x64\137\155\145\x73\163\x61\x67\145" => "\x4d\165\154\164\151\x70\x6c\x65\x20\160\145\x72\x73\x6f\156\40\x64\x65\x74\x65\143\164\145\x64\56\40\120\154\x65\x61\163\145\x20\x65\x6e\x73\165\162\145\40\157\156\154\x79\40\x6f\156\x65\x20\160\145\162\163\157\x6e\40\151\x73\40\160\162\145\x73\x65\x6e\164\40\151\156\x20\x66\162\157\156\164\x20\157\146\x20\x74\150\145\x20\x77\145\x62\x63\141\155\x2e", "\165\156\151\x64\145\x6e\x74\151\146\x69\145\x64\137\x66\141\x63\x65\x5f\144\145\164\x65\x63\164\x65\144" => "\125\156\151\x64\145\x6e\x74\151\x66\151\x65\x64\40\x66\141\143\x65\x20\x64\x65\x74\145\143\x74\x65\144\56\x20\115\x61\x6b\145\x20\x73\x75\162\145\40\171\157\165\x20\x61\x72\x65\40\164\x68\145\x20\x6f\156\x6c\171\40\x61\x75\164\150\x6f\162\x69\x7a\145\x64\40\160\x65\x72\163\x6f\156\x20\164\141\x6b\151\x6e\147\x20\164\x68\x65\40\145\x78\x61\x6d\x2e"));
        Bd:
        if (!(get_site_option("\155\157\137\x6f\x62\x6a\145\x63\164\x5f\144\x65\164\x65\143\164\151\157\x6e") && in_array($kv, get_site_option("\x6d\157\x5f\157\142\x6a\x65\143\164\x5f\x64\145\164\x65\x63\x74\151\x6f\156")))) {
            goto yM;
        }
        wp_enqueue_script("\x6d\x6f\137\160\162\x6f\x63\164\x6f\137\x74\x61\x73\x6b\x5f\166\151\x73\151\x6f\156\137\x73\143\162\151\x70\164", plugin_dir_url(__FILE__) . "\152\163\x2f\x76\x69\163\151\x6f\156\55\142\x75\x6e\x64\154\145\x2e\152\163", array("\152\161\165\145\162\x79"), $this->version, false);
        wp_enqueue_script("\155\x6f\x5f\160\x72\157\143\x74\x6f\x5f\x6f\x62\x6a\145\x63\164\137\144\145\x74\x65\x63\164\151\x6f\156\137\163\143\162\151\x70\164", plugin_dir_url(__FILE__) . "\152\x73\57\x6d\157\x5f\x70\x72\x6f\143\164\x6f\137\x6f\x62\152\x65\143\164\137\144\x65\164\x65\x63\x74\151\157\x6e\x2e\x6d\x69\156\56\x6a\x73", array("\152\161\165\145\x72\171"), $this->version, false);
        yM:
        if (!(get_site_option("\155\157\137\x65\x6e\x61\x62\x6c\x65\x5f\x76\x69\144\145\157\x5f\162\x65\x63\157\x72\144") && in_array($kv, get_site_option("\155\x6f\x5f\x65\156\x61\x62\x6c\x65\137\x76\x69\x64\145\157\137\x72\x65\143\x6f\162\144")))) {
            goto oa;
        }
        $JN = get_site_option("\x6d\157\137\166\x69\x64\x65\157\x5f\x71\165\141\154\151\x74\x79");
        if (empty($JN)) {
            goto oy;
        }
        $gs = json_decode($JN, true);
        $J8 = 1000000;
        foreach ($gs as $el => $Zd) {
            if (!(intval($kv) === $el)) {
                goto FV;
            }
            $J8 = $Zd;
            FV:
            cj:
        }
        HA:
        oy:
        wp_enqueue_script("\x6d\157\137\160\162\x6f\x63\x74\157\x5f\145\156\x61\142\x6c\145\137\x77\145\x62\x63\141\155\x5f\x73\x63\x72\x69\x70\164", plugin_dir_url(__FILE__) . "\152\163\x2f\x6d\157\137\x70\x72\x6f\143\x74\x6f\137\x65\x6e\x61\x62\154\x65\x5f\x77\145\x62\143\141\155\56\x6d\151\156\x2e\152\x73", array("\152\x71\165\x65\162\171"), $this->version, false);
        wp_localize_script("\x6d\x6f\x5f\x70\x72\157\x63\x74\x6f\x5f\x65\x6e\141\x62\154\x65\137\x77\x65\142\143\x61\155\137\163\x63\x72\151\160\x74", "\x6d\x6f\x5f\160\x72\x6f\x63\x74\x6f\137\x77\145\x62\143\x61\x6d\x5f\x6f\x62\x6a\x65\143\164", array("\155\x6f\137\x70\x72\x6f\x63\x74\x6f\137\167\x65\142\143\141\155\137\x75\x72\154" => admin_url("\x61\144\x6d\151\156\55\141\152\x61\x78\x2e\160\x68\160"), "\x6e\157\x6e\x63\145" => wp_create_nonce("\155\x6f\x2d\x70\x72\x6f\x63\x74\x6f\x2d\165\x70\x6c\x6f\141\144\x2d\x64\141\164\141"), "\161\x75\151\172\137\151\x64" => $kv, "\166\151\144\145\157\x5f\x62\151\x74\163" => $J8, "\141\143\x63\x65\x73\x73\x5f\164\x6f\153\x65\156" => get_site_option("\155\157\x5f\160\162\157\x63\164\x6f\x5f\x61\x63\143\x65\163\163\137\164\157\153\145\156"), "\x65\x6e\141\142\x6c\145\137\163\x77\x69\164\143\150" => get_site_option("\x6d\157\x5f\160\162\x6f\x63\164\x6f\x5f\x63\x6c\157\165\x64\x5f\x75\x70\154\157\x61\x64\x5f\x73\167\x69\x74\x63\150"), "\155\x6f\x5f\160\162\157\143\x74\x6f\137\x6d\x65\x73\x73\x61\147\145\x5f\x61\162\162\x61\171" => Proctoring_For_Lms_Constants::get_message_array()));
        $gu = get_site_option("\x6d\x6f\x5f\160\162\157\143\x74\x6f\x5f\x63\154\x6f\x75\144\137\x75\x70\154\157\141\144\x5f\x73\167\x69\164\143\x68");
        if (!("\x30" === $gu)) {
            goto KQ;
        }
        wp_enqueue_script("\155\x6f\137\160\162\157\x63\164\157\x5f\154\157\x63\x61\x6c\137\163\x74\157\x72\145\137\163\143\x72\151\x70\164", plugin_dir_url(__FILE__) . "\152\163\57\x6d\157\x5f\160\x72\x6f\x63\x74\157\x5f\x73\164\x6f\162\145\x5f\154\x6f\x63\x61\x6c\x2e\155\x69\156\56\152\x73", array("\152\161\x75\145\162\x79"), $this->version, false);
        KQ:
        oa:
        pM:
        wp_enqueue_script("\155\x6f\x5f\x70\x72\157\x63\x74\157\137\x61\x64\155\151\156\x5f\x65\156\144\x5f\x71\x75\151\x7a\x5f\x73\143\x72\x69\x70\164", plugin_dir_url(__FILE__) . "\x6a\x73\x2f\x6d\157\x5f\160\162\157\x63\164\157\x5f\143\x75\163\164\157\155\x5f\145\156\x64\x5f\x71\x75\151\x7a\x2e\x6d\x69\156\x2e\152\x73", array("\152\161\x75\145\x72\171"), $this->version, false);
        iI:
    }
}
Mm:
