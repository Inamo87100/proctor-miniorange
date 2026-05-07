<?php


if (defined("\x41\102\x53\120\x41\x54\110")) {
    goto TP;
}
exit;
TP:
if (class_exists("\x50\162\x6f\x63\x74\157\x72\x69\156\x67\x5f\106\x6f\162\137\114\x6d\163\x5f\114\157\141\x64\145\162")) {
    goto cb;
}
class Proctoring_For_Lms_Loader
{
    protected $actions;
    protected $filters;
    public function __construct()
    {
        $this->actions = array();
        $this->filters = array();
    }
    public function add_action($Fu, $Ag, $CS, $Ve = 10, $HC = 1)
    {
        $this->actions = $this->add($this->actions, $Fu, $Ag, $CS, $Ve, $HC);
    }
    public function add_filter($Fu, $Ag, $CS, $Ve = 10, $HC = 1)
    {
        $this->filters = $this->add($this->filters, $Fu, $Ag, $CS, $Ve, $HC);
    }
    private function add($Sn, $Fu, $Ag, $CS, $Ve, $HC)
    {
        $Sn[] = array("\150\x6f\157\153" => $Fu, "\x63\x6f\155\160\157\x6e\145\156\164" => $Ag, "\x63\x61\x6c\x6c\x62\141\x63\153" => $CS, "\160\x72\151\x6f\x72\151\164\171" => $Ve, "\141\x63\x63\x65\x70\164\145\144\x5f\141\x72\x67\x73" => $HC);
        return $Sn;
    }
    public function run()
    {
        foreach ($this->filters as $Fu) {
            add_filter($Fu["\150\157\x6f\x6b"], array($Fu["\x63\157\x6d\x70\x6f\156\x65\156\164"], $Fu["\x63\x61\154\154\x62\141\143\153"]), $Fu["\160\162\x69\157\162\x69\164\x79"], $Fu["\x61\143\143\x65\160\x74\x65\144\137\x61\x72\147\163"]);
            xk:
        }
        tJ:
        foreach ($this->actions as $Fu) {
            add_action($Fu["\x68\x6f\x6f\x6b"], array($Fu["\143\x6f\x6d\160\x6f\x6e\145\x6e\164"], $Fu["\143\x61\154\x6c\x62\x61\x63\153"]), $Fu["\160\162\151\x6f\x72\151\164\x79"], $Fu["\x61\143\143\145\x70\x74\145\x64\137\141\x72\x67\x73"]);
            aG:
        }
        Kk:
    }
}
cb:
