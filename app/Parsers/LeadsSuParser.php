<?php

namespace App\Parsers;

use App\Setting;

class LeadsSuParser extends AbstractParser
{
    public function token()
    {
        return Setting::get('leads_su_token');
    }

    public function parse()
    {
        if (!$this->token()) {
            return;
        }

        $result = @json_decode(file_get_contents('http://api.leads.su/webmaster/offers/connectedPlatforms?token=' . $this->token() . '&extendedFields=1&limit=500'));

        dd($result);
    }
}
