<?php


if (defined("\x41\102\x53\x50\x41\124\x48")) {
    goto V3;
}
exit;
V3:
spl_autoload_register("\x6d\x6f\137\x6c\x69\x63\x65\x6e\163\x65\x5f\x70\x72\x6f\143\x74\x6f\137\143\154\141\163\163\x65\163\x5f\x61\x75\164\157\154\x6f\x61\x64\145\162");
function mo_license_procto_classes_autoloader($yE)
{
    $nU = "\x4d\117\x50\122\x4f\103\x54\117\x5c\114\151\x63\x65\x6e\x73\x65\114\151\x62\162\x61\x72\171";
    if (!(strpos($yE, $nU) !== 0)) {
        goto H5;
    }
    return;
    H5:
    $Mv = __DIR__ . DIRECTORY_SEPARATOR . "\163\162\143";
    $zf = strtolower(str_replace("\134", DIRECTORY_SEPARATOR, substr($yE, strlen($nU))));
    $J7 = strrchr($zf, DIRECTORY_SEPARATOR);
    $FE = "\143\154\x61\163\163\x2d" . str_replace("\137", "\55", str_replace(DIRECTORY_SEPARATOR, '', $J7)) . "\56\x70\150\x70";
    $Bd = str_replace($J7, DIRECTORY_SEPARATOR . $FE, $zf);
    $aE = $Mv . $Bd;
    if (!file_exists($aE)) {
        goto a1;
    }
    require_once $aE;
    a1:
}
