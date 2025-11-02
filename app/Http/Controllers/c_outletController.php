<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class c_outletController extends Controller
{
    public function index(){
        $DataDetailoutlet = DB::table('branches')->paginate(10);
        return view('c_outlet',['branches'=>$DataDetailoutlet]);
    }
}
