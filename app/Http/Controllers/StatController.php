<?php

namespace App\Http\Controllers;

use App\Click;
use App\Partner;
use Illuminate\Support\Facades\Request;

class StatController extends Controller
{
    public function click($hash)
    {
        $partner = Partner::query()
            ->where('hash', $hash)
            ->firstOrFail();

        $click = new Click;
        $click->partner_id = $partner->id;
        $click->ip = Request::ip();
        $click->user_agent = Request::server('HTTP_USER_AGENT');
        $click->referer = Request::server('HTTP_REFERER');
        $click->save();

        return redirect($partner->link);
    }
}
