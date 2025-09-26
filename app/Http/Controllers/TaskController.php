<?php

namespace App\Http\Controllers;

use App\Models\Task\Task;
use Illuminate\Http\Request;
use SweetAlert2\Laravel\Swal;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'name'=>'required',
        ],[
            'name.required' => 'Please enter at least one task',
        ]);

        $tasks = new Task(); //why we create a new instance
        $tasks->name = $request->name;
        $tasks->save();
        // Swal::success([
        //     'title' => 'Task added',
        // ]);
        flash()->success('Task Added');
        return back(); 
    }

    public function show()
    {
        $tasks = Task::latest()->get();
        // dd($tasks);
        return view('dashboard', compact('tasks'));
    }

    public function edit($id)
    {
        $tasks = Task::find($id);
        return view('edit', compact('tasks'));
    }

    public function update(Request $request,$id)
    {
        $request->validate([
            'name'=> 'required',
        ],[
            'name.required' => 'Please enter at least one task',
        ]);

        $tasks = Task::find($id);
        $tasks->name = $request->name;
        $tasks->save();
        // Swal::success([
        //     'title' => 'Task Updated',
        // ]);
        flash()->info('Task Updated');
        return redirect()->route('task.show');

    }

    public function delete($id)
    {
        $tasks = Task::find($id);
        $tasks->delete();
        // Swal::success([
        //     'title' => 'Task Deleted Successfully',
        // ]);
        flash()->success('Task Deleted Successfully');
        return back();

    }

}
