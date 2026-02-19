<?php

namespace App\Http\Controllers;
use App\Models\Cook;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class CookController extends Controller
{
   public function index()
    {
        $cooks = Cook::all();
        return view('home', ['cooks' => $cooks]);
    }
    public function show(Cook $khana)
    {

        return view('cook-detail', compact('khana'));
    }

    public function show2()
    {
        $cooks = Cook::all();
        return view('cook-about', compact('cooks'));
    }

    public function show3()
    {
        $cooks = Cook::all();
        return view('cook-contact', compact('cooks'));
    }
      public function edit29(Cook $cook)
        {
        

        return view ('admin.dishes.edit', compact('cook'));
        }
    
}
