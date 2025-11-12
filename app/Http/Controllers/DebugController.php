<?php

namespace App\Http\Controllers;

use App\Models\Province;
use App\Models\Village;
use App\Models\Regency;
use Illuminate\Http\Request;

class DebugController extends Controller
{
    public function index(){
        $kelurahan=Village::find(1101062010);
        dd($kelurahan->district->regency->province);
    }
}
