<?php

namespace App\Http\Controllers;

use App\Models\Business;
use Illuminate\Http\Request;

abstract class Controller
{
    protected function currentBusiness(Request $request): Business
    {
        return $request->attributes->get('current_business')
            ?? abort(404, 'Usaha aktif tidak ditemukan.');
    }
}
