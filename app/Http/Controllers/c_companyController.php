<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CompanyProfile;
use Illuminate\Support\Facades\DB;

class c_companyController extends Controller
{
    public function index(){
        $DataDetailcompany = DB::table('company_profiles')->get();
        return view('company_detail',['company_profiles'=>$DataDetailcompany]);
    }
}
