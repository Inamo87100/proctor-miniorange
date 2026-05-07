<?php


if (defined("\x41\x42\123\x50\x41\x54\110")) {
    goto JA;
}
exit;
JA:
require_once plugin_dir_path(dirname(__FILE__)) . "\154\x69\142" . DIRECTORY_SEPARATOR . "\x6c\151\143\x65\x6e\163\x65" . DIRECTORY_SEPARATOR . "\141\x75\164\157\x6c\x6f\141\144\145\x72\56\160\x68\160";
require_once plugin_dir_path(dirname(__FILE__)) . "\154\x69\x62" . DIRECTORY_SEPARATOR . "\x6c\151\143\145\156\163\x65" . DIRECTORY_SEPARATOR . "\163\162\143" . DIRECTORY_SEPARATOR . "\143\154\x61\163\163\55\x6d\157\55\154\x69\x63\x65\x6e\163\145\x2d\163\145\x72\x76\151\143\x65\x2e\x70\x68\160";
use MOPROCTO\LicenseLibrary\Classes\Mo_License_Library;
use MOPROCTO\LicenseLibrary\Mo_License_Service;
if (class_exists("\120\x72\157\143\x74\157\x72\x69\156\x67\x5f\106\x6f\x72\x5f\x4c\x6d\x73\x5f\101\144\155\x69\x6e")) {
    goto FY;
}
class Proctoring_For_Lms_Admin
{
    private $plugin_name;
    private $version;
    public function __construct($mM, $aS)
    {
        $Xo = new Mo_License_Library();
        $this->plugin_name = $mM;
        $this->version = $aS;
    }
    public function mo_wpns_widget_menu()
    {
        $AP = plugin_dir_url(__FILE__) . "\x69\x6d\x61\147\x65\163\57\155\x69\x6e\x69\x6f\162\141\156\147\145\137\x69\143\x6f\x6e\56\160\x6e\147";
        if (!current_user_can("\x6d\x61\156\x61\x67\145\137\x6f\x70\x74\x69\x6f\x6e\163")) {
            goto J0;
        }
        add_menu_page("\x50\162\157\143\x74\x6f\162\151\156\147\x20\106\x6f\162\40\114\x4d\x53", "\120\x72\157\143\x74\157\162\151\156\147\x20\106\157\162\x20\x4c\115\123", "\x61\144\x6d\151\x6e\151\163\164\162\141\164\x6f\x72", "\155\x6f\137\x70\x72\157\143\x74\157\x5f\154\x6d\x73", array($this, "\x6d\x6f\137\x70\x72\157\143\x74\157"), $AP);
        J0:
    }
    public function mo_procto()
    {
        $yL = new Proctoring_For_Lms_Account();
        if (!isset($_POST)) {
            goto b8;
        }
        if (!(isset($_POST["\155\157\137\x70\x72\157\x63\164\x6f\x5f\163\x61\166\x65\x5f\x73\145\x74\x74\x69\x6e\147\163"]) && wp_verify_nonce(sanitize_text_field(wp_unslash($_POST["\155\x6f\137\x70\162\x6f\143\x74\157\x5f\163\x61\x76\145\x5f\163\x65\164\164\151\156\147\x73"])), "\155\157\x2d\160\x72\x6f\x63\164\x6f\55\163\141\166\x65\55\x73\x65\x74\x74\x69\156\x67\163\55\x6e\157\x6e\143\145"))) {
            goto sq;
        }
        if (isset($_POST["\x6d\157\137\x70\x72\157\143\164\x6f\x5f\162\x65\x73\x74\x72\x69\143\x74\x5f\x73\145\x73\x73\151\157\156"])) {
            goto uE;
        }
        update_site_option("\x6d\157\x5f\160\x72\x6f\x63\164\x6f\137\x72\145\163\x74\162\151\x63\x74\x5f\163\x65\163\x73\151\x6f\156", 0);
        goto ck;
        uE:
        $MJ = 1;
        if (!isset($_POST["\155\157\137\x70\x72\x6f\143\164\157\137\x6d\141\x78\137\162\x65\163\164\x72\151\143\164\x5f\163\x65\163\163\x69\157\156"])) {
            goto GL;
        }
        $MJ = sanitize_text_field(wp_unslash($_POST["\x6d\157\x5f\x70\x72\x6f\143\164\x6f\x5f\x6d\x61\170\137\162\x65\x73\164\162\151\x63\x74\137\x73\x65\x73\x73\151\x6f\x6e"]));
        GL:
        if (!isset($_POST["\x6d\x6f\x5f\x70\x72\157\143\164\157\137\x6d\x61\x78\137\x73\x65\163\163\151\x6f\x6e\x5f\x61\143\x74\x69\x6f\156"])) {
            goto WS;
        }
        update_site_option("\155\157\x5f\x70\x72\157\143\164\x6f\137\155\x61\x78\x5f\154\151\x6d\x69\x74\137\141\x63\164\x69\x6f\x6e", sanitize_text_field(wp_unslash($_POST["\x6d\157\137\160\162\x6f\143\164\157\x5f\155\x61\x78\x5f\163\x65\x73\163\x69\x6f\x6e\137\x61\x63\x74\151\157\156"])));
        WS:
        update_site_option("\155\157\x5f\x70\x72\x6f\143\164\157\137\162\x65\x73\x74\162\x69\x63\x74\x5f\163\x65\x73\163\x69\x6f\156", $MJ);
        ck:
        sq:
        if (!(isset($_POST["\x6d\157\137\160\162\157\143\164\157\x5f\163\145\x6c\145\143\x74\x5f\161\x75\x69\x7a\137\163\x65\164\x74\151\156\147"]) && isset($_POST["\x6d\157\137\x70\162\x6f\x63\164\157\x5f\163\141\166\145\137\x73\x70\145\x63\151\146\x69\143\137\x73\x65\164\x74\x69\x6e\x67"]) && wp_verify_nonce(sanitize_text_field(wp_unslash($_POST["\x6d\157\x5f\160\162\x6f\x63\x74\157\137\x73\141\x76\x65\x5f\x73\x70\x65\143\x69\146\151\x63\x5f\x73\x65\164\164\151\x6e\147"])), "\x6d\x6f\x2d\x70\162\157\143\x74\157\55\x73\141\166\x65\x2d\x73\160\x65\x63\151\x66\151\x63\55\163\145\x74\164\x69\x6e\x67\163\x2d\156\x6f\156\143\x65"))) {
            goto dR;
        }
        $i1 = array_map("\x73\x61\x6e\151\164\151\x7a\145\137\164\145\x78\164\137\146\x69\x65\154\144", wp_unslash($_POST["\x6d\157\137\x70\162\x6f\143\x74\x6f\137\x73\x65\154\x65\143\x74\137\161\x75\x69\x7a\137\x73\x65\x74\164\x69\x6e\147"]));
        if (!isset($_POST["\155\x6f\x5f\x70\162\x6f\143\x74\x6f\137\x73\145\154\x65\x63\164\137\x6c\x6d\x73"])) {
            goto Ke;
        }
        update_site_option("\x6d\x6f\137\160\x72\x6f\143\164\157\137\x73\x65\x6c\145\143\x74\137\154\155\x73", sanitize_text_field(wp_unslash($_POST["\155\x6f\137\160\162\157\143\164\x6f\137\163\x65\x6c\145\x63\x74\137\154\155\x73"])));
        Ke:
        if (isset($_POST["\x6d\x6f\x5f\145\x6e\x61\142\x6c\x65\x5f\160\x72\x6f\x63\x74\157\162\151\156\x67"])) {
            goto Pa;
        }
        get_site_option("\x6d\157\137\145\x6e\141\x62\x6c\x65\x5f\160\162\x6f\x63\x74\x6f\x72\151\156\147") ? update_site_option("\155\x6f\137\x65\156\141\x62\x6c\145\137\x70\x72\157\x63\164\157\162\151\x6e\147", array_diff(get_site_option("\155\157\x5f\145\156\141\x62\x6c\x65\137\160\162\x6f\x63\x74\x6f\162\x69\156\147"), $i1)) : update_site_option("\x6d\157\137\x65\x6e\x61\142\154\145\x5f\x70\x72\157\x63\x74\x6f\x72\151\x6e\147", array());
        goto Ws;
        Pa:
        get_site_option("\x6d\157\137\x65\x6e\141\142\154\145\x5f\x70\162\x6f\x63\x74\x6f\162\151\x6e\147") ? update_site_option("\155\x6f\137\145\x6e\141\x62\154\x65\x5f\x70\162\x6f\143\x74\x6f\162\151\156\x67", array_unique(array_merge(get_site_option("\155\157\x5f\145\x6e\x61\142\154\145\x5f\x70\162\x6f\x63\x74\x6f\162\x69\x6e\x67"), $i1))) : update_site_option("\x6d\157\137\x65\156\141\142\x6c\x65\137\160\x72\157\x63\x74\x6f\x72\x69\156\x67", $i1);
        Ws:
        if (isset($_POST["\162\x65\x73\164\162\151\x63\164\x5f\x74\x61\142\137\x73\x77\151\164\143\x68"])) {
            goto pI;
        }
        get_site_option("\155\x6f\137\x72\145\x73\164\x72\x69\x63\x74\137\164\x61\142\x5f\163\x77\x69\x74\143\x68") ? update_site_option("\x6d\157\x5f\x72\145\x73\164\162\x69\143\x74\137\164\x61\142\137\163\167\x69\x74\143\x68", array_diff(get_site_option("\155\157\137\162\x65\x73\164\162\x69\x63\x74\137\164\x61\142\137\x73\x77\151\164\x63\150"), $i1)) : update_site_option("\155\x6f\x5f\162\x65\163\164\162\151\x63\x74\x5f\x74\141\142\x5f\x73\167\x69\x74\x63\150", array());
        goto uo;
        pI:
        if (!(isset($_POST["\155\x6f\x5f\164\141\142\x5f\x6d\141\170\x5f\167\141\162\156\151\x6e\147"]) && count($i1))) {
            goto qh;
        }
        $Tn = sanitize_text_field(wp_unslash($_POST["\x6d\157\x5f\x74\x61\x62\137\x6d\x61\170\x5f\x77\x61\162\x6e\x69\x6e\147"]));
        $xb = array();
        $Da = get_option("\x6d\x6f\137\x74\141\142\x5f\x6d\x61\x78\137\167\141\x72\x6e\151\156\x67");
        foreach ($i1 as $Zd) {
            $xb[$Zd] = $Tn;
            g4:
        }
        eT:
        if (empty($Da)) {
            goto j4;
        }
        $ce = json_decode($Da, true);
        $LZ = array_diff_key($ce, $xb);
        $xb += $LZ;
        j4:
        $eO = wp_json_encode($xb);
        update_site_option("\155\x6f\x5f\x74\x61\x62\137\x6d\141\170\137\x77\x61\x72\156\151\156\x67", $eO);
        qh:
        if (!isset($_POST["\155\157\x5f\160\162\x6f\x63\164\x6f\x5f\143\x75\163\x74\x6f\x6d\x5f\167\141\x72\156\x69\156\x67"])) {
            goto E9;
        }
        $kp = sanitize_text_field(wp_unslash($_POST["\155\x6f\137\x70\x72\157\143\164\157\x5f\x63\165\163\x74\157\x6d\137\167\141\162\x6e\151\x6e\147"]));
        update_site_option("\155\x6f\x5f\160\x72\157\143\x74\157\137\143\x75\163\164\157\x6d\x5f\167\141\x72\x6e\151\156\x67", $kp);
        E9:
        if (!isset($_POST["\155\x6f\137\160\x72\157\x63\x74\157\137\x63\165\163\x74\157\x6d\137\164\x69\164\154\145"])) {
            goto MJ;
        }
        $kp = sanitize_text_field(wp_unslash($_POST["\x6d\157\137\x70\162\157\143\x74\x6f\x5f\143\165\x73\164\x6f\x6d\x5f\x74\x69\x74\154\x65"]));
        update_site_option("\x6d\157\x5f\x70\162\157\143\x74\x6f\x5f\143\x75\163\164\x6f\155\x5f\x74\151\x74\x6c\x65", $kp);
        MJ:
        if (!isset($_POST["\155\x6f\137\160\x72\x6f\143\164\x6f\137\x63\165\163\164\x6f\155\137\167\x61\162\x6e\x69\156\147\137\146\x6f\x72\x5f\x63\x61\155\145\x72\x61"])) {
            goto Ye;
        }
        $TQ = sanitize_text_field(wp_unslash($_POST["\x6d\157\x5f\160\162\x6f\143\164\x6f\137\143\165\163\x74\157\155\x5f\x77\141\162\x6e\151\156\147\137\x66\157\162\x5f\x63\x61\x6d\x65\x72\141"]));
        update_site_option("\x6d\157\137\x70\162\x6f\x63\x74\157\x5f\x63\x75\163\x74\157\x6d\137\167\x61\162\x6e\151\156\x67\x5f\x66\x6f\162\x5f\143\x61\x6d\145\162\141", $TQ);
        Ye:
        get_site_option("\155\x6f\137\x72\x65\x73\164\x72\x69\x63\x74\x5f\164\141\142\137\x73\x77\151\x74\143\150") ? update_site_option("\x6d\x6f\137\x72\x65\x73\164\x72\x69\143\x74\137\x74\141\x62\137\x73\x77\x69\x74\143\x68", array_unique(array_merge(get_site_option("\155\157\x5f\x72\x65\x73\x74\x72\151\x63\164\x5f\164\x61\x62\137\x73\x77\151\x74\143\x68"), $i1))) : update_site_option("\x6d\157\x5f\x72\x65\163\164\162\x69\x63\164\137\164\x61\x62\137\x73\167\x69\164\143\150", $i1);
        uo:
        if (isset($_POST["\162\x65\x73\x74\162\x69\x63\164\x5f\151\156\163\160\x65\143\x74\137\142\x72\x6f\x77\163\x65\x72"])) {
            goto FO;
        }
        get_site_option("\155\x6f\137\162\145\x73\164\162\x69\x63\x74\137\x69\156\x73\160\145\x63\164\x5f\x62\x72\157\x77\x73\x65\x72") ? update_site_option("\x6d\157\137\x72\145\163\x74\x72\151\143\x74\137\151\156\x73\160\145\143\x74\137\x62\x72\x6f\167\163\145\x72", array_diff(get_site_option("\155\x6f\137\x72\145\x73\164\162\151\143\x74\x5f\151\156\x73\160\145\x63\164\x5f\142\x72\157\x77\163\x65\162"), $i1)) : update_site_option("\155\x6f\x5f\x72\145\163\x74\162\x69\x63\164\137\151\x6e\x73\x70\x65\x63\164\137\x62\x72\157\x77\163\145\162", array());
        goto rp;
        FO:
        get_site_option("\155\157\137\162\x65\x73\164\162\x69\x63\x74\137\151\156\x73\x70\145\143\164\137\x62\162\157\167\163\145\162") ? update_site_option("\x6d\x6f\x5f\162\145\x73\164\x72\151\x63\164\x5f\x69\156\163\x70\145\143\164\137\142\x72\x6f\167\x73\145\x72", array_unique(array_merge(get_site_option("\155\157\x5f\x72\x65\x73\x74\162\151\143\x74\137\151\x6e\163\x70\145\143\164\137\142\x72\x6f\167\x73\x65\162"), $i1))) : update_site_option("\x6d\157\x5f\162\x65\163\x74\x72\151\143\x74\137\x69\156\163\160\145\x63\164\137\x62\x72\x6f\167\x73\145\x72", $i1);
        rp:
        if (isset($_POST["\144\x69\x73\141\142\154\x65\x5f\155\157\165\163\x65\137\162\151\x67\x68\x74\x5f\x62\165\x74\x74\157\x6e"])) {
            goto C7;
        }
        get_site_option("\155\x6f\137\144\151\x73\141\x62\x6c\145\137\155\157\x75\163\145\x5f\x72\151\147\x68\164\137\142\165\164\x74\157\156") ? update_site_option("\155\x6f\137\x64\151\163\x61\142\x6c\145\137\155\x6f\x75\x73\x65\137\x72\x69\147\150\164\137\142\165\x74\x74\x6f\156", array_diff(get_site_option("\155\157\x5f\144\151\163\x61\142\154\145\x5f\155\157\165\x73\145\x5f\162\151\x67\x68\x74\x5f\142\165\x74\x74\157\156"), $i1)) : update_site_option("\x6d\x6f\x5f\144\x69\x73\141\142\x6c\x65\x5f\155\x6f\165\x73\x65\137\162\151\x67\150\x74\x5f\142\x75\164\164\x6f\156", array());
        goto nC;
        C7:
        get_site_option("\155\x6f\137\x64\x69\x73\141\x62\x6c\x65\137\x6d\x6f\x75\163\145\x5f\162\151\x67\150\x74\x5f\142\x75\x74\164\157\156") ? update_site_option("\x6d\157\x5f\144\x69\x73\141\142\x6c\145\x5f\155\x6f\x75\163\x65\137\x72\x69\147\150\x74\137\142\x75\164\x74\157\156", array_unique(array_merge(get_site_option("\x6d\x6f\137\x64\x69\x73\141\142\x6c\x65\x5f\155\157\165\x73\x65\137\162\151\147\150\164\x5f\142\165\x74\x74\157\x6e"), $i1))) : update_site_option("\x6d\x6f\x5f\x64\x69\163\x61\142\x6c\145\137\155\157\165\163\x65\x5f\162\x69\x67\150\x74\x5f\x62\x75\x74\x74\157\156", $i1);
        nC:
        if (isset($_POST["\143\x6f\155\x70\154\145\164\x65\137\154\157\x63\153"])) {
            goto at;
        }
        get_site_option("\155\x6f\x5f\x63\x6f\155\x70\x6c\x65\x74\x65\137\x6c\157\x63\153") ? update_site_option("\155\x6f\x5f\x63\x6f\155\160\154\145\164\145\x5f\x6c\x6f\143\x6b", array_diff(get_site_option("\155\x6f\x5f\143\x6f\x6d\x70\x6c\145\164\x65\137\154\x6f\x63\153"), $i1)) : update_site_option("\x6d\157\137\143\x6f\x6d\x70\154\x65\164\145\137\x6c\x6f\143\153", array());
        goto Yb;
        at:
        get_site_option("\155\157\x5f\x63\157\x6d\160\154\x65\x74\145\x5f\x6c\157\x63\153") ? update_site_option("\155\157\x5f\x63\x6f\x6d\x70\154\x65\x74\145\137\x6c\x6f\x63\x6b", array_unique(array_merge(get_site_option("\155\157\x5f\143\157\155\160\154\x65\x74\x65\x5f\x6c\x6f\x63\153"), $i1))) : update_site_option("\x6d\157\137\143\x6f\x6d\x70\154\x65\x74\145\137\x6c\157\143\x6b", $i1);
        Yb:
        if (isset($_POST["\x65\156\141\x62\x6c\x65\x5f\154\151\x76\145\x5f\x76\151\x64\x65\x6f"])) {
            goto Kt;
        }
        get_site_option("\x6d\x6f\137\x65\x6e\x61\142\154\145\x5f\154\151\166\145\137\x76\151\144\x65\x6f") ? update_site_option("\x6d\157\137\145\156\141\142\x6c\145\x5f\x6c\x69\166\145\x5f\x76\151\x64\145\x6f", array_diff(get_site_option("\155\x6f\x5f\x65\156\x61\142\x6c\145\137\154\151\x76\x65\x5f\166\x69\x64\145\157"), $i1)) : update_site_option("\x6d\157\137\x65\156\x61\142\154\x65\137\154\x69\166\x65\137\x76\x69\144\x65\157", array());
        goto JR;
        Kt:
        get_site_option("\155\x6f\137\145\x6e\x61\142\x6c\x65\137\x6c\151\166\145\137\166\151\144\145\157") ? update_site_option("\x6d\x6f\x5f\x65\156\x61\x62\x6c\x65\x5f\x6c\x69\x76\x65\x5f\x76\x69\x64\x65\x6f", array_unique(array_merge(get_site_option("\x6d\x6f\137\145\x6e\x61\142\x6c\x65\137\154\x69\166\x65\x5f\166\x69\x64\145\x6f"), $i1))) : update_site_option("\155\x6f\x5f\145\156\141\x62\154\145\x5f\154\151\x76\145\137\x76\151\x64\x65\157", $i1);
        JR:
        if (isset($_POST["\x63\141\160\164\165\162\145\x5f\163\x74\165\144\x65\156\x74\x5f\x66\x61\143\145"])) {
            goto mh;
        }
        get_site_option("\155\157\x5f\143\x61\x70\x74\x75\x72\x65\x5f\163\164\x75\144\145\x6e\164\137\x66\141\143\145") ? update_site_option("\x6d\x6f\137\x63\x61\x70\164\165\x72\x65\137\163\x74\165\x64\x65\x6e\164\137\x66\141\143\145", array_diff(get_site_option("\155\157\x5f\x63\x61\x70\164\165\162\x65\137\x73\164\165\x64\145\x6e\164\137\x66\x61\x63\145"), $i1)) : update_site_option("\x6d\x6f\137\143\141\x70\x74\x75\x72\145\137\163\164\x75\x64\x65\x6e\x74\x5f\146\x61\x63\x65", array());
        goto kT;
        mh:
        get_site_option("\x6d\157\x5f\143\141\x70\164\x75\162\145\x5f\x73\164\x75\x64\145\156\164\x5f\146\141\x63\145") ? update_site_option("\155\x6f\x5f\143\x61\x70\164\x75\162\x65\x5f\x73\164\x75\x64\145\x6e\164\x5f\x66\x61\x63\x65", array_unique(array_merge(get_site_option("\x6d\x6f\137\x63\x61\160\x74\x75\x72\145\137\163\164\165\144\145\x6e\164\137\x66\141\x63\x65"), $i1))) : update_site_option("\155\157\x5f\x63\141\160\164\165\162\145\137\x73\164\x75\144\x65\x6e\164\x5f\146\141\143\145", $i1);
        kT:
        if (isset($_POST["\143\141\x70\164\x75\x72\145\x5f\163\164\x75\144\x65\x6e\x74\x5f\111\104"])) {
            goto G2;
        }
        get_site_option("\155\x6f\137\143\x61\160\164\x75\162\145\x5f\163\164\165\x64\145\156\x74\137\x49\x44") ? update_site_option("\x6d\157\137\143\x61\160\x74\165\x72\x65\137\163\164\x75\144\x65\x6e\164\137\111\x44", array_diff(get_site_option("\x6d\x6f\x5f\x63\141\160\x74\x75\162\x65\x5f\x73\164\165\x64\x65\x6e\164\137\111\104"), $i1)) : update_site_option("\155\157\137\x63\x61\160\164\165\x72\145\137\163\x74\165\x64\x65\x6e\164\x5f\x49\x44", array());
        goto Rl;
        G2:
        get_site_option("\155\157\137\x63\141\160\164\165\x72\x65\x5f\163\164\165\x64\145\156\164\137\111\104") ? update_site_option("\x6d\157\x5f\143\141\x70\164\165\162\145\x5f\163\164\165\144\145\156\x74\x5f\x49\104", array_unique(array_merge(get_site_option("\x6d\x6f\x5f\143\x61\x70\164\x75\162\x65\x5f\163\x74\165\x64\x65\156\x74\137\x49\x44"), $i1))) : update_site_option("\x6d\157\137\x63\141\160\164\165\162\x65\x5f\x73\x74\165\x64\145\x6e\164\x5f\x49\104", $i1);
        Rl:
        if (isset($_POST["\x74\145\x78\164\137\x64\151\x73\x61\x62\x6c\x65"])) {
            goto sc;
        }
        get_site_option("\x6d\157\137\164\x65\170\164\x5f\x64\x69\x73\x61\142\x6c\145") ? update_site_option("\x6d\x6f\137\164\x65\x78\164\137\144\x69\x73\x61\142\x6c\x65", array_diff(get_site_option("\x6d\x6f\x5f\x74\x65\x78\164\137\x64\x69\163\x61\142\x6c\x65"), $i1)) : update_site_option("\x6d\157\x5f\x74\145\x78\164\x5f\144\x69\163\x61\142\x6c\x65", array());
        goto QN;
        sc:
        get_site_option("\155\x6f\137\x74\x65\170\x74\x5f\144\151\163\x61\x62\154\x65") ? update_site_option("\x6d\157\137\164\x65\x78\x74\137\x64\151\163\141\142\x6c\x65", array_unique(array_merge(get_site_option("\155\x6f\137\164\x65\x78\164\x5f\144\151\163\141\x62\154\x65"), $i1))) : update_site_option("\155\157\x5f\x74\x65\x78\x74\x5f\x64\x69\163\x61\x62\x6c\145", $i1);
        QN:
        if (isset($_POST["\145\156\141\142\154\145\137\x69\x6d\x61\x67\145\x5f\x6d\157\x6e\151\164\157\x72\151\156\x67"])) {
            goto fp;
        }
        get_site_option("\x6d\157\137\145\156\141\x62\154\145\x5f\x69\x6d\141\x67\145\137\155\x6f\156\151\x74\157\x72\x69\156\x67") ? update_site_option("\x6d\x6f\x5f\145\156\141\x62\154\x65\x5f\151\155\x61\x67\145\137\155\x6f\156\x69\x74\x6f\162\x69\156\x67", array_diff(get_site_option("\155\x6f\x5f\145\156\141\142\154\x65\137\x69\155\x61\147\x65\137\155\157\156\151\x74\157\x72\151\156\x67"), $i1)) : update_site_option("\155\x6f\x5f\x65\x6e\141\142\154\x65\137\151\155\141\x67\x65\x5f\155\x6f\x6e\x69\164\x6f\162\151\156\147", array());
        goto ZG;
        fp:
        get_site_option("\155\157\x5f\x65\156\141\142\x6c\x65\x5f\151\155\141\147\145\x5f\155\x6f\x6e\x69\164\157\162\x69\x6e\x67") ? update_site_option("\x6d\x6f\137\145\x6e\141\142\154\145\137\151\x6d\x61\147\x65\x5f\x6d\x6f\x6e\x69\x74\x6f\x72\x69\x6e\x67", array_unique(array_merge(get_site_option("\155\157\x5f\145\156\141\x62\154\145\137\151\155\x61\147\145\137\x6d\x6f\156\151\164\157\162\x69\156\147"), $i1))) : update_site_option("\155\157\x5f\145\x6e\x61\x62\154\x65\137\x69\x6d\x61\147\145\x5f\x6d\x6f\x6e\151\164\x6f\x72\x69\x6e\147", $i1);
        if (!isset($_POST["\x6d\x6f\137\160\162\157\x63\x74\x6f\x5f\143\141\160\x74\165\x72\145\x5f\x69\x6e\x74\x65\x72\166\141\x6c"])) {
            goto UR;
        }
        $ak = sanitize_text_field(wp_unslash($_POST["\155\157\137\160\162\x6f\x63\x74\x6f\137\x63\141\160\x74\x75\x72\145\137\151\x6e\x74\x65\162\166\141\154"]));
        $Kw = array();
        $wv = get_option("\x6d\x6f\x5f\160\162\x6f\143\164\x6f\137\x63\141\160\164\x75\x72\x65\137\x69\156\164\145\x72\166\x61\154\163");
        foreach ($i1 as $Zd) {
            $Kw[$Zd] = $ak;
            CC:
        }
        A3:
        if (empty($wv)) {
            goto v6;
        }
        $ZB = json_decode($wv, true);
        $K2 = array_diff_key($ZB, $Kw);
        $Kw += $K2;
        v6:
        $ix = wp_json_encode($Kw);
        update_site_option("\x6d\x6f\x5f\160\162\157\x63\164\157\137\143\141\160\x74\165\x72\145\137\151\x6e\x74\x65\162\x76\x61\154\x73", $ix);
        UR:
        ZG:
        if (!$yL->mo_procto_validate_user_plan()) {
            goto Zb;
        }
        if (isset($_POST["\x76\x65\x72\151\x66\x79\137\x73\164\x75\144\x65\156\x74\x5f\x66\141\143\x65"])) {
            goto F5;
        }
        get_site_option("\155\157\137\x76\x65\162\x69\146\x79\137\x73\164\165\144\x65\x6e\x74\137\x66\141\x63\x65") ? update_site_option("\155\157\x5f\x76\145\x72\151\146\171\137\x73\164\x75\x64\145\x6e\164\137\x66\141\x63\x65", array_diff(get_site_option("\x6d\157\x5f\166\145\x72\151\146\x79\x5f\163\x74\165\144\x65\x6e\164\x5f\146\x61\143\x65"), $i1)) : update_site_option("\x6d\x6f\137\x76\145\162\151\x66\171\137\x73\164\165\144\x65\156\164\x5f\146\x61\x63\x65", array());
        goto un;
        F5:
        get_site_option("\x6d\157\x5f\x76\x65\162\151\146\171\x5f\163\x74\165\x64\x65\156\164\137\146\141\143\x65") ? update_site_option("\155\157\137\166\x65\162\x69\146\171\x5f\x73\x74\x75\144\x65\156\164\x5f\x66\141\x63\x65", array_unique(array_merge(get_site_option("\x6d\x6f\137\166\x65\162\151\x66\x79\x5f\163\x74\165\x64\x65\x6e\x74\x5f\146\x61\143\145"), $i1))) : update_site_option("\155\157\x5f\x76\x65\x72\x69\146\x79\137\163\164\x75\144\145\156\164\x5f\146\x61\143\x65", $i1);
        un:
        if (isset($_POST["\x65\x6e\141\142\154\145\137\146\x61\x63\x65\x5f\x72\x65\x63\157\147\156\151\x74\x69\x6f\156"])) {
            goto ns;
        }
        get_site_option("\x6d\x6f\137\x65\x6e\x61\x62\154\x65\137\x66\141\143\x65\x5f\162\145\x63\157\147\156\x69\164\x69\x6f\x6e") ? update_site_option("\155\x6f\137\145\x6e\141\142\154\x65\x5f\x66\141\143\x65\137\162\145\143\x6f\147\x6e\x69\x74\151\157\156", array_diff(get_site_option("\x6d\157\137\x65\x6e\141\x62\154\x65\x5f\x66\x61\x63\145\137\162\145\x63\157\x67\156\151\x74\x69\157\156"), $i1)) : update_site_option("\155\x6f\x5f\x65\x6e\x61\x62\154\145\x5f\146\141\143\x65\x5f\x72\145\x63\x6f\147\156\x69\x74\x69\x6f\156", array());
        goto mR;
        ns:
        get_site_option("\155\x6f\x5f\x65\x6e\x61\142\x6c\x65\137\x66\141\143\x65\x5f\162\145\143\157\147\x6e\x69\x74\151\x6f\156") ? update_site_option("\x6d\x6f\x5f\x65\x6e\141\x62\x6c\145\x5f\x66\141\x63\x65\x5f\162\x65\x63\x6f\147\x6e\151\164\x69\x6f\156", array_unique(array_merge(get_site_option("\x6d\x6f\137\145\156\x61\x62\x6c\145\x5f\146\x61\x63\145\x5f\162\145\x63\157\147\156\x69\x74\x69\x6f\156"), $i1))) : update_site_option("\x6d\157\137\x65\156\141\x62\154\145\137\146\141\x63\x65\137\162\x65\x63\x6f\x67\x6e\151\x74\151\157\156", $i1);
        get_site_option("\155\157\x5f\166\x65\162\151\x66\171\x5f\163\x74\165\x64\145\156\x74\x5f\146\x61\x63\145") ? update_site_option("\155\157\137\166\145\x72\151\146\x79\137\163\x74\165\144\x65\x6e\164\137\x66\141\x63\145", array_unique(array_merge(get_site_option("\155\x6f\137\x76\x65\162\151\146\x79\137\163\x74\x75\x64\x65\x6e\164\x5f\146\x61\x63\x65"), $i1))) : update_site_option("\x6d\x6f\137\166\145\162\151\146\x79\137\x73\x74\165\x64\145\x6e\x74\137\146\x61\143\x65", $i1);
        mR:
        if (isset($_POST["\x6f\142\x6a\145\143\x74\137\144\x65\x74\x65\143\x74\151\x6f\156"])) {
            goto T0;
        }
        get_site_option("\x6d\157\x5f\157\142\x6a\145\x63\164\x5f\144\145\x74\x65\x63\x74\151\x6f\x6e") ? update_site_option("\155\x6f\137\157\142\152\x65\x63\164\x5f\x64\x65\x74\x65\x63\x74\151\157\x6e", array_diff(get_site_option("\155\x6f\137\x6f\x62\x6a\145\x63\164\137\144\145\x74\145\x63\x74\x69\157\x6e"), $i1)) : update_site_option("\x6d\x6f\x5f\x6f\142\x6a\x65\143\164\x5f\x64\145\164\145\143\x74\x69\x6f\x6e", array());
        goto VF;
        T0:
        get_site_option("\155\157\x5f\x6f\x62\x6a\145\x63\x74\x5f\x64\x65\164\x65\x63\x74\x69\157\156") ? update_site_option("\x6d\157\x5f\x6f\142\152\145\x63\164\137\144\145\164\x65\143\x74\x69\x6f\156", array_unique(array_merge(get_site_option("\155\x6f\137\x6f\x62\152\x65\143\x74\137\144\x65\164\x65\x63\x74\151\157\x6e"), $i1))) : update_site_option("\x6d\157\137\157\142\152\145\143\164\x5f\x64\x65\x74\145\x63\x74\x69\x6f\156", $i1);
        VF:
        if (isset($_POST["\145\156\x61\x62\x6c\x65\137\x76\x69\144\x65\x6f\x5f\162\145\143\x6f\162\x64\151\156\x67"])) {
            goto kb;
        }
        get_site_option("\155\x6f\137\145\156\x61\x62\x6c\x65\x5f\x76\x69\144\x65\x6f\137\162\145\143\x6f\x72\x64") ? update_site_option("\155\157\137\x65\x6e\x61\x62\x6c\145\137\166\x69\x64\x65\x6f\137\x72\145\x63\x6f\162\144", array_diff(get_site_option("\155\157\x5f\145\156\141\142\x6c\145\x5f\x76\151\144\145\157\x5f\162\145\x63\x6f\x72\x64"), $i1)) : update_site_option("\x6d\x6f\x5f\145\x6e\x61\142\154\145\x5f\x76\x69\144\145\x6f\137\162\x65\x63\x6f\162\144", array());
        goto Ph;
        kb:
        get_site_option("\x6d\157\x5f\145\156\141\x62\154\145\x5f\166\151\144\x65\x6f\x5f\x72\145\143\x6f\162\x64") ? update_site_option("\155\157\137\x65\x6e\141\x62\x6c\145\137\x76\x69\144\145\x6f\137\x72\x65\143\x6f\162\144", array_unique(array_merge(get_site_option("\155\x6f\137\145\x6e\x61\142\154\x65\x5f\166\x69\144\145\x6f\x5f\x72\145\x63\x6f\x72\x64"), $i1))) : update_site_option("\x6d\157\x5f\x65\156\x61\x62\154\x65\x5f\x76\151\144\145\157\x5f\x72\145\x63\x6f\162\x64", $i1);
        if (!isset($_POST["\x73\145\x6c\145\143\x74\137\x76\x69\x64\x65\x6f\137\x71\x75\141\x6c\151\164\x79"])) {
            goto qs;
        }
        $zp = sanitize_text_field(wp_unslash($_POST["\x73\x65\154\x65\x63\x74\137\x76\151\144\x65\157\137\161\x75\141\154\x69\164\x79"]));
        $qq = array();
        $JN = get_option("\155\x6f\x5f\166\151\144\x65\157\137\161\x75\141\154\x69\164\x79");
        foreach ($i1 as $Zd) {
            $qq[$Zd] = $zp;
            lv:
        }
        V1:
        if (empty($JN)) {
            goto xh;
        }
        $ZB = json_decode($JN, true);
        $Kc = array_diff_key($ZB, $qq);
        $qq += $Kc;
        xh:
        $ix = wp_json_encode($qq);
        update_site_option("\155\x6f\x5f\166\x69\144\145\157\137\x71\x75\141\x6c\x69\164\x79", $ix);
        qs:
        Ph:
        Zb:
        do_action("\160\x72\157\143\x74\x6f\x5f\x73\x68\157\x77\137\155\x65\163\x73\x61\x67\x65", "\123\x65\x74\164\151\156\147\x73\x20\163\x61\166\x65\144\x2e", "\123\125\x43\103\105\x53\123");
        dR:
        b8:
        include plugin_dir_path(__FILE__) . "\160\141\x72\x74\x69\141\x6c\163" . DIRECTORY_SEPARATOR . "\155\x6f\x2d\x70\x72\x6f\143\x74\x6f\x2d\x63\157\x6e\x74\x72\157\x6c\154\145\x72\x2e\160\x68\x70";
    }
    public function mo_procto_account()
    {
        $WO = new Proctoring_For_Lms_Account();
        $WO->account();
    }
    public function mo_procto_view_detail_report()
    {
        if (!(isset($_POST["\156\x6f\156\143\145"]) && wp_verify_nonce(sanitize_text_field(wp_unslash($_POST["\156\x6f\156\143\x65"])), "\155\x6f\55\160\162\157\x63\x74\157\55\141\152\x61\170\55\156\x6f\156\143\x65"))) {
            goto bY;
        }
        $kv = isset($_POST["\x71\x75\x69\x7a\137\x69\x64"]) ? sanitize_text_field(wp_unslash($_POST["\161\165\151\x7a\137\151\144"])) : '';
        $go = isset($_POST["\x75\x73\x65\x72\x5f\151\x64"]) ? sanitize_text_field(wp_unslash($_POST["\165\163\145\162\x5f\x69\x64"])) : '';
        $oq = isset($_POST["\161\165\151\172\x5f\156\141\155\x65"]) ? sanitize_text_field(wp_unslash($_POST["\161\x75\151\x7a\x5f\x6e\x61\x6d\x65"])) : '';
        $QY = '';
        $rQ = "\x74\x61\x62\x5f\x73\167\x69\x74\143\150\137" . $kv;
        $MW = "\151\x73\x5f\x71\165\x69\172\x5f\x73\164\141\162\164\145\x64\x5f" . $kv;
        $hw = (int) get_user_meta($go, $rQ, true);
        $nW = get_user_meta($go, $MW, true);
        $eD = (int) get_user_meta($go, "\151\x73\x5f\161\x75\151\172\137\x73\165\142\155\x69\x74\164\x65\x64\x5f" . $kv, true);
        $Nl = (int) get_user_meta($go, "\x66\141\x63\145\x5f\x6e\157\x74\x5f\x64\x65\164\x65\x63\x74\145\144\137" . $kv, true);
        $aV = (int) get_user_meta($go, "\x75\x6e\x69\144\x65\156\x74\151\x66\x69\145\144\137\146\141\143\x65\x5f\144\x65\164\145\x63\x74\x65\144\x5f" . $kv, true);
        $pJ = (int) get_user_meta($go, "\x6d\x75\x6c\x74\x69\160\x6c\145\137\160\x65\162\x73\157\156\x73\x5f\144\145\x74\x65\143\164\x65\144\x5f" . $kv, true);
        $fF = (int) get_user_meta($go, "\165\156\141\x75\164\150\x6f\162\151\x7a\x65\144\x5f\x6f\142\152\x65\143\164\137\x64\x65\164\x65\x63\164\x65\144\x5f" . $kv, true);
        $AO = wp_upload_dir();
        $xz = $AO["\142\x61\163\x65\144\x69\x72"] . DIRECTORY_SEPARATOR . $kv . DIRECTORY_SEPARATOR . get_user_by("\x69\144", $go)->user_email . DIRECTORY_SEPARATOR . "\117\x66\146\154\151\x6e\x65\x55\160\154\x6f\141\144";
        $JP = $AO["\142\141\x73\145\144\151\x72"] . DIRECTORY_SEPARATOR . $kv . DIRECTORY_SEPARATOR . get_user_by("\151\x64", $go)->user_email . DIRECTORY_SEPARATOR . "\111\155\x61\x67\x65\x20\115\157\156\x69\x74\x6f\x72\x69\x6e\147";
        ob_start();
        include plugin_dir_path(__FILE__) . "\x70\141\162\x74\x69\x61\x6c\163" . DIRECTORY_SEPARATOR . "\155\x6f\55\x70\x72\x6f\143\164\x6f\55\x64\x65\x74\x61\151\154\x2d\x72\x65\x70\157\162\164\x2e\160\150\160";
        $jg = ob_get_clean();
        $QY .= $jg;
        wp_send_json($QY);
        bY:
    }
    public function mo_procto_view_report()
    {
        if (isset($_POST["\x6e\157\x6e\x63\x65"]) && wp_verify_nonce(sanitize_text_field(wp_unslash($_POST["\x6e\x6f\156\x63\145"])), "\x6d\157\x2d\160\x72\157\143\x74\157\55\x61\152\141\170\55\x6e\x6f\156\143\145")) {
            goto u2;
        }
        wp_send_json("\123\157\155\145\x74\150\x69\x6e\147\x20\x77\145\x6e\164\40\x77\x72\157\x6e\x67\56");
        goto bT;
        u2:
        if (isset($_POST["\x64\x65\154\x65\164\145\137\x76\151\x64\x65\157"])) {
            goto jc;
        }
        if (isset($_POST["\x64\145\x6c\x65\x74\145\x5f\x69\155\141\147\x65\x73"])) {
            goto Db;
        }
        if (isset($_POST["\154\151\166\145\x5f\163\164\162\x65\141\155"])) {
            goto bI;
        }
        $kv = isset($_POST["\161\x75\151\x7a\137\151\144"]) ? sanitize_text_field(wp_unslash($_POST["\161\165\151\x7a\x5f\151\144"])) : '';
        $m_ = get_users(array("\x6d\x65\x74\141\137\x6b\x65\171" => "\x69\163\x5f\161\165\151\x7a\137\x73\x74\141\162\x74\145\144\137" . $kv));
        $QY = '';
        $AO = wp_upload_dir();
        $MW = "\151\x73\x5f\x71\x75\x69\x7a\137\163\164\x61\162\x74\x65\x64\137" . $kv;
        foreach ($m_ as $user) {
            $nW = get_user_meta($user->ID, $MW, true);
            $eD = (int) get_user_meta($user->ID, "\151\x73\x5f\161\165\x69\x7a\137\x73\165\x62\155\151\x74\x74\145\x64\137" . $kv, true);
            if (!($nW < $eD)) {
                goto eK;
            }
            $nW = $eD + $nW;
            update_user_meta($user->ID, $MW, $nW);
            eK:
            $QY .= "\x3c\x74\162\x3e\x3c\164\144\76" . esc_html($user->user_login) . "\40\74\x2f\x74\144\x3e\74\164\x64\x3e" . esc_html($user->user_email) . "\x3c\x2f\164\144\76";
            $Aw = $AO["\x62\141\x73\145\x64\151\162"] . DIRECTORY_SEPARATOR . $kv . DIRECTORY_SEPARATOR . $user->user_email . DIRECTORY_SEPARATOR . "\146\141\143\145\x2d\151\155\141\147\x65\56\x70\156\147";
            $W_ = $AO["\142\x61\163\x65\144\x69\x72"] . DIRECTORY_SEPARATOR . $kv . DIRECTORY_SEPARATOR . $user->user_email . DIRECTORY_SEPARATOR . "\x69\144\55\151\x6d\141\147\145\56\160\x6e\x67";
            if (file_exists($Aw) || file_exists($W_)) {
                goto JK;
            }
            $QY .= "\74\164\144\x3e\x4e\x6f\x74\x20\x41\x76\x61\x69\x6c\x61\x62\x6c\x65\74\x2f\x74\x64\x3e";
            goto P8;
            JK:
            $QY .= "\74\x74\x64\x20\x63\154\x61\x73\x73\x3d\x27\x6d\157\137\160\162\157\143\164\x6f\137\151\x6d\141\x67\145\137\x6c\x69\x6e\x6b\47\x3e\74\142\165\164\164\x6f\156\x20\x20\x63\154\141\163\163\x3d\x27\x62\x74\x6e\40\142\x74\x6e\55\160\162\151\x6d\x61\162\x79\40\166\151\145\x77\137\x69\144\x20\155\157\x2d\160\x72\x6f\143\x74\x6f\55\162\145\x70\x6f\162\x74\x2d\x62\164\156\163\47\x20\164\171\160\x65\x3d\47\x62\x75\x74\x74\x6f\156\x27\40\166\x61\x6c\165\x65\75\x27" . esc_attr($user->user_email) . "\47\76\126\x69\x65\x77\74\x2f\x62\165\x74\164\157\x6e\76\x3c\x2f\164\x64\x3e";
            P8:
            $ni = new Proctoring_For_Lms_Account();
            if (!$ni->mo_procto_validate_user_plan()) {
                goto kt;
            }
            $QY .= "\x3c\164\x64\x20\143\154\x61\x73\x73\75\x27\x6d\x6f\x5f\x70\162\157\143\x74\157\137\166\x69\x64\145\157\x5f\x6c\151\156\153\47\76\74\x62\165\164\x74\157\156\x20\x20\x63\x6c\x61\163\x73\75\47\166\x69\145\x77\137\x76\151\144\145\157\x20\142\164\x6e\x20\142\x74\x6e\x2d\157\165\164\x6c\x69\x6e\145\x2d\160\162\151\155\x61\162\171\x20\155\x6f\x2d\x70\162\157\143\164\157\x2d\162\145\x70\x6f\162\x74\x2d\x62\x74\x6e\163\47\40\164\x79\x70\x65\x3d\47\142\x75\164\x74\157\x6e\47\40\166\x61\154\165\145\x3d\x27" . esc_attr($user->user_email) . "\47\x3e\x77\141\164\143\150\74\x2f\142\x75\164\164\157\156\76\x3c\x2f\164\x64\x3e";
            kt:
            $QY .= "\74\x74\144\x3e\74\142\x75\x74\164\157\156\x20\40\143\x6c\141\x73\x73\75\47\142\x74\156\x20\x62\x74\156\55\160\162\x69\x6d\x61\x72\x79\x20\166\x69\x65\167\137\144\x65\x74\x61\x69\154\40\x6d\157\55\x70\x72\157\143\x74\157\55\162\x65\x70\157\162\x74\55\142\164\x6e\x73\47\x20\164\171\160\x65\75\47\142\165\164\164\x6f\x6e\47\x20\166\x61\x6c\165\145\x3d\x27" . esc_attr($user->ID) . "\x27\x3e\126\x69\145\x77\40\x52\x65\160\157\162\x74\74\57\142\x75\164\x74\x6f\156\x3e\74\x2f\x74\x64\x3e\x3c\x2f\x74\x72\76";
            YS:
        }
        Gy:
        wp_send_json($QY);
        goto I8;
        jc:
        $kv = isset($_POST["\x71\165\x69\x7a\137\151\144"]) ? sanitize_text_field(wp_unslash($_POST["\161\165\x69\172\x5f\151\144"])) : '';
        $w5 = isset($_POST["\145\x6d\141\151\x6c"]) ? sanitize_text_field(wp_unslash($_POST["\145\x6d\141\x69\x6c"])) : '';
        $AO = wp_upload_dir();
        $Al = $AO["\142\x61\163\x65\x64\x69\162"] . DIRECTORY_SEPARATOR . $kv . DIRECTORY_SEPARATOR . $w5 . DIRECTORY_SEPARATOR . "\x70\162\x6f\143\164\x6f\x72\151\156\x67\56\x6d\160\64";
        $w9 = $AO["\x62\141\163\145\x64\151\x72"] . DIRECTORY_SEPARATOR . $kv . DIRECTORY_SEPARATOR . $w5 . DIRECTORY_SEPARATOR . "\x70\162\157\143\x74\157\x72\x69\x6e\147\x2e\x77\145\x62\x6d";
        $tx = false;
        if (file_exists($Al)) {
            goto Fy;
        }
        if (file_exists($w9)) {
            goto SD;
        }
        goto Fz;
        Fy:
        $tx = unlink($Al);
        goto Fz;
        SD:
        $tx = unlink($w9);
        Fz:
        $tx ? wp_send_json("\x73\x75\x63\x63\145\x73\163") : wp_send_json("\145\162\162\157\x72");
        goto I8;
        Db:
        $kv = isset($_POST["\161\x75\x69\x7a\x5f\151\144"]) ? sanitize_text_field(wp_unslash($_POST["\x71\x75\151\x7a\x5f\x69\144"])) : '';
        $w5 = isset($_POST["\x65\x6d\x61\x69\x6c"]) ? sanitize_text_field(wp_unslash($_POST["\145\155\141\x69\x6c"])) : '';
        $user = get_user_by("\x65\155\x61\x69\x6c", $w5);
        $uB = "\151\163\x5f\151\144\x65\x6e\164\x69\x66\x69\145\144\x5f\146\141\x63\x65" . $kv;
        $R2 = "\151\163\137\x69\144\x65\x6e\164\x69\146\151\x65\144\137\151\144" . $kv;
        $AO = wp_upload_dir();
        $Aw = $AO["\142\141\x73\145\144\x69\162"] . DIRECTORY_SEPARATOR . $kv . DIRECTORY_SEPARATOR . $w5 . DIRECTORY_SEPARATOR . "\146\x61\143\x65\x2d\x69\x6d\141\147\145\x2e\x70\156\147";
        $W_ = $AO["\x62\x61\x73\145\144\x69\162"] . DIRECTORY_SEPARATOR . $kv . DIRECTORY_SEPARATOR . $w5 . DIRECTORY_SEPARATOR . "\151\144\55\151\155\141\x67\145\x2e\160\156\147";
        $tx = false;
        if (!file_exists($Aw)) {
            goto YV;
        }
        unlink($Aw);
        update_user_meta($user->ID, $uB, false);
        $tx = true;
        YV:
        if (!file_exists($W_)) {
            goto DB;
        }
        unlink($W_);
        update_user_meta($user->ID, $R2, false);
        $tx = true;
        DB:
        $tx ? wp_send_json("\163\165\143\x63\145\163\163") : wp_send_json("\x65\162\162\157\162");
        goto I8;
        bI:
        $kv = isset($_POST["\161\165\x69\172\x5f\151\144"]) ? sanitize_text_field(wp_unslash($_POST["\161\x75\x69\x7a\137\x69\144"])) : '';
        $m_ = get_users(array("\155\x65\x74\x61\137\153\x65\171" => "\x6c\151\166\x65\x5f\x73\x74\162\x65\141\x6d\137\x69\144\137" . $kv));
        $el = "\154\151\x76\x65\137\163\x74\162\x65\x61\155\x5f\151\x64\x5f" . $kv;
        $f1 = array();
        foreach ($m_ as $user) {
            $f1[$user->ID]["\x69\x64"] = $user->{$el};
            $f1[$user->ID]["\156\141\x6d\145"] = $user->data->user_login;
            YZ:
        }
        mD:
        wp_send_json($f1);
        I8:
        bT:
    }
    public function custom_end_test_action()
    {
        if (!(isset($_POST["\156\x6f\156\x63\x65"]) && wp_verify_nonce(sanitize_text_field(wp_unslash($_POST["\156\157\156\x63\x65"])), "\155\x6f\55\160\x72\x6f\143\x74\157\55\x61\x6a\x61\170\55\x6e\157\x6e\143\x65"))) {
            goto SI;
        }
        $kv = isset($_POST["\x71\x75\151\172\x5f\151\144"]) ? sanitize_text_field(wp_unslash($_POST["\161\x75\151\x7a\x5f\x69\x64"])) : '';
        $VT = isset($_POST["\165\163\x65\162\x5f\156\141\155\x65"]) ? sanitize_text_field(wp_unslash($_POST["\x75\x73\x65\x72\137\x6e\x61\155\x65"])) : '';
        $el = "\x61\144\x6d\x69\x6e\137\x65\x6e\144\145\x64\137\x74\x65\163\164\137" . $kv;
        $user = get_user_by("\x6c\157\x67\x69\x6e", $VT);
        update_user_meta($user->ID, $el, 1);
        SI:
    }
    public function mo_procto_specific_settings()
    {
        if (!(isset($_POST["\156\157\x6e\143\x65"]) && wp_verify_nonce(sanitize_text_field(wp_unslash($_POST["\156\157\x6e\x63\145"])), "\155\157\55\160\162\x6f\143\x74\157\x2d\141\152\141\170\x2d\x6e\x6f\156\x63\x65"))) {
            goto od;
        }
        $i1 = isset($_POST["\x71\x75\151\x7a\137\x69\144"]) ? array_map("\163\x61\156\x69\x74\x69\x7a\x65\137\164\x65\x78\x74\x5f\146\x69\x65\154\144", wp_unslash($_POST["\x71\165\x69\x7a\137\x69\144"])) : array();
        $QY = array();
        if (count($i1) && is_array(get_site_option("\x6d\157\x5f\x65\x6e\x61\142\154\145\x5f\160\162\157\143\164\x6f\x72\151\x6e\147")) && array_intersect($i1, get_site_option("\x6d\x6f\137\145\x6e\x61\x62\154\145\x5f\x70\162\157\143\164\157\x72\151\156\147")) == $i1) {
            goto S2;
        }
        $QY["\155\157\137\x65\x6e\x61\x62\x6c\x65\137\160\162\157\143\164\x6f\162\x69\156\x67"] = false;
        goto bN;
        S2:
        $QY["\155\157\137\x65\156\141\x62\x6c\x65\x5f\160\162\157\x63\x74\x6f\x72\x69\x6e\x67"] = true;
        bN:
        if (count($i1) && is_array(get_site_option("\x6d\x6f\137\x72\x65\163\x74\x72\151\143\164\137\x74\x61\x62\137\x73\167\x69\x74\x63\x68")) && array_intersect($i1, get_site_option("\x6d\157\137\162\145\x73\164\162\x69\143\164\x5f\x74\x61\x62\137\163\x77\x69\x74\x63\150")) == $i1) {
            goto tP;
        }
        $QY["\x72\x65\163\x74\162\151\x63\x74\x5f\x74\x61\142\x5f\x73\x77\151\x74\x63\150"] = false;
        goto Ru;
        tP:
        $QY["\x72\x65\x73\x74\162\151\143\164\x5f\x74\x61\142\137\163\x77\x69\164\143\x68"] = true;
        Ru:
        if (count($i1) && is_array(get_site_option("\155\157\x5f\162\145\163\x74\x72\x69\x63\164\x5f\x69\156\x73\160\145\x63\164\x5f\142\x72\157\167\x73\x65\162")) && array_intersect($i1, get_site_option("\x6d\x6f\137\162\145\x73\164\162\x69\143\164\137\151\156\x73\x70\x65\143\164\137\142\162\x6f\x77\x73\x65\162")) == $i1) {
            goto Vg;
        }
        $QY["\x72\x65\163\164\x72\x69\x63\x74\137\x69\x6e\163\x70\145\x63\x74\137\x62\x72\157\x77\163\x65\162"] = false;
        goto FR;
        Vg:
        $QY["\162\145\163\x74\x72\x69\143\x74\137\151\156\163\x70\x65\143\164\137\x62\x72\157\x77\163\x65\x72"] = true;
        FR:
        if (count($i1) && is_array(get_site_option("\155\x6f\x5f\x64\x69\x73\141\x62\154\x65\x5f\x6d\157\x75\163\145\x5f\162\x69\x67\x68\164\x5f\142\165\164\164\x6f\x6e")) && array_intersect($i1, get_site_option("\155\x6f\137\x64\151\x73\x61\142\x6c\x65\x5f\x6d\x6f\x75\x73\145\137\x72\x69\x67\x68\164\x5f\x62\165\164\164\x6f\156")) == $i1) {
            goto y2;
        }
        $QY["\144\x69\163\x61\142\154\x65\137\155\157\x75\163\x65\x5f\x72\x69\x67\150\164\137\x62\165\x74\164\x6f\x6e"] = false;
        goto Og;
        y2:
        $QY["\x64\x69\x73\x61\142\154\145\x5f\155\x6f\x75\163\x65\x5f\162\x69\147\x68\x74\x5f\142\165\x74\164\x6f\156"] = true;
        Og:
        if (count($i1) && is_array(get_site_option("\x6d\157\x5f\x63\157\x6d\160\154\145\x74\x65\x5f\154\157\x63\153")) && array_intersect($i1, get_site_option("\155\x6f\137\143\x6f\155\160\x6c\145\164\x65\x5f\154\157\x63\153")) == $i1) {
            goto I1;
        }
        $QY["\143\157\x6d\x70\154\145\x74\145\137\x6c\157\143\x6b"] = false;
        goto jj;
        I1:
        $QY["\143\157\x6d\160\x6c\x65\x74\145\x5f\x6c\157\x63\x6b"] = true;
        jj:
        if (!empty(get_site_option("\x6d\157\137\164\141\142\x5f\155\141\170\137\167\141\162\156\x69\156\x67")) && 1 === count($i1)) {
            goto Ql;
        }
        $QY["\x6d\157\137\x74\141\142\137\155\x61\170\x5f\167\141\162\156\151\x6e\147"] = 0;
        goto jx;
        Ql:
        $lT = json_decode(get_site_option("\155\157\x5f\164\x61\x62\x5f\155\141\170\137\x77\141\x72\x6e\x69\156\147"), true);
        foreach ($i1 as $Gg => $Zd) {
            if (!array_key_exists($Zd, $lT)) {
                goto XI;
            }
            $QY["\x6d\x6f\137\x74\x61\x62\x5f\155\141\170\137\167\x61\162\156\x69\156\x67"] = intval($lT[$Zd]);
            XI:
            xY:
        }
        yi:
        jx:
        if (count($i1) && is_array(get_site_option("\x6d\x6f\137\145\156\x61\142\x6c\x65\x5f\151\x6d\x61\x67\145\137\155\157\x6e\x69\x74\x6f\162\151\156\x67")) && array_intersect($i1, get_site_option("\155\157\x5f\x65\x6e\141\142\154\145\x5f\151\x6d\141\147\x65\137\x6d\157\x6e\x69\x74\x6f\162\x69\x6e\x67")) == $i1) {
            goto ZW;
        }
        $QY["\145\x6e\141\142\154\145\x5f\151\155\141\147\145\x5f\155\157\156\x69\x74\x6f\x72\x69\156\x67"] = false;
        goto a7;
        ZW:
        $QY["\x65\156\141\x62\x6c\145\x5f\151\x6d\141\x67\x65\137\155\157\156\151\x74\x6f\162\x69\156\147"] = true;
        a7:
        if (!empty(get_site_option("\155\157\137\160\162\157\x63\x74\157\137\143\141\x70\164\165\x72\x65\x5f\x69\156\x74\145\162\x76\141\154\163")) && 1 === count($i1)) {
            goto Mz;
        }
        $QY["\x6d\157\137\x70\162\x6f\143\x74\x6f\137\143\141\x70\164\x75\x72\x65\137\x69\156\x74\145\162\166\x61\154"] = 0.5;
        goto ni;
        Mz:
        $ke = json_decode(get_site_option("\155\157\x5f\160\x72\157\x63\164\157\137\x63\141\160\x74\165\162\x65\x5f\x69\156\x74\145\162\x76\141\x6c\163"), true);
        foreach ($i1 as $Gg => $Zd) {
            if (!array_key_exists($Zd, $ke)) {
                goto yp;
            }
            $QY["\155\x6f\137\x70\162\157\x63\164\157\137\143\x61\x70\164\x75\162\145\x5f\151\x6e\164\x65\162\x76\x61\154"] = floatval($ke[$Zd]);
            yp:
            gu:
        }
        Sp:
        ni:
        if (count($i1) && is_array(get_site_option("\x6d\x6f\x5f\x76\145\x72\x69\x66\171\137\x73\164\x75\x64\x65\x6e\164\x5f\146\x61\x63\145")) && array_intersect($i1, get_site_option("\155\157\x5f\x76\x65\x72\151\146\x79\x5f\163\164\x75\x64\x65\x6e\164\137\x66\x61\x63\x65")) == $i1) {
            goto pj;
        }
        $QY["\166\145\x72\151\146\x79\137\x73\164\x75\x64\145\156\164\x5f\146\141\x63\145"] = false;
        goto MF;
        pj:
        $QY["\166\145\x72\151\x66\171\137\x73\164\165\144\145\156\164\137\146\x61\x63\145"] = true;
        MF:
        if (count($i1) && is_array(get_site_option("\x6d\157\x5f\164\145\x78\x74\x5f\x64\151\x73\x61\x62\154\x65")) && array_intersect($i1, get_site_option("\x6d\x6f\137\164\145\x78\x74\x5f\144\151\x73\x61\142\x6c\x65")) == $i1) {
            goto th;
        }
        $QY["\x74\x65\x78\x74\137\144\151\x73\141\142\x6c\x65"] = false;
        goto h1;
        th:
        $QY["\164\x65\x78\x74\137\x64\151\x73\141\x62\x6c\x65"] = true;
        h1:
        if (count($i1) && is_array(get_site_option("\x6d\x6f\137\145\x6e\141\x62\x6c\145\x5f\x6c\151\166\145\x5f\166\151\144\145\157")) && array_intersect($i1, get_site_option("\155\157\137\145\x6e\x61\x62\154\145\137\x6c\151\x76\x65\137\x76\x69\x64\x65\157")) == $i1) {
            goto pa;
        }
        $QY["\x65\x6e\141\142\154\x65\x5f\154\151\166\x65\137\166\151\x64\145\157"] = false;
        goto vk;
        pa:
        $QY["\x65\156\x61\142\x6c\x65\x5f\154\151\166\x65\137\166\151\144\x65\157"] = true;
        vk:
        if (count($i1) && is_array(get_site_option("\155\x6f\137\143\x61\x70\x74\x75\162\x65\x5f\x73\x74\165\144\145\x6e\164\137\111\104")) && array_intersect($i1, get_site_option("\155\x6f\x5f\143\141\x70\164\165\162\x65\137\x73\x74\x75\144\x65\156\164\137\111\x44")) == $i1) {
            goto On;
        }
        $QY["\x63\x61\160\164\165\x72\x65\x5f\163\164\165\144\x65\x6e\x74\137\x49\104"] = false;
        goto Xq;
        On:
        $QY["\x63\x61\160\x74\x75\x72\145\x5f\163\x74\x75\144\x65\156\164\x5f\111\x44"] = true;
        Xq:
        if (count($i1) && is_array(get_site_option("\155\x6f\x5f\143\141\x70\x74\x75\162\x65\137\x73\x74\165\144\x65\156\x74\137\146\x61\143\145")) && array_intersect($i1, get_site_option("\155\157\x5f\x63\141\x70\164\165\x72\x65\137\x73\x74\165\144\145\156\164\x5f\146\141\143\x65")) == $i1) {
            goto yD;
        }
        $QY["\143\x61\x70\164\165\x72\x65\137\163\164\x75\144\x65\156\164\137\x66\141\x63\x65"] = false;
        goto Wm;
        yD:
        $QY["\x63\x61\160\164\x75\162\x65\137\163\164\x75\144\145\x6e\x74\x5f\x66\x61\x63\145"] = true;
        Wm:
        $yL = new Proctoring_For_Lms_Account();
        if (!$yL->mo_procto_validate_user_plan()) {
            goto Ds;
        }
        if (count($i1) && is_array(get_site_option("\155\157\x5f\x65\156\x61\142\154\145\x5f\166\x69\144\x65\157\137\162\145\143\157\x72\144")) && array_intersect($i1, get_site_option("\155\157\x5f\145\x6e\x61\142\154\x65\137\166\151\144\145\157\137\x72\145\143\157\x72\144")) == $i1) {
            goto y8;
        }
        $QY["\145\156\141\x62\154\x65\137\166\x69\144\145\157\137\x72\145\143\x6f\162\x64\x69\x6e\147"] = false;
        goto s5;
        y8:
        $QY["\145\x6e\141\x62\x6c\x65\x5f\x76\x69\144\x65\157\137\162\x65\x63\157\162\144\x69\x6e\147"] = true;
        s5:
        if (!empty(get_site_option("\x6d\157\137\x76\151\x64\145\x6f\x5f\x71\165\x61\x6c\x69\x74\171")) && 1 === count($i1)) {
            goto cc;
        }
        $QY["\x73\x65\154\145\143\x74\137\x76\x69\x64\145\x6f\137\161\x75\141\154\x69\164\171"] = 1000000;
        goto HD;
        cc:
        $rb = json_decode(get_site_option("\155\157\x5f\x76\x69\x64\145\157\137\161\x75\141\154\x69\164\x79"), true);
        foreach ($i1 as $Gg => $Zd) {
            if (!array_key_exists($Zd, $rb)) {
                goto pB;
            }
            $QY["\163\145\154\x65\x63\164\137\x76\151\144\x65\157\137\x71\165\x61\x6c\x69\164\171"] = intval($rb[$Zd]);
            pB:
            Am:
        }
        no:
        HD:
        if (count($i1) && is_array(get_site_option("\x6d\x6f\x5f\x65\156\141\142\154\x65\x5f\146\141\143\x65\137\x72\145\143\157\147\156\151\x74\151\x6f\156")) && array_intersect($i1, get_site_option("\155\157\x5f\145\156\x61\142\x6c\145\137\146\x61\143\145\x5f\x72\x65\143\x6f\x67\x6e\151\164\151\157\x6e")) == $i1) {
            goto OU;
        }
        $QY["\x65\x6e\x61\142\154\x65\137\x66\141\143\145\x5f\x72\x65\x63\x6f\x67\156\151\164\x69\157\x6e"] = false;
        goto Jb;
        OU:
        $QY["\x65\156\x61\x62\154\x65\137\x66\x61\x63\145\137\162\145\x63\157\x67\x6e\x69\x74\151\x6f\156"] = true;
        $QY["\143\141\160\x74\165\162\x65\137\163\x74\x75\x64\x65\x6e\164\x5f\146\141\143\x65"] = true;
        Jb:
        if (count($i1) && is_array(get_site_option("\x6d\x6f\x5f\157\142\x6a\145\143\164\x5f\144\145\164\x65\x63\x74\151\x6f\156")) && array_intersect($i1, get_site_option("\x6d\157\137\157\142\x6a\x65\x63\164\137\x64\x65\164\145\143\x74\x69\157\x6e")) == $i1) {
            goto ON;
        }
        $QY["\157\x62\x6a\145\x63\x74\x5f\x64\x65\164\145\x63\164\151\157\x6e"] = false;
        goto IS;
        ON:
        $QY["\x6f\142\x6a\145\x63\164\137\144\145\x74\x65\143\164\x69\157\156"] = true;
        IS:
        Ds:
        wp_send_json($QY);
        od:
    }
    public function mo_procto_support()
    {
        if (!(isset($_POST["\156\157\156\143\x65"]) && wp_verify_nonce(sanitize_text_field(wp_unslash($_POST["\x6e\157\156\x63\x65"])), "\155\157\x2d\x70\162\x6f\143\x74\x6f\55\x73\141\166\145\55\x73\145\164\x74\x69\x6e\147\163\55\156\157\156\143\x65"))) {
            goto OO;
        }
        $w5 = isset($_POST["\145\x6d\141\x69\x6c"]) ? sanitize_email(wp_unslash($_POST["\x65\155\141\x69\x6c"])) : '';
        $w6 = isset($_POST["\x71\165\x65\162\171"]) ? sanitize_text_field(wp_unslash($_POST["\x71\x75\x65\x72\171"])) : '';
        $wO = isset($_POST["\160\x68\157\x6e\145"]) ? sanitize_text_field(wp_unslash($_POST["\160\150\x6f\156\x65"])) : '';
        $HR = "\x51\165\x65\162\x79\40\x66\157\162\x20\120\x72\157\x63\x74\x6f\162\151\156\x67\x20\x66\x6f\162\40\114\115\123\x20\120\154\x75\x67\151\x6e\x20\55\x20" . $w5;
        if ('' !== $w5 && '' !== $w6) {
            goto te;
        }
        wp_send_json("\145\162\162\x6f\x72");
        goto lS;
        te:
        $DC = new Proctoring_For_Lms_Curl();
        $uW = json_decode($DC->submit_contact_us($w5, $wO, $w6, $HR), true);
        if (json_last_error() == JSON_ERROR_NONE && $uW) {
            goto zW;
        }
        wp_send_json("\x65\x72\x72\157\x72");
        goto PZ;
        zW:
        wp_send_json("\163\165\143\143\145\163\x73");
        PZ:
        lS:
        OO:
    }
    public function mo_procto_feedback_request()
    {
        if (!(isset($_SERVER["\120\110\120\x5f\x53\x45\114\106"]) && "\x70\x6c\x75\147\x69\156\x73\x2e\160\150\160" !== basename(sanitize_text_field(wp_unslash($_SERVER["\x50\110\x50\x5f\x53\105\x4c\106"]))))) {
            goto UN;
        }
        return;
        UN:
        $w5 = get_option("\141\x64\x6d\x69\156\137\145\x6d\141\151\154");
        if (!empty($w5)) {
            goto LG;
        }
        $user = wp_get_current_user();
        $w5 = $user->user_email;
        LG:
        $NU = plugins_url("\x69\155\141\147\145\x73\x2f", __FILE__);
        wp_enqueue_style("\x77\160\x2d\160\157\151\156\164\x65\162");
        wp_enqueue_script("\x77\160\x2d\160\x6f\x69\156\x74\145\x72");
        wp_enqueue_script("\x75\164\151\x6c\163");
        wp_enqueue_style("\155\157\137\x70\x72\x6f\143\164\x6f\137\146\x65\x65\144\142\x61\x63\x6b\137\x63\x73\163", plugin_dir_url(__FILE__) . "\143\x73\x73\x2f\x6d\x6f\55\x70\x72\x6f\x63\164\x6f\55\146\145\145\144\x62\x61\143\x6b\56\155\x69\x6e\x2e\x63\x73\x73", array(), $this->version, "\x61\x6c\x6c");
        include plugin_dir_path(__FILE__) . "\160\141\x72\164\x69\x61\x6c\163" . DIRECTORY_SEPARATOR . "\x6d\157\55\x70\162\157\143\164\x6f\x2d\146\145\145\144\x62\x61\143\153\x2e\x70\150\x70";
    }
    public function mo_procto_cloud_handler()
    {
        $aE = plugin_dir_path(dirname(__FILE__)) . "\x63\154\157\165\x64\x2d\x75\160\x6c\157\141\x64" . DIRECTORY_SEPARATOR . "\155\157\55\x70\162\157\143\164\157\55\143\x6c\157\x75\144\x2d\165\160\x6c\x6f\141\x64\x2e\x70\150\x70";
        if (!file_exists($aE)) {
            goto uX;
        }
        require_once $aE;
        new Proctoring_Cloud_Upload_Initialize();
        uX:
    }
    public function mo_procto_feedback_actions()
    {
        if (!(isset($_POST["\x5f\x77\x70\x6e\x6f\156\143\145"]) && wp_verify_nonce(sanitize_text_field(wp_unslash($_POST["\137\x77\x70\156\x6f\x6e\143\x65"])), "\x6d\157\x2d\x70\x72\157\x63\164\157\55\163\x61\x76\x65\x2d\x73\145\164\164\x69\x6e\147\x73\x2d\156\x6f\x6e\x63\x65") && current_user_can("\155\141\x6e\x61\x67\145\x5f\157\x70\164\x69\x6f\x6e\x73") && isset($_POST["\157\x70\x74\151\x6f\156"]))) {
            goto Wh;
        }
        switch (sanitize_text_field(wp_unslash($_POST["\157\x70\164\x69\157\x6e"]))) {
            case "\155\x6f\137\160\162\x6f\143\x74\157\x5f\x73\x6b\x69\x70\137\x66\x65\x65\144\142\141\143\x6b":
            case "\155\x6f\x5f\x70\x72\x6f\143\164\x6f\x5f\x66\x65\145\x64\x62\141\x63\153":
                $this->mo_procto_handle_feedback($_POST);
                goto C0;
        }
        Aq:
        C0:
        Wh:
    }
    public function mo_procto_check_license()
    {
        $gS = Mo_License_Service::is_license_expired();
        if ("\114\x49\103\105\x4e\123\105\137\126\101\114\x49\104" === $gS["\x43\117\104\x45"]) {
            goto pW;
        }
        if (!$gS["\x53\x54\x41\x54\x55\123"]) {
            goto Dm;
        }
        goto ui;
        pW:
        return true;
        goto ui;
        Dm:
        if ("\124\x52\111\101\x4c\x5f\101\103\124\111\126\x45" === $gS["\x43\x4f\x44\x45"]) {
            goto Zg;
        }
        if ("\x4c\x49\x43\105\x4e\x53\105\137\x49\x4e\x5f\x47\122\x41\103\x45" === $gS["\x43\117\104\x45"]) {
            goto kW;
        }
        goto pf;
        Zg:
        return true;
        goto pf;
        kW:
        return true;
        pf:
        ui:
        return false;
    }
    public function mo_procto_handle_feedback($ds)
    {
        if (!MO_TEST_MODE_PROCTORING) {
            goto j_;
        }
        deactivate_plugins(dirname(dirname(__FILE__)) . "\x5c\160\162\x6f\x63\x74\x6f\162\x69\x6e\x67\55\x66\x6f\x72\x2d\154\x6d\x73\x2e\160\x68\160");
        return;
        j_:
        $user = wp_get_current_user();
        $r2 = sanitize_text_field($ds["\x6f\x70\x74\151\157\x6e"]);
        $ws = "\120\x6c\165\147\x69\x6e\40\x44\x65\141\x63\x74\151\x76\141\x74\145\144";
        if (!("\155\x6f\137\x70\162\x6f\x63\x74\157\137\x73\x6b\151\x70\x5f\146\145\145\144\142\x61\143\153" === $r2)) {
            goto SU;
        }
        deactivate_plugins(dirname(dirname(__FILE__)) . DIRECTORY_SEPARATOR . "\160\x72\157\x63\164\x6f\x72\151\x6e\147\x2d\146\x6f\x72\55\x6c\155\163\56\x70\x68\160");
        wp_safe_redirect(admin_url("\160\x6c\165\147\x69\x6e\163\56\x70\x68\160"));
        return;
        SU:
        $RF = isset($ds["\x6d\x6f\x5f\160\x72\x6f\143\164\x6f\x72\x69\x6e\147\137\146\x65\x65\x64\142\141\143\x6b"]) ? sanitize_text_field($ds["\155\x6f\x5f\160\162\157\143\164\x6f\x72\151\x6e\x67\x5f\x66\145\145\144\x62\141\x63\153"]) : "\116\x41";
        if ("\157\164\x68\145\x72" === $RF || "\x73\x70\x65\143\x69\x66\151\x63\x5f\146\x65\141\164\x75\x72\x65" === $RF) {
            goto f1;
        }
        $p2 = $RF;
        goto ju;
        f1:
        $p2 = "\133" . $RF . "\135\55" . sanitize_text_field($ds["\x77\160\156\x73\137\x71\x75\145\x72\x79\137\146\x65\x65\144\142\141\143\153"]);
        ju:
        $px = get_site_option("\155\x6f\x5f\x70\x72\157\143\164\x6f\137\x61\143\164\151\166\x61\164\145\x64\137\164\x69\155\145");
        $V2 = time();
        $ZN = $px - $V2;
        if (false == $px) {
            goto dT;
        }
        $Xp = abs(round($ZN / 86400));
        goto tV;
        dT:
        $Xp = "\116\101";
        tV:
        $HS = '';
        if (!isset($ds["\x67\145\164\137\162\x65\160\x6c\171"])) {
            goto sj;
        }
        $HS = htmlspecialchars(sanitize_text_field($ds["\x67\x65\164\137\162\145\x70\154\x79"]));
        sj:
        if (empty($HS)) {
            goto fd;
        }
        $ws .= "\x5b\x52\x65\x70\154\171\x3a\x20\x79\145\163\x20\40";
        goto TI;
        fd:
        $ws .= "\x20\x26\156\142\163\x70\x3b\x20\x5b\122\145\160\x6c\x79\x3a\74\x62\x20\163\164\x79\154\x65\x3d\42\143\157\154\x6f\162\x3a\162\x65\x64\42\x3b\x3e" . "\40\144\x6f\x6e\x27\x74\40\162\145\160\x6c\171\40\40" . "\x3c\x2f\142\x3e\x20";
        TI:
        $ws .= "\40\x44\x3a" . esc_html($Xp);
        $ws .= "\40\x20\x20\40\106\x65\145\144\142\x61\x63\153\x20\x3a\40" . esc_html($p2) . '';
        $ws .= $this->mo_procto_send_configuration();
        $w5 = isset($ds["\x71\x75\x65\x72\171\137\x6d\141\151\154"]) ? sanitize_email($ds["\x71\x75\145\162\171\x5f\x6d\x61\x69\154"]) : '';
        if (filter_var($w5, FILTER_VALIDATE_EMAIL)) {
            goto y4;
        }
        $w5 = esc_html(get_site_option("\x6d\157\137\x70\x72\157\x63\164\157\x5f\145\155\x61\x69\x6c"));
        if (!empty($w5)) {
            goto QS;
        }
        $w5 = $user->user_email;
        QS:
        y4:
        $wO = esc_html(get_option("\x6d\157\x5f\x77\x70\156\163\137\x61\x64\x6d\x69\x6e\137\x70\x68\157\x6e\x65"));
        if ($wO) {
            goto ZR;
        }
        $wO = '';
        ZR:
        $yc = new Proctoring_For_Lms_Curl();
        if (is_null($yc)) {
            goto xQ;
        }
        if (!in_array("\x63\x75\x72\x6c", get_loaded_extensions(), true)) {
            goto wi;
        }
        $p_ = json_decode($yc->send_email_alert($w5, $wO, $ws, $r2), true);
        if (!(json_last_error() == JSON_ERROR_NONE)) {
            goto lI;
        }
        if (is_array($p_) && array_key_exists("\x73\164\x61\164\165\x73", $p_) && "\105\122\x52\117\x52" == $p_["\x73\x74\x61\x74\165\x73"]) {
            goto fG;
        }
        if (!(false == $p_)) {
            goto hf;
        }
        do_action("\160\x72\157\x63\x74\x6f\137\163\150\157\167\x5f\155\145\x73\x73\141\x67\x65", "\x45\x72\162\x6f\162\40\167\x68\x69\154\145\x20\163\165\x62\155\x69\x74\x74\151\156\147\x20\x74\150\145\x20\x71\x75\x65\162\x79\56", "\105\122\122\117\x52");
        hf:
        goto UI;
        fG:
        do_action("\160\x72\x6f\x63\x74\157\x5f\163\x68\x6f\167\x5f\155\x65\163\x73\x61\147\x65", $p_["\155\145\x73\x73\x61\x67\145"], "\x45\x52\122\117\122");
        UI:
        lI:
        deactivate_plugins(dirname(dirname(__FILE__)) . "\134\160\162\157\x63\164\157\x72\151\156\147\55\x66\x6f\162\55\154\x6d\163\56\160\x68\x70");
        do_action("\x70\162\x6f\143\164\157\137\163\150\x6f\167\137\x6d\x65\163\x73\141\x67\145", "\124\150\141\x6e\153\40\x79\x6f\165\40\146\x6f\162\x20\164\150\x65\x20\146\x65\x65\x64\142\x61\143\x6b\56", "\x53\x55\x43\x43\x45\x53\123");
        wp_safe_redirect(admin_url("\160\154\165\x67\151\156\x73\56\160\x68\x70"));
        exit;
        goto xa;
        wi:
        deactivate_plugins(dirname(dirname(__FILE__)) . "\134\x70\x72\157\x63\164\x6f\162\151\156\x67\x2d\x66\x6f\x72\x2d\154\155\x73\x2e\x70\x68\160");
        wp_safe_redirect("\x70\x6c\165\x67\x69\156\x73\56\x70\150\160");
        xa:
        xQ:
    }
    public function mo_procto_show_message($jg, $Th)
    {
        if (!("\116\x4f\124\x49\103\x45" === $Th)) {
            goto jP;
        }
        echo "\74\x64\x69\x76\40\x63\x6c\141\x73\x73\x3d\42\151\163\x2d\144\x69\x73\x6d\x69\163\163\x69\x62\x6c\145\x20\156\157\164\151\x63\145\x20\156\x6f\164\x69\x63\145\55\167\x61\162\156\151\156\147\x22\76\40\74\160\76" . esc_html($jg) . "\x3c\57\160\x3e\40\x3c\x2f\x64\151\166\x3e";
        jP:
        if (!("\x45\122\122\x4f\122" === $Th)) {
            goto si;
        }
        echo "\x3c\x64\151\166\40\143\x6c\141\163\163\75\42\x6e\157\164\x69\x63\145\x20\x6e\x6f\x74\x69\x63\x65\55\x65\162\162\157\162\40\151\x73\55\x64\x69\163\155\x69\163\163\151\x62\x6c\145\x22\76\40\74\160\x3e" . esc_html($jg) . "\74\57\160\x3e\40\74\x2f\144\x69\166\x3e";
        si:
        if (!("\x53\125\x43\x43\105\x53\123" === $Th)) {
            goto N8;
        }
        echo "\74\x62\x72\76\x3c\x64\x69\166\40\143\154\x61\x73\x73\x3d\42\x6e\157\164\x69\x63\145\x20\156\157\164\x69\143\x65\x2d\163\165\x63\143\145\x73\x73\x20\151\x73\x2d\144\151\x73\x6d\151\163\163\x69\142\154\x65\x22\76\40\74\160\76" . esc_html($jg) . "\74\x2f\x70\x3e\40\x3c\57\x64\151\166\x3e\x3c\x62\x72\76";
        N8:
    }
    public function mo_procto_send_configuration()
    {
        $AI = "\74\x73\x70\x61\156\76\x26\x6e\142\163\160\73\46\156\142\x73\160\x3b\x26\156\x62\163\x70\x3b\x3c\x2f\163\x70\x61\x6e\76";
        $Ej = array("\123\106\127\104\x5f\x4c\115\123" => "\x4c\145\141\162\156\x44\141\163\x68", "\x53\124\x4d\x5f\114\x4d\x53\137\116\x61\x76\137\115\145\x6e\165\137\x49\164\x65\x6d\x5f\103\x75\163\164\x6f\x6d\x5f\x46\151\x65\154\x64\x73" => "\115\x61\x73\x74\x65\x72\x53\164\165\x64\x79");
        $vM = "\x3c\x62\162\76\74\142\x72\x3e\x3c\x49\76\120\154\x75\x67\x69\156\x20\x43\x6f\x6e\x66\151\x67\x75\x72\x61\x74\151\x6f\x6e\40\x3a\55\x3c\x2f\111\76" . $AI . (is_multisite() ? "\115\x75\x6c\x74\x69\x73\151\x74\x65\40\72\x20\131\145\163" : "\123\151\156\x67\x6c\x65\x2d\163\151\x74\145\40\72\40\131\145\x73");
        foreach ($Ej as $Rn => $mM) {
            if (!class_exists($Rn)) {
                goto T1;
            }
            $vM = $vM . $AI . "\111\156\163\164\x61\154\154\145\144\x20\x4c\x4d\x53\40\x3a\74\x62\x3e" . $mM . "\74\x2f\142\x3e";
            T1:
            EQ:
        }
        Q0:
        $eG = count_users();
        $vM .= $AI . "\124\x6f\164\x61\x6c\x20\165\163\x65\162\x73\72\x20\133" . $eG["\164\x6f\x74\141\154\x5f\165\163\x65\x72\x73"] . "\x5d";
        foreach ($eG["\x61\166\x61\151\x6c\x5f\x72\157\154\x65\163"] as $Dm => $q1) {
            $vM .= $AI . $Dm . "\x3a\40\133" . $q1 . "\135";
            L1:
        }
        yk:
        $vM .= $AI . "\x50\x48\x50\x5f\166\145\162\163\151\157\156\x20\x3a\x20" . phpversion() . $AI . "\x57\x6f\162\x64\160\x72\x65\x73\163\137\x76\x65\162\x73\151\x6f\156\x20\x3a\40" . get_bloginfo("\x76\145\x72\x73\x69\157\156");
        return $vM;
    }
    public function enqueue_styles($Ol)
    {
        if (!(strcasecmp($Ol, "\x74\x6f\160\x6c\x65\x76\145\x6c\137\160\141\x67\145\x5f\155\x6f\137\x70\x72\x6f\x63\164\x6f\137\x6c\155\x73") !== 0)) {
            goto WR;
        }
        return;
        WR:
        wp_enqueue_style("\x6d\157\137\x70\162\x6f\143\164\157\x5f\146\157\x6e\164", "\150\x74\x74\x70\163\72\x2f\57\x66\157\x6e\164\163\56\x67\x6f\157\x67\154\x65\x61\x70\151\163\x2e\x63\x6f\x6d\57\x63\x73\163\77\x66\141\155\151\154\171\x3d\x50\157\x70\x70\151\x6e\x73", array(), $this->version, "\141\x6c\154");
        wp_enqueue_style("\x6d\157\x5f\x70\162\157\x63\x74\x6f\x5f\x62\x6f\157\x74\x73\164\162\141\160\x5f\143\x73\x73", plugin_dir_url(__FILE__) . "\x63\163\x73\57\142\x6f\157\x74\163\164\162\x61\x70\x2e\155\x69\156\x2e\143\x73\x73", array(), $this->version, "\141\x6c\x6c");
        wp_enqueue_style("\x6d\x6f\x5f\160\x72\x6f\143\164\x6f\x5f\x62\x6f\x6f\164\x73\164\x72\x61\160\x5f\x69\143\157\x6e\163\x5f\x63\163\x73", plugin_dir_url(__FILE__) . "\143\163\163\x2f\x62\157\x6f\x74\163\164\x72\141\x70\x2e\151\x63\157\156\56\155\x69\x6e\56\143\x73\163", array(), $this->version, "\141\154\x6c");
        wp_enqueue_style($this->plugin_name, plugin_dir_url(__FILE__) . "\143\x73\x73\57\155\157\x2d\x70\162\x6f\143\x74\x6f\55\x6c\155\x73\55\141\x64\x6d\151\156\x2e\x6d\x69\x6e\x2e\x63\x73\x73", array(), $this->version, "\141\154\154");
        wp_enqueue_style("\155\157\x5f\x70\162\157\143\164\157\137\160\x68\157\156\x65", plugin_dir_url(__FILE__) . "\143\x73\163\x2f\x6d\157\x2d\x70\x72\157\x63\x74\x6f\55\160\150\x6f\x6e\x65\x2e\x6d\x69\x6e\56\143\163\x73", array(), $this->version, "\x61\154\154");
        wp_enqueue_style("\155\x6f\137\160\x72\x6f\x63\x74\x6f\x5f\152\161\165\145\x72\171\x5f\141\144\155\x69\x6e", plugin_dir_url(__FILE__) . "\x63\x73\163\57\x6d\157\x5f\x70\162\x6f\143\164\157\137\x64\x61\x74\x61\x74\141\x62\154\145\x2e\x6d\x69\x6e\56\143\x73\163", array(), $this->version, "\141\x6c\x6c");
    }
    public function enqueue_scripts()
    {
        wp_register_script("\x63\x68\141\162\164\x2d\152\x73", "\x68\164\x74\160\163\72\57\57\x63\144\x6e\56\x6a\x73\x64\145\x6c\151\x76\162\x2e\156\x65\164\57\156\160\155\57\x63\150\x61\162\x74\56\152\163", array(), $this->version, false);
        wp_enqueue_script("\x63\x68\141\x72\x74\55\152\163");
        wp_enqueue_script("\155\157\x5f\x70\162\x6f\x63\164\x6f\x5f\x61\x64\155\151\x6e\x5f\160\145\x65\x72\x6a\x73\137\x73\x63\162\151\160\x74", plugin_dir_url(__FILE__) . "\152\163\57\160\145\x65\x72\x6a\x73\x2e\x6d\x69\156\x2e\152\163", array("\x6a\x71\165\145\x72\x79"), $this->version, false);
        wp_enqueue_script($this->plugin_name, plugin_dir_url(__FILE__) . "\152\x73\x2f\x70\162\x6f\143\x74\157\162\151\x6e\147\x2d\146\x6f\x72\x2d\x6c\155\x73\55\x61\x64\155\151\156\56\x6d\x69\156\56\152\x73", array("\152\161\x75\x65\162\171"), $this->version, false);
        wp_enqueue_script("\155\x6f\55\160\x72\157\143\x74\157\55\160\150\x6f\156\145\x2d\x6a\x73", plugin_dir_url(__FILE__) . "\152\x73\57\155\157\55\160\x72\x6f\x63\x74\x6f\55\160\x68\x6f\156\x65\x2e\x6d\x69\x6e\x2e\x6a\163", array("\152\161\x75\145\x72\x79"), $this->version, false);
        wp_enqueue_script("\155\x6f\55\x70\x72\157\x63\164\x6f\55\152\161\165\x65\162\x79\55\x6a\x73", plugin_dir_url(__FILE__) . "\x6a\163\x2f\x6d\157\137\160\x72\157\x63\x74\157\137\144\x61\x74\x61\164\x61\142\154\145\x2e\155\x69\156\56\152\x73", array("\152\161\165\x65\x72\x79"), $this->version, false);
        wp_enqueue_script("\x6d\157\x2d\160\x72\157\x63\x74\157\x2d\141\x6a\x61\170\x2d\x68\x61\x6e\x64\x6c\145\162", plugin_dir_url(__FILE__) . "\x6a\163\57\155\x6f\x2d\160\162\x6f\143\x74\x6f\x2d\x61\x6a\141\170\x2d\150\x61\156\144\154\145\x72\x2e\x6d\151\156\56\152\x73", array("\x6a\161\165\145\x72\x79"), $this->version, false);
        wp_enqueue_script("\x6d\x6f\55\160\162\x6f\143\x74\157\55\141\x64\x6d\x69\156\55\163\x74\x72\145\141\x6d\x73", plugin_dir_url(__FILE__) . "\x6a\163\x2f\155\157\55\160\x72\x6f\x63\164\157\55\141\x64\155\x69\156\55\163\x74\x72\x65\141\155\163\x2e\155\x69\156\x2e\x6a\163", array("\152\161\165\x65\162\171"), $this->version, false);
        wp_enqueue_script("\155\x6f\x5f\x70\x72\157\x63\x74\x6f\137\x62\157\x6f\164\163\164\162\141\x70\137\x6a\163", plugin_dir_url(__FILE__) . "\x6a\x73\x2f\142\157\x6f\x74\x73\164\162\x61\160\x2e\x6d\151\156\56\152\x73", array("\152\x71\165\145\162\171"), $this->version, false);
        wp_localize_script("\155\157\x2d\160\x72\x6f\x63\x74\157\55\141\152\141\170\x2d\150\141\x6e\x64\x6c\145\162", "\x6d\157\137\x70\162\x6f\143\x74\x6f\x5f\141\152\141\170\x5f\x6f\x62\152\145\143\x74", array("\155\157\x5f\x70\162\157\143\x74\157\137\141\x6a\141\170\137\165\x72\154" => admin_url("\141\144\x6d\151\156\x2d\141\152\x61\x78\56\160\150\160"), "\x6e\157\156\143\x65" => wp_create_nonce("\x6d\x6f\55\x70\x72\157\143\164\x6f\x2d\x61\x6a\141\170\x2d\x6e\157\156\143\x65"), "\x6d\157\x5f\x70\162\157\x63\164\157\137\x6d\145\x73\163\141\147\x65\x5f\141\x72\162\x61\171" => Proctoring_For_Lms_Constants::get_message_array()));
    }
    public function mo_procto_select_lms()
    {
        if (!(isset($_POST["\156\x6f\x6e\143\x65"]) && wp_verify_nonce(sanitize_text_field(wp_unslash($_POST["\x6e\157\x6e\x63\145"])), "\x6d\x6f\x2d\x70\x72\x6f\143\x74\157\55\141\x6a\141\170\55\156\x6f\156\x63\145"))) {
            goto No;
        }
        $Bo = isset($_POST["\x73\145\154\x65\x63\164\145\144\x5f\154\x6d\163"]) ? sanitize_text_field(wp_unslash($_POST["\163\145\x6c\145\143\x74\145\x64\137\x6c\x6d\163"])) : '';
        $bl = new LMSFactory($Bo);
        $zw = $bl->fetch_all_quizzes();
        wp_send_json($zw);
        No:
    }
    public function my_custom_cron_intervals($eN)
    {
        $eN["\x65\x76\145\162\171\137\x6d\x6f\x6e\164\x68"] = array("\x69\x6e\x74\x65\x72\166\x61\154" => 30 * 24 * 60 * 60, "\x64\x69\163\160\x6c\x61\171" => __("\105\x76\x65\162\x79\40\x4d\157\x6e\164\150"));
        return $eN;
    }
    public function my_custom_cron_schedule()
    {
        if (wp_next_scheduled("\155\171\137\143\165\x73\164\157\x6d\x5f\x63\162\x6f\156\x5f\x6a\x6f\x62")) {
            goto q6;
        }
        wp_schedule_event(time(), "\x65\x76\x65\x72\x79\137\x6d\x6f\x6e\x74\150", "\x6d\171\137\x63\165\163\x74\x6f\155\x5f\143\162\157\156\137\x6a\x6f\142");
        q6:
    }
    public function my_custom_cron_function()
    {
        if (!get_site_option("\x6d\157\x5f\160\162\x6f\143\x74\157\x5f\x63\165\x73\164\157\155\x65\162\x4b\x65\171")) {
            goto NV;
        }
        $L_ = Proctoring_For_Lms_Constants::HOST_NAME . "\x2f\x6d\157\x61\163\57\x72\145\x73\164\x2f\x63\x75\163\x74\157\155\145\x72\x2f\x6c\x69\x63\x65\x6e\163\145";
        $Dt = get_site_option("\155\x6f\137\160\162\x6f\143\x74\x6f\137\143\165\x73\x74\157\155\x65\162\x4b\x65\171");
        $vA = get_site_option("\155\157\137\160\162\x6f\x63\164\157\x5f\x61\160\151\137\153\x65\171");
        $Kt = round(microtime(true) * 1000);
        $Md = $Dt . number_format($Kt, 0, '', '') . $vA;
        $gi = hash("\163\150\141\65\61\62", $Md);
        $Kt = number_format($Kt, 0, '', '');
        if (!is_multisite()) {
            goto rP;
        }
        $EG = array("\143\165\x73\x74\x6f\155\x65\x72\111\x64" => $Dt, "\141\x70\x70\x6c\151\143\141\x74\x69\157\x6e\x4e\141\155\145" => Proctoring_For_Lms_Constants::PLAN_TYPE);
        goto Q3;
        rP:
        $EG = array("\143\x75\x73\x74\x6f\155\x65\x72\x49\x64" => $Dt, "\141\x70\x70\x6c\x69\143\x61\x74\151\157\156\x4e\x61\155\145" => Proctoring_For_Lms_Constants::PLAN_TYPE);
        Q3:
        $pU = wp_json_encode($EG);
        $ww = array("\x43\157\x6e\x74\145\x6e\164\55\x54\171\x70\145" => "\141\x70\x70\154\151\143\141\x74\151\157\156\57\x6a\x73\157\x6e", "\103\x75\x73\164\x6f\155\x65\162\x2d\x4b\145\x79" => $Dt, "\x54\151\155\x65\x73\164\x61\155\x70" => $Kt, "\101\165\164\x68\x6f\162\151\x7a\x61\164\x69\x6f\156" => $gi);
        $OL = new Proctoring_For_Lms_Curl();
        $QY = $OL->mo_procto_make_curl_call($L_, $pU, $ww);
        if ($QY) {
            goto Jl;
        }
        return;
        Jl:
        $QY = json_decode($QY, true);
        $el = get_site_option("\x6d\x6f\x5f\160\x72\x6f\143\164\157\137\143\165\x73\x74\x6f\x6d\x65\162\x5f\164\157\x6b\145\156");
        update_site_option("\155\157\137\x70\162\x6f\x63\x74\x6f\137\160\x74\x5f\163\164\141\x74", $this->mo_procto_encrypt_data($QY["\x6c\x69\x63\x65\x6e\163\x65\120\154\x61\156"], $el));
        NV:
    }
    public static function mo_procto_encrypt_data($f1, $el)
    {
        $EP = $f1;
        $B5 = "\101\x45\123\x2d\x31\x32\70\55\103\x42\x43";
        $fG = openssl_cipher_iv_length($B5);
        $Mg = openssl_random_pseudo_bytes($fG);
        $BV = openssl_encrypt($EP, $B5, $el, $lS = OPENSSL_RAW_DATA, $Mg);
        $yU = hash_hmac("\x73\150\141\62\x35\66", $BV, $el, $vF = true);
        $Vi = base64_encode($Mg . $yU . $BV);
        return $Vi;
    }
}
FY:
