<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Category;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    public function addToFavourites(int $taskId){
        Task::findOrFail($taskId);
        Auth::user()->favouriteTasks()->syncWithoutDetaching($taskId);
        return response()->json([
            'message' => 'Task has been added to favourites',
        ], 200);
    }

    public function removeFromFavourites(int $taskId){
        Task::findOrFail($taskId);
        Auth::user()->favouriteTasks()->detach($taskId);
        return response()->json([
            'message' => 'Task has been removed from favourites',
        ], 200);
    }

    public function getFavouriteTasks(){
    
        $tasks = Auth::user()->favouriteTasks()->get();
        return response()->json([
            'tasks' => $tasks,
        ], 200);
    }

     public function getAllTasks(){
        $tasks = Task::all();
        return response()->json($tasks, 200);
    }

    public function getTaskUser(int $id){
        $task = Task::findorFail($id)->user;
        return response()->json($task,200);
    }

    public function getTasksByPriority(){
        $tasks = Auth::user()->tasks()->orderByRaw("FIELD(priority, 'high', 'medium', 'low')")->get();
        return response()->json($tasks, 200);
    }

    public function index(){
        $tasks = Auth::user()->tasks;
        return response()->json($tasks, 200);
    }

    public function store(StoreTaskRequest $request){
        
        $user_id = Auth::user()->id;
        $validatedData = $request->validated();
        $validatedData['user_id'] = $user_id;
        $task = Task::create($validatedData);
        return response()->json($task, 201);
    }

    public function update(UpdateTaskRequest $request, $id){

        $user_id = Auth::user()->id;
        $task = Task::findorFail($id);
        if($task->user_id == $user_id){
            $task->update($request-> validated());
            return response()->json($task, 200);
        }
        else{
            return response()->json([
                'message' => 'Unauthorized'
            ], 403);
        }
    }

    public function destroy($id){
        $user_id = Auth::user()->id;
        $task = Task::findorFail($id);
        if($task->user_id == $user_id){
            $task->delete();
            return response()->json(null, 204);
        }
        return response()->json([
                'message' => 'Unauthorized'
            ], 403);
    }

    public function addCategoriesToTask(Request $request, int $taskId){
        $task = Task::findorFail($taskId);
        $task->categories()->attach($request->category_id);
        return response()->json('Category attached successfully', 200);
    }

    public function getTasksCategories(int $taskId){
        $categories = Task::findorFail($taskId)->categories;
        return response()->json($categories,200);
    }

    public function getCategoryTasks(int $categoryId){
        $tasks = Category::findorFail($categoryId)->tasks;
        return response()->json($tasks,200);
    }
}
