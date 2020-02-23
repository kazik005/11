<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\PaymentSystems\StorePaymentSystemRequest;
use App\Http\Requests\PaymentSystems\UpdatePaymentSystemRequest;
use App\Http\Resources\PaymentSystemResource;
use App\PaymentSystem;
use Illuminate\Http\Request;

class PaymentSystemsController extends Controller
{
    /**
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function index()
    {
        return PaymentSystemResource::collection(PaymentSystem::query()
            ->orderBy('created_at', 'desc')
            ->paginate(50));
    }

    /**
     * @return PaymentSystem[]|\Illuminate\Database\Eloquent\Collection
     */
    public function select()
    {
        return PaymentSystem::get(['id', 'name']);
    }

    /**
     * @param StorePaymentSystemRequest $request
     * @return PaymentSystemResource
     */
    public function store(StorePaymentSystemRequest $request)
    {
        $paymentSystem = new PaymentSystem;
        $paymentSystem->slug = $request->slug;
        $paymentSystem->name = $request->name;
        $paymentSystem->save();

        return new PaymentSystemResource($paymentSystem);
    }

    /**
     * @param PaymentSystem $paymentSystem
     * @return PaymentSystemResource
     */
    public function show(PaymentSystem $paymentSystem)
    {
        return new PaymentSystemResource($paymentSystem);
    }

    /**
     * @param UpdatePaymentSystemRequest $request
     * @param PaymentSystem $paymentSystem
     * @return PaymentSystemResource
     */
    public function update(UpdatePaymentSystemRequest $request, PaymentSystem $paymentSystem)
    {
        $paymentSystem->slug = $request->slug;
        $paymentSystem->name = $request->name;
        $paymentSystem->save();

        return new PaymentSystemResource($paymentSystem);
    }

    /**
     * @param PaymentSystem $paymentSystem
     * @throws \Exception
     */
    public function destroy(PaymentSystem $paymentSystem)
    {
        $paymentSystem->delete();
    }
}
