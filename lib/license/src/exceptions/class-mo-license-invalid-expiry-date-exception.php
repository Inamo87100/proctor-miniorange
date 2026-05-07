<?php


namespace MOPROCTO\LicenseLibrary\Exceptions;

if (defined("\101\102\x53\120\101\x54\x48")) {
    goto GY;
}
exit;
GY:
class Mo_License_Invalid_Expiry_Date_Exception extends \Exception
{
    const MESSAGE = "\x4d\111\x53\x53\111\116\107\137\x4f\122\137\111\116\x56\x41\x4c\111\104\x5f\105\x58\120\x49\122\131\x5f\x44\x41\x54\x45";
    public function __construct()
    {
        parent::__construct(self::MESSAGE);
    }
}
