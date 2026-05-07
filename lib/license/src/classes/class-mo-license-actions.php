<?php


namespace MOPROCTO\LicenseLibrary\Classes;

use MOPROCTO\LicenseLibrary\Handlers\Mo_License_Actions_Handler;
use MOPROCTO\LicenseLibrary\Mo_License_Config;
use MOPROCTO\LicenseLibrary\Utils\Mo_License_Actions_Utility;
if (defined("\x41\102\123\x50\x41\x54\x48")) {
    goto na;
}
exit;
na:
class Mo_License_Actions
{
    private $license_action_handler;
    public function __construct($m2)
    {
        $this->license_action_handler = $m2;
        $this->add_license_actions();
    }
    public function add_license_actions()
    {
        add_action("\151\x6e\151\164", array($this->license_action_handler, "\x72\x75\156\x5f\x6c\151\x63\x65\x6e\x73\x65\x5f\143\162\x6f\156"));
        add_action("\x61\x64\155\151\x6e\x5f\x69\156\x69\x74", array($this->license_action_handler, "\x64\x69\x73\x6d\x69\x73\x73\x5f\x61\x64\x6d\151\156\x5f\x6c\151\143\145\156\163\x65\x5f\156\157\164\151\143\x65"));
        add_action("\141\x64\155\151\x6e\137\x69\156\x69\x74", array($this->license_action_handler, "\x72\x65\x66\x72\145\x73\x68\x5f\x61\x64\x6d\x69\x6e\x5f\x77\151\x64\x67\145\164\x5f\145\x78\160\151\x72\171"));
    }
}
