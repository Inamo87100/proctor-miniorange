<?php


namespace MOPROCTO\LicenseLibrary\Exceptions;

if (defined("\x41\102\x53\x50\x41\x54\110")) {
    goto kK;
}
exit;
kK:
class Mo_License_Grace_Expired_Exception extends \Exception
{
    const MESSAGE = "\114\111\103\x45\116\123\105\x5f\107\x52\x41\x43\x45\137\105\130\x50\111\122\105\104";
    public function __construct()
    {
        parent::__construct(self::MESSAGE);
    }
}
