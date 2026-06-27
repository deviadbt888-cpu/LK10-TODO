<?php

namespace App\Http\Controllers\Todo;

use App\Http\Controllers\Controller;
use App\Models\Todo;
use Illuminate\Http\Request;
use App\Http\Requests\TodoRequest;

class TodoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $todos = Todo::search($request->query('search'))->get();
        return view('todo.app', compact('todos'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(TodoRequest $request)
    {
        $validated = $request->validated();

        $data = [
            'task' => $validated['task'],
            'is_done' => false
        ];
        Todo::create($data);

        return redirect()->route('todo')->with('success', 'Data Berhasil Disimpan');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(TodoRequest $request, string $id)
    {
        $validated = $request->validated();
        $todo = Todo::findOrFail($id);

        $todo->update([
            'task' => $validated['task'],
            'is_done' => $request->boolean('is_done')
        ]);

        return redirect()->route('todo')->with('success', 'Task berhasil diubah');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $todo = Todo::findOrFail($id);
        $todo->delete();
        return redirect()->route('todo')->with('success', 'Task berhasil dihapus');
    }

    // API endpoint - mengembalikan data JSON
    public function apiIndex()
    {
        $todos = Todo::all();
        return response()->json([
            'status' => 'success',
            'data' => $todos
        ], 200);
    }
}
