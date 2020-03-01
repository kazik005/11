<?php

namespace App\Http\PageRenderers;

use App\Partner;

class CardRenderer extends AbstractPageRenderer
{
    public function render()
    {
        return view('front.pages.card', [
            'page' => $this->page,
        ]);
    }
}
