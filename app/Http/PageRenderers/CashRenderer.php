<?php

namespace App\Http\PageRenderers;

use App\Partner;

class CashRenderer extends AbstractPageRenderer
{
    public function render()
    {
        return view('front.pages.cash', [
            'page' => $this->page,
        ]);
    }
}
