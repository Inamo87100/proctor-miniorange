<?php


if (defined("\x41\102\123\120\x41\x54\x48")) {
    goto US;
}
exit;
US:
$user = wp_get_current_user();
if (get_site_option("\155\157\137\x70\x72\x6f\143\x74\x6f\137\x61\x64\155\151\156\137\x72\x65\147\x69\x73\x74\x72\x61\x74\x69\x6f\x6e\137\163\x74\x61\164\165\x73") == "\x4d\117\137\120\x52\x4f\x43\124\117\137\x43\x55\x53\124\117\115\x45\122\x5f\x56\x45\x52\111\x46\131\137\x4c\111\x43\105\x4e\x53\105\137\x4b\105\131") {
    goto KN;
}
if (!get_site_option("\155\157\137\160\x72\x6f\x63\x74\x6f\x5f\143\x75\163\164\157\x6d\145\x72\113\145\171")) {
    goto bi;
}
$w5 = get_site_option("\x6d\x6f\137\160\x72\157\143\164\157\x5f\x65\155\141\x69\x6c");
$el = get_site_option("\x6d\157\x5f\160\x72\157\x63\164\157\137\x63\165\163\164\x6f\155\x65\x72\x4b\x65\171");
$lY = get_site_option("\155\157\137\x70\162\157\x63\x74\x6f\137\x61\x70\151\137\153\145\x79");
$OV = get_site_option("\x6d\x6f\x5f\x70\162\x6f\143\164\157\x5f\143\x75\163\164\x6f\155\x65\162\x5f\164\157\x6b\x65\156");
require plugin_dir_path(__FILE__) . "\x6d\x6f\x2d\x70\x72\x6f\x63\x74\x6f\55\x70\x72\x6f\x66\x69\x6c\x65\56\x70\x68\160";
wp_enqueue_style("\x6d\x6f\x2d\160\x72\x6f\x63\x74\157\x2d\x70\x72\157\x66\151\154\x65", plugin_dir_url(dirname(__FILE__)) . "\143\x73\x73\x2f\x6d\x6f\x2d\x70\x72\157\143\164\157\x2d\160\162\x6f\x66\x69\x6c\x65\x2d\160\x61\147\145\x2e\155\151\156\x2e\143\163\163", array(), $this->version, "\x61\154\x6c");
goto mw;
KN:
require plugin_dir_path(__FILE__) . "\155\x6f\x2d\160\x72\x6f\x63\x74\157\x2d\154\151\143\x65\x6e\163\x65\56\160\x68\x70";
goto mw;
bi:
$eI = get_site_option("\x6d\157\137\x70\162\x6f\x63\164\157\137\x65\155\141\151\x6c") ? get_site_option("\155\x6f\137\160\162\157\143\164\x6f\137\x65\x6d\141\151\x6c") : '';
require plugin_dir_path(__FILE__) . "\155\157\55\160\x72\x6f\143\x74\157\x2d\x6c\x6f\x67\151\x6e\x2e\x70\150\160";
mw:
