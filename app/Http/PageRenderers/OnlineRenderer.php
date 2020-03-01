<?php

namespace App\Http\PageRenderers;

use App\Partner;

class OnlineRenderer extends AbstractPageRenderer
{
    public function render()
    {
        return view('front.pages.online', [
            'page' => $this->page,
        ]);
    }
}
