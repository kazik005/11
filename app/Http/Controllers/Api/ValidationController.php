<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Rules\SlugUniqueRule;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class ValidationController extends Controller
{
    public function isUniqueSlug(Request $request)
    {
        $this->validate($request, [
            'table' => 'required|string|in:pages,posts,categories',
            'column' => 'required|string|in:slug',
            'ignore' => 'nullable|integer',
            'value' => 'nullable|string',
        ]);

        return $this->result((new SlugUniqueRule($request->table, $request->column, $request->ignore))->passes('__NONE__', $request->value));
    }

    protected function result($result)
    {
        return response()->json([
            'result' => $result,
        ]);
    }
}
