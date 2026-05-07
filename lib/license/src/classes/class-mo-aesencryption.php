<?php


namespace MOPROCTO\LicenseLibrary\Classes;

if (defined("\101\102\123\120\x41\x54\x48")) {
    goto HJ;
}
exit;
HJ:
class Mo_AESEncryption
{
    public static function encrypt_data($f1, $el)
    {
        $el = openssl_digest($el, "\x73\150\141\x32\x35\66");
        $U6 = "\141\145\163\x2d\x31\62\70\55\x65\143\142";
        $S4 = openssl_encrypt($f1, $U6, $el, OPENSSL_RAW_DATA || OPENSSL_ZERO_PADDING);
        return base64_encode($S4);
    }
    public static function decrypt_data($f1, $el)
    {
        $aq = base64_decode($f1);
        $el = openssl_digest($el, "\163\150\141\62\65\66");
        $U6 = "\x41\x45\x53\55\61\x32\70\55\105\103\102";
        $qu = openssl_cipher_iv_length($U6);
        $Mg = substr($aq, 0, $qu);
        $f1 = substr($aq, $qu);
        $yb = openssl_decrypt($f1, $U6, $el, OPENSSL_RAW_DATA || OPENSSL_ZERO_PADDING, $Mg);
        return $yb;
    }
}
