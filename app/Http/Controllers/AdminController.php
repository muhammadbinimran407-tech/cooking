<?php

namespace App\Http\Controllers;
use App\Models\Cook;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
class AdminController extends Controller
{public function sidebar(){
    $khao=Cook::all();
        
    return view ('admin.dishes.sidebardishes', compact('khao'));


    }
    public function sidebar2(){
        $dishes = Cook::all();
    return view ('admin.dishes.sidebarorder', compact('dishes'));


    } public function sidebar3(){
        $dishes = Cook::all();
    return view ('admin.dishes.users', compact('dishes'));


    }
    public function sidebar4(){
        
        return view ('admin.dishes.review');
    }
    public function dashboard(){

    return view ('admin.dashboard');
    }
  
    public function dashboard23(Request $request){

$request->validate([
    'name' => ['required', 'string'],
    'price' => ['required', 'numeric'],
    'description'=> ['required', 'string'],
    'available' => ['boolean'],
    'bio' => ['nullable', 'string'],
    'category' => ['required', 'string'],
    'specialty' => ['required', 'string'],
    'email' => ['nullable', 'email'],
    'cover_image' => ['required', 'mimes:jpeg,png,jpg,gif,svg', 'max:2048'],
    'ingredients' => ['required', 'string'],
]);
$slug = Str::slug($request->name);
if($request->hasFile('cover_image')){
    $image=$request->file('cover_image');
    $imagekanam='img'.time().'.'.$image->getClientOriginalExtension();
    $image->storeAs('cook_images', $imagekanam,'public');
}

Cook::create([
    'name' => $request->name,
    'price' => $request->price,
    'description' => $request->description,
    'image_url' => null,
    'bio' => $request->bio ,
    'Category' => $request->category,
    'specialty' => $request->specialty,
    'email' => $request->email,
    'ingredients' => $request->ingredients,
    'slug' => $slug,
    'available' => $request->has('available') ? true : false,
    'cover_image' => 'cook_images/'.$imagekanam
]);
return redirect()->route('formsidebardishes')->with('success', 'Cook added successfully!');
    
    }
}
