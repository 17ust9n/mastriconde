<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Shoe;

class AgeVerificationController extends Controller
{
    public function show(int $id){
        return view('shoes.age-verification',[
            'shoe' => Shoe::findOrFail($id)
        ]);
    }

    public function save(Request $request, int $id)
    {
        $request->session()->put('age-verified', true);

        return to_route('shoes.view', ['shoe' => $id]);
    }
}
