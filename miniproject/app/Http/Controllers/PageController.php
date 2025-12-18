<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Menu;
use App\User;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;


class PageController extends Controller
{
public function index()
{
    $menu = Menu::orderBy('id','desc')->get();
    return view('index', ['menu' => $menu]);
}


    public function create()
    {
        return view('create');
    }

    public function store(Request $request)
    {
        $fileName = null;
        if ($request->hasFile('poster')) {
            $fileName = time() . '-' . $request->file('poster')->getClientOriginalName();
            $request->file('poster')->storeAs('poster', $fileName, 'public');
        }

        Menu::create([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
            'poster' => $fileName
        ]);

        return redirect('/menu') -> with('alert' , 'Menu berhasil ditambah');
    }

    public function edit($id)
    {
        $menu = Menu::find($id);
        return view('edit', ['menu' => $menu]);
    }

    public function update(Request $request, $id)
    {
        $menu = Menu::find($id);

        if ($request->hasFile('poster')) {
            if ($menu->poster) {
                Storage::disk('public')->delete('poster/' . $menu->poster);
            }
            $fileName = time() . '-' . $request->file('poster')->getClientOriginalName();
            $request->file('poster')->storeAs('poster', $fileName, 'public');
            $menu->poster = $fileName;
        }

        $menu->name = $request->name;
        $menu->description = $request->description;
        $menu->price = $request->price;
        $menu->stock = $request->stock;
        $menu->save();

        return redirect('/menu')-> with('alert','Menu berhasil diubah');
    }

    public function delete($id)
    {
        $menu = Menu::find($id);
        if ($menu->poster) {
            Storage::disk('public')->delete('poster/' . $menu->poster);
        }
        $menu->delete();

        return redirect('/menu')->with('alert','Menu berhasil dihapus');
    }
    public function users(){

    $users = User::orderBy('id', 'desc')->get();

    return view('users', ['key' => 'users', 'usr' => $users ]);
}
 public function useraddform(){
        return view("useraddform",["key"=>"users"]);
    }
public function usersave(Request $request) {
    if ($request->hasFile('foto')) {
        $file_name = time() . '-' .  $request->file('foto')->getClientOriginalName();
        $request->file('foto')->storeAs('foto', $file_name, 'public');
    } else {
        $file_name = null;
    }

    User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => bcrypt($request->password),
        'foto' => $file_name,
    ]);

    return redirect('/users')->with('alert', 'Data berhasil disimpan');
}
public function userdelete($id)
{
    $user = User::find($id);

    if ($user->foto) {
        Storage::disk('public')->delete('foto/' . $user->foto);
    }

    $user->delete();

    return redirect('/users')->with('alert', 'Data berhasil dihapus');
}
public function changepass(){

    return view('changepass', ['key' => 'users']);
}

public function updatepass(Request $request){
    $user = Auth::user();
    if(!Auth::attempt([
        'email'=> $user->email,
        'password'=> $request->password_lama
    ])){
        return redirect('/changepass');
    }
    $user->update(['password'=> bcrypt($request->password_baru),]);
    return redirect('changepass') ->with('alert', 'Password berhasil diubah');;
}

}