<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $data = Product::all();
        return view('product.index', compact('data'));
    }

    public function create()
    {
        return view('product.create');
    }
public function store(Request $r)
{
    $r->validate([
    'nama' => 'required',
    'harga' => 'required|numeric',
    'stok' => 'required|integer',
    'deskripsi' => 'nullable|string'
]);


    Product::create($r->only(['nama', 'harga', 'stok', 'deskripsi']));


    return redirect('/product')->with('success', 'Data berhasil ditambahkan!');
}
    public function edit($id)
    {
        $data = Product::findOrFail($id);
        return view('product.edit', compact('data'));
    }

    public function update(Request $r, $id)
    {
        $r->validate([
            'nama' => 'required',
            'harga' => 'required|numeric',
        ]);

        $data = Product::findOrFail($id);
        $data->update($r->all());

        return redirect('/product')->with('success', 'Data berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $data = Product::findOrFail($id);
        $data->delete();

        return redirect('/product')->with('success', 'Data berhasil dihapus!');
    }
}
