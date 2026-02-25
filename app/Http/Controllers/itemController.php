<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;

class itemController extends Controller
{
    public function mainMenu()
    {
        $itemList = Item::all();
        return view('welcome', compact('itemList'));
    }

    public function showCreate()
    {
        return view('create');
    }

    public function create(Request $req)
    {
        $req->validate([
            'name' => "required|string|min:5|max:20",
            'age' => "required|integer|gt:20",
            'address' => "required|string|min:10|max:40",
            'phone' => "required|string|min:9|max:12|starts_with:08",
        ]);

        Item::create([
            'name' => $req->name,
            'age' => $req->age,
            'address' => $req->address,
            'phone' => $req->phone,
        ]);

        return redirect()->route('mainMenu');

    }

    public function showUpdate($id)
    {
        $item = Item::findOrFail($id);
        return view('update', compact('item'));
    }

    public function update(Request $req, $id)
    {
        $req->validate([
            'name' => "required|string|min:5|max:20",
            'age' => "required|integer|gt:20",
            'address' => "required|string|min:10|max:40",
            'phone' => "required|string|min:9|max:12|starts_with:08",
        ]);

        $item = Item::findOrFail($id);
        $item->name = $req->name;
        $item->age = $req->age;
        $item->address = $req->address;
        $item->phone = $req->phone;

        $item->save();

        return redirect()->route('mainMenu');
    }

    public function delete($id)
    {
        $item = Item::findOrFail($id);
        $item->delete();

        return redirect()->route('mainMenu');
    }
}
