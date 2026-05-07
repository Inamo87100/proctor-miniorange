<?php


if (defined("\x41\102\123\120\101\x54\x48")) {
    goto TD;
}
exit;
TD:
require_once "\x6c\155\x73\142\141\163\x65\x2e\160\x68\x70";
class LearnDashLMS implements LMSBase
{
    public function mo_procto_get_lms_posts()
    {
        $zw = get_posts(array("\160\157\163\164\x5f\x74\171\x70\145" => "\x73\146\x77\x64\x2d\161\x75\151\172", "\156\165\x6d\x62\145\x72\160\157\x73\164\x73" => -1));
        return $zw;
    }
    public function mo_procto_get_quiz_id()
    {
        $post = get_post(get_the_id());
        if (!($post && "\163\146\x77\144\55\161\165\151\x7a" === $post->post_type)) {
            goto SZ;
        }
        return $post->ID;
        SZ:
        return 0;
    }
}
