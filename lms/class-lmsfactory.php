<?php


if (defined("\x41\102\x53\x50\101\124\110")) {
    goto yz;
}
exit;
yz:
require_once "\x63\x6c\x61\x73\163\x2d\x6c\145\141\162\156\144\141\x73\150\x6c\x6d\x73\56\x70\x68\x70";
require_once "\x63\x6c\141\x73\163\55\x6d\x61\163\x74\x65\x72\x73\164\x75\144\x79\154\x6d\x73\x2e\160\150\x70";
require_once "\x63\x6c\x61\163\163\x2d\x74\165\x74\x6f\x72\154\155\x73\x2e\160\x68\x70";
class LMSFactory
{
    protected $current_lms;
    public function __construct($K5)
    {
        switch (strtolower($K5)) {
            case "\154\x65\141\162\x6e\x5f\x64\141\163\x68":
                $this->current_lms = new LearnDashLMS();
                goto Th;
            case "\x6d\x61\x73\x74\145\x72\x5f\x73\x74\x75\x64\x79":
                $this->current_lms = new MasterStudyLMS();
                goto Th;
            case "\x74\x75\164\x6f\162":
                $this->current_lms = new TutorLMS();
                goto Th;
            default:
                $this->current_lms = new MasterStudyLMS();
        }
        JT:
        Th:
    }
    public function get_current_lms()
    {
        return $this->current_lms;
    }
    public function fetch_all_quizzes()
    {
        return $this->current_lms->mo_procto_get_lms_posts();
    }
    public function fetch_quiz_id()
    {
        return $this->current_lms->mo_procto_get_quiz_id();
    }
}
