<?php


if (defined("\101\102\x53\120\x41\124\110")) {
    goto vv;
}
exit;
vv:
if (class_exists("\120\162\x6f\143\x74\x6f\162\x69\x6e\147\137\106\x6f\162\137\114\x6d\163\137\104\x65\x61\143\164\x69\x76\x61\164\157\x72")) {
    goto I5;
}
class Proctoring_For_Lms_Deactivator
{
    public static function deactivate()
    {
        $Ot = wp_next_scheduled("\155\x79\x5f\x63\x75\x73\x74\x6f\x6d\x5f\x63\x72\x6f\156\137\x6a\157\x62");
        if (!$Ot) {
            goto Hd;
        }
        wp_unschedule_event($Ot, "\x6d\171\x5f\143\165\x73\164\x6f\155\x5f\x63\x72\x6f\156\x5f\x6a\x6f\x62");
        Hd:
    }
}
I5:
