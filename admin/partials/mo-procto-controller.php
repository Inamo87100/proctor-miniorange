<?php


if (defined("\x41\102\x53\120\101\124\x48")) {
    goto Mf;
}
exit;
Mf:
$Xu = isset($_SERVER["\x52\x45\x51\x55\105\x53\124\x5f\x55\x52\x49"]) ? esc_url_raw(wp_unslash($_SERVER["\x52\x45\121\x55\105\x53\124\137\125\122\111"])) : '';
$vO = isset($_GET["\160\141\147\x65"]) ? sanitize_key(wp_unslash($_GET["\160\141\x67\145"])) : '';
$vL = isset($_GET["\164\x61\142"]) ? sanitize_key(wp_unslash($_GET["\x74\141\x62"])) : "\144\x65\x66\141\x75\154\164";
$ld = remove_query_arg("\x74\141\142", $Xu);
if (!("\155\157\137\160\162\x6f\143\x74\x6f\137\x6c\155\163" === $vO)) {
    goto vG;
}
echo "\x9\74\144\151\x76\x20\x69\144\x3d\42\155\x6f\x5f\160\162\157\x63\x74\157\x5f\x73\x65\x74\x74\x69\156\147\x73\x22\x3e\12\11";
if (strcmp($vL, "\x70\x72\x69\x63\151\156\x67") !== 0 && strcmp($vL, "\146\141\161") !== 0) {
    goto dL;
}
if (strcmp($vL, "\x66\141\161") === 0) {
    goto ic;
}
goto ht;
dL:
require_once plugin_dir_path(__FILE__) . "\x6d\157\55\x70\162\157\x63\x74\157\55\x64\141\x73\150\x62\157\x61\x72\144\56\x70\x68\x70";
goto ht;
ic:
require_once plugin_dir_path(__FILE__) . "\x6d\157\55\160\x72\157\x63\164\x6f\x2d\146\141\161\55\160\141\147\x65\55\144\141\x74\141\56\x70\150\160";
require_once plugin_dir_path(__FILE__) . "\x6d\157\55\x70\162\x6f\x63\x74\x6f\55\x6c\157\x63\141\154\55\146\141\161\163\x2d\x70\x61\x67\145\x2e\x70\150\x70";
wp_enqueue_style("\155\157\x5f\x70\162\x6f\143\164\x6f\x5f\x6c\x6f\x63\141\x6c\x2d\x66\141\161\x2d\163\164\171\x6c\145", plugin_dir_url(dirname(__FILE__)) . "\143\163\163\57\x6d\x6f\55\x70\x72\157\143\164\157\x2d\154\157\143\x61\154\x2d\146\141\x71\x2d\163\164\171\154\x65\x2e\x6d\x69\x6e\56\143\163\163", array(), $this->version, "\141\154\154");
ht:
echo "\x9\x3c\x2f\144\151\x76\x3e\12\x9";
vG:
