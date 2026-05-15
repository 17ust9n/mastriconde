<?php

namespace App\Http\Controllers;

use App\Models\Nova;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index()
    {
        $news = Nova::all();

        return view('news.index', [
            'news' => $news
        ]);
    }

    public function view(int $id)
    {

        return view('news.view',[
            'new' => Nova::findOrFail($id)
        ]);
    }

    public function create()
    {
        return view('news.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'           => 'required|min:2',
            'publicate_date'    =>  'required'
        ],[
            'title.required'        => 'El título debe tener un valor',
            'title.min'             => 'El título debe tener al menos :min caracteres',
            'publicate_date.required' => 'La fecha debe tener un valor'
        ]);

        // $input = $request->all();

        // $movie = new Movie();
        // $movie->title           = $input['title'];
        // $movie->price           = $input['price'];
        // $movie->release_date    = $input['release_date'];
        // $movie->synopsis        = $input['synopsis'];

        // $movie->save();

        Nova::create($request->all());

        return redirect()
            ->route('news.index')
            ->with('feedback.message' , 'la noticia <b>'. e($request->title) .'</b> se publicó exitosamente');
    }

    public function delete(int $id)
    {

        return view('news.delete',[
            'new' => Nova::findOrFail($id)
        ]);
    }

    public function destroy(int $id)
    {
        $new = Nova::findOrFail($id);
        $new->delete();

        return redirect()
            ->route('news.index')
            ->with('feedback.message' , 'la noticia <b>'. e($new->title) .'</b> se eliminó exitosamente');

    }

        public function edit(int $id){

        return view('news.edit',[
            'new' => Nova::findOrFail($id)
        ]);
    }

    public function update(Request $request, int $id)
    {
          $request->validate([
            'title'           => 'required|min:2',
            'publicate_date'    =>  'required'
        ],[
            'title.required'        => 'El título debe tener un valor',
            'title.min'             => 'El título debe tener al menos :min caracteres',
            'publicate_date.required' => 'La fecha debe tener un valor'
        ]);


        $new = Nova::findOrFail($id);

        $new->update($request->all());

        return redirect()
            ->route('news.index')
            ->with('feedback.message' , 'la noticia <b>'. e($request->title) .'</b> se actualizó exitosamente');
    }

}
