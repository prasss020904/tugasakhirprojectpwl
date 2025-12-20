<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Menu;

class VisitorController extends Controller
{
    // halaman form search
    public function searchmenu(){
        return view('searchmenu');
    }

    // proses pencarian + filter
    public function actsearchmenu(Request $request){
        $keyword = $request->cari;
        $harga   = $request->harga;
        $stok    = $request->stok;

        $menu = Menu::where('name', 'like', '%' . $keyword . '%');

        // filter harga (murah / mahal)
        if($harga == 'murah'){
            $menu->orderBy('price', 'asc');
        } elseif($harga == 'mahal'){
            $menu->orderBy('price', 'desc');
        }

        // filter stok tersedia saja
        if($stok == 'ada'){
            $menu->where('stock', '>', 0);
        } elseif($stok =='tidak ada'){
            $menu->where('stock', '<', 0);
        }

        $menu = $menu->get();

        return view('actsearchmenu', ['data' => $menu]);
    }
}
