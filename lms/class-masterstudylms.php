<?php


if (defined("\101\x42\x53\120\101\124\x48")) {
    goto KK;
}
exit;
KK:
require_once "\x6c\x6d\x73\x62\x61\163\145\x2e\x70\150\x70";
class MasterStudyLMS implements LMSBase
{
    public function mo_procto_get_lms_posts()
    {
        $zw = get_posts(array("\160\x6f\x73\x74\137\x74\x79\160\x65" => "\x73\x74\x6d\55\161\165\x69\x7a\172\x65\163", "\156\165\x6d\x62\x65\162\160\x6f\163\x74\163" => -1));
        return $zw;
    }
    public function mo_procto_get_quiz_id()
    {
        $post = get_post(get_the_id());
        if (!($post && "\x73\x74\x6d\x2d\x71\165\151\x7a\x7a\x65\163" === $post->post_type)) {
            goto to;
        }
        return $post->ID;
        to:
        return 0;
    }
}
