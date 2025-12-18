<?php

namespace App\Http\Controllers;
use App\Menu;
use Illuminate\Http\Request;

class VisitorController extends Controller
{
    public function searchmenu(){
        return view("searchmenu");
    }
    public function actsearchmenu(Request $request){
    $namamenu = $request->cari;
    $menu = Menu::where('name', 'like', '%' . $namamenu . '%')->get();
    return view('actsearchmenu', ['data' => $menu]);
}
}
