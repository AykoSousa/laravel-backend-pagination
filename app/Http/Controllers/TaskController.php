<?php

namespace App\Http\Controllers;

use App\Models\Task;
use DB;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index()
    {
        return DB::table('tasks')->simplePaginate(10);   
    }

    public function store(Request $request)
    {
        Task::create($request->all());
    }

    public function show(Task $task)
    {
        return $task;
    }

    public function update(Request $request, Task $task)
    {
        $task->update($request->all());
    }

    public function destroy(Task $task)
    {
        $task->delete();
    }
}
