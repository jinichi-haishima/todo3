<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Http\Requests\CategoryRequest;

class CategoryController extends Controller
{
    //
    public function index()
    {
        $categories = Category::all();
        return view ('category' ,compact('categories'));

    }

    public function store(CategoryRequest $request)
    {
        $category = $request->only(['name']);
        Category::create($category);
        return redirect('/categories')->with('message','カテゴリーを登録しました。');
    }

    public function update(CategoryRequest $request)
    {   
        $name = $request->input('name');
        $id = $request->input('id');
        $category = Category::find($id);
        $category ['name'] = $name;
        $category->save();

        return redirect('/categories')->with('message','カテゴリーを更新しました。');
    }

    public function destroy(Request $request)
    {
        $id = $request->input('id');
        $category = Category::find($id);
        $category->delete();

        return redirect('/categories')->with('message','カテゴリーを削除しました。');
    }
}
