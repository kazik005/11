<?php

namespace App\Http\PageRenderers;

use App\Partner;

class CreditCardRenderer extends AbstractPageRenderer
{
    public function render()
    {
        return view('front.pages.credit-card', [
            'page' => $this->page,
        ]);
    }
}
