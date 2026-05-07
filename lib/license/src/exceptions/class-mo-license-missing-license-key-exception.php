<?php


namespace MOPROCTO\LicenseLibrary\Exceptions;

if (defined("\x41\x42\123\x50\101\x54\110")) {
    goto vx;
}
exit;
vx:
class Mo_License_Missing_License_Key_Exception extends \Exception
{
    const MESSAGE = "\115\111\123\x53\111\116\x47\137\114\x49\103\105\x4e\123\105\137\113\105\131";
    public function __construct()
    {
        parent::__construct(self::MESSAGE);
    }
}
