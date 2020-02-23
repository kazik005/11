<?php

namespace App\Http\PageRenderers;

use App\Partner;

class LoanRenderer extends AbstractPageRenderer
{
    public function render()
    {
        return view('front.pages.loan', [
            'page' => $this->page,
        ]);
    }
}
