<?php

namespace App\Http\Controllers;

use App\Models\Shoe;
use App\Models\Rating;
use App\Models\Gender;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;


class ShoesController extends Controller
{
    public function index(Request $request)
    {
    $ShoesQuery = Shoe::with(['rating', 'gender']);
    $searchParams = [
        's-title' => $request->query('s-title'),
        's-rating' => $request->query('s-rating')
    ];

    if($searchParams['s-title']){
        $ShoesQuery->where('title', 'like', '%'. $searchParams['s-title'].'%');
    };
    if($searchParams['s-rating']){
        $ShoesQuery->where('rating_fk', '=', $searchParams['s-rating']);
    }

    $allShoes = $ShoesQuery->get();
    $shopcart = session()->get('shopcart', []); // 👈 AGREGADO AQUÍ

    return view('shoes.index', [
        'shoes' => $allShoes,
        'ratings' => Rating::all(),
        'searchParams' => $searchParams,
        'shopcart' => $shopcart // 👈 PASAMOS EL CARRITO A LA VISTA
    ]);
    }

    public function view(int $id)
    {

        return view('shoes.view',[
            'shoe' => Shoe::findOrFail($id)
        ]);
    }

    public function create()
    {

        return view('shoes.create',[
            'ratings' => Rating::all(),
            'gender' => Gender::orderBy('name')->get()
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'           => 'required|min:2',
            'price'           => 'required|numeric'
        ],[
            'title.required'        => 'El título debe tener un valor',
            'title.min'             => 'El título debe tener al menos :min caracteres',
            'price.required'        => 'El precio debe tener un valor',
            'price.numeric'         => 'El precio debe ser un valor numérico'
        ]);

        $input = $request->all();
        if($request->hasFile('cover')){
            $input['cover'] = $request->file('cover')->store('covers', 'public');
        }

        $input['gender_fk'] = $request->input('gender_id');
        $shoe = Shoe::create($input);         

        return redirect()
            ->route('shoes.index')
            ->with('feedback.message' , 'el producto <b>'. e($request->title) .'</b> se publicó exitosamente');
    }

    public function delete(int $id)
    {

        return view('shoes.delete',[
            'shoe' => Shoe::findOrFail($id)
        ]);
    }

    public function destroy(int $id)
    {
        $shoe = Shoe::findOrFail($id);
        $shoe -> delete();



        if($shoe->cover){
            dd($shoe->cover);
            Storage::delete($shoe->cover);
        }

        return redirect()
            ->route('shoes.index')
            ->with('feedback.message' , 'el producto <b>'. e($shoe->title) .'</b> se Eliminó exitosamente');

    }
    public function edit(int $id){

        $shoe = Shoe::findOrFail($id);

        return view('shoes.edit', [
            'shoe' => $shoe,
            'genders' => Gender::orderBy('name')->get(),
            'ratings' => Rating::all()
        ]);
    }

    public function update(Request $request, int $id)
    {
          $request->validate([
            'title'           => 'required|min:2',
            'price'           => 'required|numeric',
        ],[
            'title.required'        => 'El título debe tener un valor',
            'title.min'             => 'El título debe tener al menos :min caracteres',
            'price.required'        => 'El precio debe tener un valor',
            'price.numeric'         => 'El precio debe ser un valor numérico',
        ]);


        $shoe = Shoe::findOrFail($id);

        $input = $request->except('_token', '_method');
        $oldCover = $shoe->cover;


        if($request->hasFile('cover')){
            $input['cover'] = $request->file('cover')->store('covers', 'public');
        }

        $shoe->update($input);
        $input['gender_fk'] = $request->input('gender_id');

        if($request->hasFile('cover') && $oldCover){
            Storage::delete($oldCover);
        }



        return redirect()
            ->route('shoes.index')
            ->with('feedback.message' , 'el producto <b>'. e($request->title) .'</b> se actualizó exitosamente');
    }

  }
