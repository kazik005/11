<?php

namespace App\Parsers;

use App\Setting;

class AdmitadComParser extends AbstractParser
{
    public function token()
    {
        $id = Setting::get('admitad_com_id');
        $secret = Setting::get('admitad_com_secret');

        if (empty($id) || empty($secret)) {
            return null;
        }

        return base64_encode($id . ':' . $secret);
    }

    public function parse()
    {
        
    }
}
