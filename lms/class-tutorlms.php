<?php


if (defined("\x41\x42\x53\x50\101\x54\110")) {
    goto Hh;
}
exit;
Hh:
require_once "\x6c\155\x73\142\141\163\x65\x2e\x70\150\160";
class TutorLMS implements LMSBase
{
    public function mo_procto_get_lms_posts()
    {
        $zw = get_posts(array("\160\x6f\163\x74\x5f\x74\x79\x70\145" => "\x74\165\x74\157\162\x5f\161\165\151\x7a", "\156\165\155\x62\x65\162\160\x6f\x73\x74\163" => -1));
        return $zw;
    }
    public function mo_procto_get_quiz_id()
    {
        $post = get_post(get_the_id());
        if (!($post && "\x74\x75\164\157\x72\137\x71\x75\x69\172" === $post->post_type)) {
            goto O4;
        }
        return $post->ID;
        O4:
        return 0;
    }
}
