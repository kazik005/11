<?php

namespace App\Http\PageRenderers;

use App\Partner;

class PartnersRenderer extends AbstractPageRenderer
{
    public function render()
    {
        return view('front.pages.partners', [
            'page' => $this->page,
            'partners' => Partner::query()
                ->orderBy('id', 'desc')
                ->get(),
        ]);
    }
}
