<?php

namespace App\Http\Controllers;

use App\Models\Center;
use Illuminate\Http\Request;

class FeaneController extends Controller
{
    public function index()
    {
        return view('frontend/pages/eane');
    }
      public function form()
    {
        return view('frontend.pages.form');
    }

    public function store(Request $request)
    {
        $stu = new Center([
            'name' => $request->get('name'),
        ]);
        $stu->save();
        return redirect()->back();
    }
}
