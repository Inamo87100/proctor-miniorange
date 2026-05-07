<?php


namespace MOPROCTO\LicenseLibrary\Exceptions;

if (defined("\x41\x42\123\x50\x41\124\110")) {
    goto jb;
}
exit;
jb:
class Mo_License_Missing_Customer_Email_Exception extends \Exception
{
    const MESSAGE = "\x4d\111\x53\x53\x49\116\x47\137\103\125\x53\x54\117\x4d\x45\x52\x5f\105\115\x41\x49\114";
    public function __construct()
    {
        parent::__construct(self::MESSAGE);
    }
}
