<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Todo;
use App\Models\Category;
use App\Http\Requests\TodoRequest;

class TodoController extends Controller
{
    //
    public function index()
    {
        $todos = Todo::with('category')->get();
        $categories = Category::all();
        return view('index',compact('todos','categories'));
    }

    public function store(TodoRequest $request)
    {
        $todo = $request->only(['content','category_id']);
        Todo::create($todo);

        return redirect('/')->with('message', 'Todoを作成しました。');
    }

    public function update(TodoRequest $request)
    {
        $content = $request->input('content');
        $id = $request->input('id');
        $todo = Todo::find($id);
        $todo->content = $content;
        $todo->save();

        return redirect('/')->with('message', 'Todoを更新しました。');
    }

    public function destroy(Request $request)
    {
        $id = $request->input('id');
        $todo = Todo::findOrFail($id);
        $todo->delete();

        return redirect('/')->with('message', 'Todoを削除しました。');
    }

    public function search(Request $request)
    {
        $todos = Todo::with('category')->CategorySearch($request->category_id)->keywordSearch($request->keyword)->get();
        $categories = Category::all();

        return view('index', compact('todos', 'categories'));
    }
}
