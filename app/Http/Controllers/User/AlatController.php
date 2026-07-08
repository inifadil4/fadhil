<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\AlatCamping;

class AlatController extends Controller
{
    public function index()
    {
        $alat = AlatCamping::where('status','Tersedia')->get();

        return view('user.alat.index',compact('alat'));
    }
}