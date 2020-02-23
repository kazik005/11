<?php

namespace App\Http\Controllers;

use App\Partner;
use App\PaymentSystem;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class AjaxController extends Controller
{
    public function partners(Request $request)
    {
        $request->validate([
            'type' => ['required', 'string', Rule::in([Partner::TYPE_LOAN, Partner::TYPE_CARD, Partner::TYPE_CASH, Partner::TYPE_REFINANCE])],
        ]);

        return Partner::query()
            ->where('type', $request->type)
            ->get([
                'id',
                'name',
                'image',
                'rate',
                'min',
                'max',
                'min_age',
                'max_age',
                'min_term',
                'max_term',
                'hash',
            ]);
    }

    public function paymentSystems()
    {
        return PaymentSystem::query()->get([
            'id',
            'name',
        ]);
    }
}
