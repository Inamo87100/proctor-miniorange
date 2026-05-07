<?php


namespace MOPROCTO\LicenseLibrary\Exceptions;

if (defined("\101\x42\123\120\101\x54\110")) {
    goto eJ;
}
exit;
eJ:
class Mo_License_Missing_Or_Invalid_Customer_Key_Exception extends \Exception
{
    const MESSAGE = "\115\x49\123\123\x49\x4e\107\137\117\x52\137\111\x4e\126\x41\114\x49\104\x5f\103\125\x53\x54\x4f\x4d\x45\x52\x5f\113\x45\x59";
    public function __construct()
    {
        parent::__construct(self::MESSAGE);
    }
}
