<?php


namespace MOPROCTO\LicenseLibrary\Exceptions;

if (defined("\101\x42\x53\120\x41\x54\110")) {
    goto IO;
}
exit;
IO:
class Mo_License_Unknown_Error_Exception extends \Exception
{
    const MESSAGE = "\x55\x4e\x4b\x4e\x4f\127\x4e\137\105\122\x52\x4f\x52";
    public function __construct()
    {
        parent::__construct(self::MESSAGE);
    }
}
