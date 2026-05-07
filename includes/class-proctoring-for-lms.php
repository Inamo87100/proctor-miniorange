<?php


if (defined("\101\102\x53\120\x41\x54\x48")) {
    goto WX;
}
exit;
WX:
if (class_exists("\x50\162\157\143\x74\157\162\x69\156\147\137\106\157\162\x5f\114\155\163")) {
    goto xw;
}
class Proctoring_For_Lms
{
    protected $loader;
    protected $plugin_name;
    protected $version;
    public function __construct()
    {
        if (defined("\x50\x52\x4f\103\x54\x4f\122\111\116\x47\x5f\x46\x4f\x52\137\114\115\x53\x5f\126\x45\x52\x53\111\x4f\x4e")) {
            goto OY;
        }
        $this->version = "\64\60\x2e\x31\56\60\x2e\x63\x75\163";
        goto x1;
        OY:
        $this->version = PROCTORING_FOR_LMS_VERSION;
        x1:
        $this->plugin_name = "\x65\170\x61\155\x2d\x61\x6e\144\x2d\161\165\151\x7a\55\157\156\154\151\156\x65\x2d\160\x72\157\x63\x74\157\162\151\156\x67\55\x77\x69\164\x68\55\x6c\155\x73\x2d\x69\x6e\x74\x65\147\x72\x61\164\151\157\x6e";
        $this->load_dependencies();
        $this->set_locale();
        $this->define_admin_hooks();
        $this->define_public_hooks();
    }
    private function load_dependencies()
    {
        require_once plugin_dir_path(dirname(__FILE__)) . "\x69\x6e\x63\154\x75\144\x65\x73" . DIRECTORY_SEPARATOR . "\x63\154\x61\x73\x73\x2d\160\162\157\143\x74\x6f\162\x69\x6e\x67\55\146\157\162\55\x6c\x6d\163\x2d\154\157\x61\x64\x65\162\56\x70\150\160";
        require_once plugin_dir_path(dirname(__FILE__)) . "\151\x6e\143\154\x75\x64\x65\163" . DIRECTORY_SEPARATOR . "\143\154\141\163\163\55\160\x72\157\x63\164\x6f\162\x69\x6e\x67\55\x66\x6f\x72\55\x6c\155\x73\55\151\61\70\156\56\x70\150\x70";
        require_once plugin_dir_path(dirname(__FILE__)) . "\x61\144\x6d\x69\x6e" . DIRECTORY_SEPARATOR . "\143\154\x61\163\163\55\x70\x72\157\x63\x74\x6f\x72\151\156\x67\55\146\x6f\162\x2d\x6c\155\x73\x2d\x61\144\x6d\x69\x6e\56\x70\x68\x70";
        require_once plugin_dir_path(dirname(__FILE__)) . "\160\165\142\154\151\143" . DIRECTORY_SEPARATOR . "\143\x6c\141\x73\x73\x2d\160\x72\157\x63\164\157\x72\x69\x6e\x67\55\146\x6f\162\55\x6c\155\163\55\160\x75\142\x6c\151\x63\x2e\160\x68\x70";
        require_once plugin_dir_path(dirname(__FILE__)) . "\151\156\x63\154\165\144\x65\x73" . DIRECTORY_SEPARATOR . "\143\154\x61\163\163\x2d\x70\x72\x6f\x63\164\x6f\162\x69\x6e\x67\55\x66\x6f\162\x2d\x6c\155\x73\x2d\x63\165\x72\154\x2e\160\150\160";
        require_once plugin_dir_path(dirname(__FILE__)) . "\151\x6e\x63\x6c\x75\x64\x65\x73" . DIRECTORY_SEPARATOR . "\143\x6c\x61\x73\163\55\160\x72\x6f\x63\x74\157\162\x69\x6e\x67\55\x66\x6f\162\x2d\154\155\163\55\x61\143\143\157\165\x6e\x74\56\x70\150\x70";
        require_once plugin_dir_path(dirname(__FILE__)) . "\151\x6e\143\x6c\x75\x64\x65\163" . DIRECTORY_SEPARATOR . "\x63\x6c\x61\163\x73\55\160\162\x6f\x63\164\x6f\x72\x69\156\147\55\146\157\162\x2d\x6c\x6d\x73\55\143\157\156\x73\x74\141\156\164\163\56\160\150\160";
        require_once plugin_dir_path(dirname(__FILE__)) . "\154\x6d\x73" . DIRECTORY_SEPARATOR . "\x63\154\141\163\163\55\x6c\x6d\x73\x66\x61\x63\x74\157\162\171\x2e\160\x68\160";
        $this->loader = new Proctoring_For_Lms_Loader();
    }
    private function set_locale()
    {
        $Jo = new Proctoring_For_Lms_I18n();
        $this->loader->add_action("\x70\x6c\165\x67\x69\x6e\x73\x5f\154\x6f\141\144\145\144", $Jo, "\154\x6f\x61\x64\x5f\x70\x6c\x75\x67\x69\x6e\x5f\164\x65\170\x74\x64\157\x6d\141\x69\x6e");
    }
    private function define_admin_hooks()
    {
        $EA = new Proctoring_For_Lms_Admin($this->get_plugin_name(), $this->get_version());
        $this->loader->add_action("\151\x6e\x69\164", $EA, "\155\x6f\137\x70\162\157\x63\x74\x6f\137\143\154\x6f\165\x64\137\150\x61\x6e\x64\x6c\x65\x72", 10);
        $this->loader->add_action("\x61\144\x6d\151\156\x5f\155\x65\x6e\x75", $EA, "\155\157\137\x77\x70\156\x73\x5f\167\151\144\x67\x65\x74\137\155\145\156\165");
        $this->loader->add_action("\141\x64\x6d\x69\x6e\x5f\x65\156\161\x75\x65\165\x65\137\x73\x63\162\x69\x70\x74\163", $EA, "\x65\156\x71\165\145\165\145\137\x73\x74\x79\154\x65\163");
        $this->loader->add_action("\x61\144\155\151\x6e\137\145\x6e\x71\x75\x65\x75\145\137\163\x63\x72\x69\x70\164\x73", $EA, "\x65\x6e\161\x75\x65\x75\x65\x5f\x73\x63\162\x69\160\x74\x73");
        $this->loader->add_filter("\x63\x72\157\x6e\137\x73\143\x68\x65\x64\165\154\145\x73", $EA, "\155\x79\137\x63\x75\163\164\157\x6d\137\x63\x72\157\x6e\137\x69\156\x74\x65\x72\x76\141\x6c\163");
        $this->loader->add_action("\155\171\x5f\143\165\x73\164\x6f\x6d\x5f\x63\x72\157\x6e\x5f\152\157\142", $EA, "\x6d\x79\137\x63\165\163\x74\157\x6d\137\143\x72\157\156\x5f\x66\x75\156\143\164\151\x6f\x6e");
        $this->loader->add_action("\x69\x6e\151\164", $EA, "\x6d\171\x5f\x63\x75\163\164\x6f\x6d\x5f\143\162\x6f\156\137\163\x63\x68\x65\144\165\x6c\x65", 10);
        $this->loader->add_action("\x77\160\137\x61\152\141\170\x5f\x6d\x6f\137\x70\x72\157\143\164\157\137\163\165\x70\160\x6f\x72\164", $EA, "\x6d\x6f\137\x70\162\157\x63\164\157\x5f\x73\x75\x70\160\x6f\162\164");
        $this->loader->add_action("\167\x70\x5f\141\152\x61\x78\x5f\155\x6f\x5f\160\x72\x6f\x63\x74\157\x5f\x76\x69\x65\x77\137\162\145\160\x6f\x72\x74", $EA, "\155\157\137\160\162\157\143\x74\157\x5f\166\x69\145\x77\x5f\162\x65\x70\157\162\164");
        $this->loader->add_action("\167\160\137\x61\x6a\x61\x78\x5f\155\157\x5f\160\162\157\143\164\x6f\137\x76\x69\x65\167\x5f\144\x65\x74\141\x69\154\137\162\145\x70\157\x72\164", $EA, "\155\157\x5f\160\162\x6f\143\164\157\x5f\166\151\145\167\x5f\144\x65\164\x61\151\154\x5f\x72\x65\x70\157\162\164");
        $this->loader->add_action("\x77\x70\x5f\x61\152\x61\170\137\x63\x75\163\x74\x6f\155\x5f\x65\x6e\144\137\164\x65\x73\164\137\x61\x63\x74\x69\x6f\x6e", $EA, "\x63\x75\x73\164\x6f\155\x5f\x65\x6e\x64\x5f\x74\145\x73\x74\x5f\141\143\164\x69\x6f\156");
        $this->loader->add_action("\x77\160\137\141\152\x61\x78\x5f\156\x6f\160\162\x69\x76\x5f\143\165\x73\x74\x6f\155\137\145\156\x64\137\164\x65\x73\164\137\x61\143\164\x69\157\156", $EA, "\x63\x75\x73\x74\x6f\x6d\x5f\x65\156\x64\x5f\x74\x65\163\x74\137\141\143\x74\x69\x6f\x6e");
        $this->loader->add_action("\x77\160\137\141\x6a\x61\170\137\155\x6f\137\160\x72\157\x63\x74\x6f\137\x73\160\145\143\151\x66\x69\x63\x5f\x73\145\x74\x74\151\x6e\x67\163", $EA, "\x6d\x6f\x5f\x70\x72\157\x63\164\157\x5f\163\160\145\143\x69\x66\x69\143\137\163\145\x74\x74\x69\x6e\147\163");
        $this->loader->add_action("\x77\x70\137\x61\152\x61\170\x5f\x6d\x6f\137\x70\x72\157\x63\164\x6f\137\x73\x65\154\x65\x63\164\137\x6c\155\x73", $EA, "\155\x6f\x5f\x70\x72\x6f\x63\164\x6f\137\x73\x65\154\145\143\x74\x5f\154\x6d\x73");
        $this->loader->add_action("\167\x70\137\x61\x6a\141\170\x5f\155\x6f\137\x70\x72\157\x63\x74\157\x5f\x61\143\143\157\165\156\x74", $EA, "\x6d\157\x5f\160\x72\x6f\x63\164\157\137\x61\143\x63\x6f\x75\x6e\164");
        $this->loader->add_action("\141\x64\155\x69\156\137\x66\x6f\x6f\x74\x65\162", $EA, "\155\157\x5f\x70\x72\x6f\x63\x74\x6f\x5f\x66\145\x65\144\142\141\143\x6b\137\x72\145\x71\x75\145\163\164");
        $this->loader->add_action("\141\144\x6d\x69\x6e\x5f\151\x6e\151\x74", $EA, "\x6d\x6f\x5f\160\x72\x6f\143\x74\x6f\137\146\145\145\x64\x62\141\x63\153\137\141\x63\164\x69\x6f\x6e\163", 20);
        $this->loader->add_filter("\155\157\137\160\162\157\x63\x74\x6f\x5f\154\x69\x63\145\x6e\163\x65\137\x63\150\145\x63\153", $EA, "\x6d\157\137\160\x72\157\x63\x74\x6f\137\x63\x68\145\143\x6b\x5f\x6c\x69\143\145\x6e\163\145");
        $this->loader->add_action("\160\162\x6f\x63\x74\x6f\x5f\163\150\157\x77\137\x6d\x65\163\163\141\x67\x65", $EA, "\155\157\137\160\162\x6f\143\x74\x6f\x5f\x73\x68\x6f\x77\x5f\x6d\x65\x73\163\141\147\x65", 1, 2);
    }
    private function define_public_hooks()
    {
        $ze = new Proctoring_For_Lms_Public($this->get_plugin_name(), $this->get_version());
        $this->loader->add_action("\x69\156\x69\x74", $ze, "\x6d\x6f\x5f\x70\162\x6f\x63\164\157\x5f\151\156\x74\145\x72\x63\145\x70\x74\137\141\x6a\x61\x78");
        $this->loader->add_action("\167\160\x5f\x65\156\x71\165\145\x75\145\x5f\163\143\x72\151\160\x74\x73", $ze, "\x65\x6e\161\165\145\x75\145\x5f\163\164\x79\154\145\x73");
        $this->loader->add_action("\x77\x70\137\x65\x6e\x71\x75\x65\165\145\137\163\143\x72\x69\160\x74\x73", $ze, "\x65\156\161\165\145\165\x65\137\163\143\x72\x69\x70\164\163");
        $this->loader->add_action("\167\160\137\141\x6a\141\170\137\x6d\157\137\160\x72\157\143\164\x6f\x5f\x61\x63\164\151\157\156", $ze, "\x6d\157\137\160\162\x6f\x63\x74\157\137\x61\x63\x74\x69\x6f\x6e");
        $this->loader->add_action("\167\x70\x5f\141\x6a\x61\170\x5f\155\x6f\x5f\160\162\x6f\143\164\157\x5f\x68\x61\156\144\154\145\137\x76\151\x64\x65\x6f", $ze, "\x6d\157\137\x70\162\157\143\164\157\x5f\x68\141\156\144\x6c\x65\x5f\x76\x69\x64\x65\157");
        $this->loader->add_action("\x77\x70\x5f\141\x6a\141\170\x5f\155\x6f\137\x70\x72\x6f\143\164\157\137\150\141\156\x64\154\145\137\x69\x6d\x61\x67\145\163", $ze, "\x6d\157\x5f\160\x72\x6f\143\x74\x6f\137\150\x61\x6e\144\x6c\x65\x5f\151\x6d\x61\147\x65\163");
        $this->loader->add_action("\167\x70\137\x61\x6a\141\170\x5f\155\x6f\x5f\160\x72\x6f\143\x74\157\137\151\x6d\x61\x67\145\137\165\160\x6c\x6f\141\x64", $ze, "\x6d\x6f\x5f\160\x72\157\x63\164\x6f\x5f\151\x6d\x61\x67\x65\x5f\x75\160\154\x6f\141\144");
        $this->loader->add_filter("\x61\165\x74\x68\145\156\x74\151\x63\141\164\145", $ze, "\x6d\157\x5f\160\162\157\143\164\157\x5f\x63\x68\145\143\153\137\163\145\163\163\151\157\156\x5f\x6c\x69\155\x69\x74", 30, 3);
        $this->loader->add_action("\x74\x75\x74\157\162\x5f\x71\x75\x69\172\x2f\163\x74\x61\162\x74\57\141\x66\x74\x65\162", $ze, "\155\x6f\137\160\x72\x6f\x63\164\157\137\x65\x78\141\x6d\137\163\164\x61\x72\164\x65\x64", 30, 3);
        $this->loader->add_action("\x77\x70\x5f\x70\x72\157\137\x71\x75\151\172\137\143\x6f\x6d\160\x6c\145\x74\x65\x64\137\x71\165\x69\172", $ze, "\155\157\137\160\162\157\x63\164\157\137\x6c\145\x61\x72\x6e\144\141\163\150\137\161\x75\x69\x7a\137\163\165\x62\x6d\151\164");
        $this->loader->add_action("\x77\x70\137\x61\152\141\170\137\155\x6f\x5f\160\x72\x6f\x63\164\157\x5f\143\x75\163\164\157\155\137\x61\x63\164\x69\x6f\156\x5f\x68\x6f\x6f\153", $ze, "\x6d\x6f\x5f\160\x72\157\143\164\x6f\x5f\x63\x75\163\164\157\x6d\137\x61\x63\x74\151\157\156\x5f\150\157\x6f\x6b");
        $this->loader->add_action("\167\x70\x5f\141\152\x61\170\x5f\x6e\x6f\x70\x72\x69\166\137\155\157\x5f\160\162\157\143\164\x6f\x5f\x63\165\163\x74\x6f\155\x5f\x61\143\164\x69\157\x6e\137\x68\157\x6f\153", $ze, "\x6d\x6f\x5f\160\x72\x6f\143\164\x6f\x5f\x63\165\x73\x74\x6f\155\137\x61\x63\164\151\x6f\x6e\x5f\150\157\157\x6b");
        $this->loader->add_action("\x77\x70\x5f\141\152\141\x78\x5f\x6d\x6f\137\143\150\x65\143\153\137\x73\145\163\x73\151\x6f\156\x5f\x73\x74\141\164\165\x73", $ze, "\x6d\x6f\137\143\x68\x65\143\x6b\x5f\163\145\163\x73\151\x6f\156\x5f\163\x74\141\164\x75\163");
        $this->loader->add_action("\x77\160\x5f\x61\x6a\141\x78\x5f\156\x6f\160\162\x69\166\137\155\157\x5f\x63\x68\x65\143\x6b\137\163\145\163\163\x69\x6f\x6e\137\163\164\141\164\x75\x73", $ze, "\x6d\157\x5f\143\x68\145\x63\153\x5f\163\x65\x73\x73\151\157\156\x5f\163\x74\141\164\165\x73");
    }
    public function run()
    {
        $this->loader->run();
    }
    public function get_plugin_name()
    {
        return $this->plugin_name;
    }
    public function get_loader()
    {
        return $this->loader;
    }
    public function get_version()
    {
        return $this->version;
    }
}
xw:
