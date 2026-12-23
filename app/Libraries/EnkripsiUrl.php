<?php

namespace App\Libraries;

class EnkripsiUrl
{
    public $skey;

    public function __construct()
    {
        $this->skey = (string) config('app.url_encrypt_key');
    }

    public function safe_b64encode($string)
    {
        $data = base64_encode($string);
        $data = str_replace(array('+', '/', '='), array('-', '_', ''), $data);

        return $data;
    }

    public function safe_b64decode($string)
    {
        $data = str_replace(array('-', '_'), array('+', '/'), $string);
        $mod4 = strlen($data) % 4;
        if ($mod4) {
            $data .= substr('====', $mod4);
        }

        return base64_decode($data);
    }

    public function encode($value)
    {
        if (! $value) {
            return false;
        }

        return trim($this->safe_b64encode($value));
    }

    public function decode($value)
    {
        if (! $value) {
            return false;
        }

        return trim($this->safe_b64decode($value));
    }
}
