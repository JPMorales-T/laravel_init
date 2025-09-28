<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\File;


class FileController extends Controller
{
    //
    public function index(){
        $ficheros = File::all();
        return view('content.pages.pages-page2',['ficheros'=>$ficheros]);
    }

    public function store(Request $request){
        $name = $request->file('file')->getClientOriginalName();
        $path = $request->file('file')->store('public/files');
        $array = explode('public', $path);


        $save = new File;
        $save->name = $name;
        $save->path = 'storage'.$array[1];
        $save->save();

        return redirect('page-2')->with('status', 'File has been uploaded sucesfully in laravel');

    }
}
