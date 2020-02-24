<?php

namespace App\Http\Controllers;

use App\Click;
use App\Partner;
use GeoIp2\Database\Reader;
use DeviceDetector\DeviceDetector;
use Illuminate\Support\Facades\Request;
use DeviceDetector\Parser\Device\DeviceParserAbstract;

class StatController extends Controller
{
    /**
     * @param $hash
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     * @throws \GeoIp2\Exception\AddressNotFoundException
     * @throws \MaxMind\Db\Reader\InvalidDatabaseException
     */
    public function click($hash)
    {
        $partner = Partner::query()
            ->where('hash', $hash)
            ->firstOrFail();

        $click = new Click;
        $click->partner_id = $partner->id;

        $ip = Request::ip();
        if (!empty($ip)) {
            $click->ip = $ip;
            try {
                $reader = new Reader(base_path('vendor/lysenkobv/maxmind-geolite2-database/city.mmdb'));
                $record = $reader->city($ip);
                $click->continent = $record->continent->names['ru'];
                $click->country = $record->country->names['ru'];
                $click->country_code = $record->country->isoCode;
                $click->city = $record->city->names['ru'];
            } catch(\Exception $e) {}
        }

        $referer = Request::server('HTTP_REFERER');
        if (!empty($referer)) {
            $click->referer = $referer;
            $click->referer_domain = parse_url($referer, PHP_URL_HOST);
        }

        $ua = Request::server('HTTP_USER_AGENT');
        if (!empty($ua)) {
            $click->user_agent = $ua;
            $dd = new DeviceDetector($ua);
            $dd->parse();
            if ($dd->isBot()) {
                $click->is_bot = true;
                $click->bot = $dd->getBot();
            } else {
                $click->os = $dd->getOs()['name'] ?? null;
                $client = $dd->getClient();
                $click->client_type = $client['type'];
                $click->client_name = $client['name'];
                $click->client_version = $client['version'];
                $click->device_type = $dd->getDeviceName();
            }
        }

        $click->save();

        return redirect($partner->link);
    }
}
