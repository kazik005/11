<?php

namespace App\Parsers;

use App\Partner;
use App\Setting;
use GuzzleHttp\Client;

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

    public function updateStatuses()
    {
        // Get access token
        $client = new Client([
            'timeout'  => 5.0,
        ]);
        $response = $client->post('https://api.admitad.com/token/', [
            'form_params' => [
                'client_id' => Setting::get('admitad_com_id'),
                'scope' => 'advcampaigns websites',
                'grant_type' => 'client_credentials',
            ],
            'headers' => [
                'Authorization' => 'Basic ' . base64_encode(Setting::get('admitad_com_id') . ':' . Setting::get('admitad_com_secret')),
            ],
        ]);
        $body = json_decode((string) $response->getBody(), true);
        $accessToken = $body['access_token'];

        $websites = json_decode((string) $client->get('https://api.admitad.com/websites/v2/', [
            'headers' => [
                'Authorization' => 'Bearer ' . $accessToken,
            ],
        ])->getBody(), true);

        Partner::query()
            ->where('domain', 'ad.admitad.com')
            ->where('external_id', '=', null)
            ->update([
                'is_active' => false,
            ]);

        $partners = Partner::query()
            ->where('domain', 'ad.admitad.com')
            ->where('external_id', '!=', null)
            ->get();

        foreach($partners as $partner) {
            $offer = @json_decode((string) $client->get('https://api.admitad.com/advcampaigns/' . $partner->external_id . '/', [
                'headers' => [
                    'Authorization' => 'Bearer ' . $accessToken,
                ],
            ])->getBody(), true);

            $partner->is_active = $offer && $offer['status'] === 'active';
            $partner->save();
        }
    }
}
