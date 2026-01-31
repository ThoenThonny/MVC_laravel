<?php

namespace App\Http\Controllers;

use App\Models\Pcmodel;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;

use Illuminate\Routing\Controller as BaseController;
use Illuminate\Http\Request;

class Controller extends BaseController
{
      use AuthorizesRequests, ValidatesRequests;
    //get data
    public function index()
    {
        $pcstore = Pcmodel::all();
        return view('Pcstore.index',compact('pcstore'));
    }
    // insert value
   public function create(){
    return view('Pcstore.create');
   }

   public function store(Request $req){
      $req -> validate([
        'pc_name'=>'required',
        'pc_qty'=>'required|numeric',
        'pc_price'=>'required|numeric',
        'pc_images'=>'required|image|mimes:jpg,jpeg,png|max:2048'
      ]);
      $imagesUrl = null;
      if($req->hasFile('pc_images')){
        $file = $req->file('pc_images');
        $filename = time().'.'.$file->getClientOriginalExtension();
        $uploadPath = public_path('uploads/pc_images');
        if(!file_exists($uploadPath)) mkdir($uploadPath,0777,true);
        $file->move($uploadPath,$filename);
        $imagesUrl = url('uploads/pc_images'.$filename); // full  http url
      }
      Pcmodel::created([
        'pc_name'=>$req->pc_name,
        'pc_qty'=>$req->pc_qty,
        'pc_price'=>$req->pc_price,
        'pc_images'=>$imagesUrl
      ]);
   }
}
