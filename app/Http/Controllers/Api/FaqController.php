<?php

namespace App\Http\Controllers\Api;

use App\Faq;
use App\Http\Controllers\Controller;
use App\Http\Requests\FaqRequest;
use App\Http\Requests\LangRequest;
use App\Http\Resources\FaqResource;
use Illuminate\Http\Request;

class FaqController extends Controller
{
    /**
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function index()
    {
        return FaqResource::collection(Faq::query()
            ->orderBy('created_at', 'desc')
            ->paginate(50));
    }

    /**
     * @param FaqRequest $request
     * @return FaqResource
     */
    public function store(FaqRequest $request)
    {
        $faq = new Faq;
        $faq->answer = $request->answer;
        $faq->question = $request->question;
        $faq->icon = $request->icon;
        $faq->save();

        return new FaqResource($faq);
    }

    /**
     * @param Faq $faq
     * @return FaqResource
     */
    public function show(Faq $faq)
    {
        return new FaqResource($faq);
    }

    /**
     * @param FaqRequest $request
     * @param Faq $faq
     * @return FaqResource
     */
    public function update(FaqRequest $request, Faq $faq)
    {
        $faq->answer = $request->answer;
        $faq->question = $request->question;
        $faq->icon = $request->icon;
        $faq->save();

        return new FaqResource($faq);
    }

    /**
     * @param Faq $faq
     * @throws \Exception
     */
    public function destroy(Faq $faq)
    {
        $faq->delete();
    }
}
