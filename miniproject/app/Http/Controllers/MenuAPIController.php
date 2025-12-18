<?php

namespace App\Http\Controllers;
Use App\Menu;

use Illuminate\Http\Request;

class MenuAPIController extends Controller
{
    public function apimenu(){
        $menu = Menu::orderBy('id', 'desc')->get();
        return response()->json([
            'succsess' => true,
            'message' => "berhasil ditambahkan",
            'data' => $menu
        ],200);
    }
}
