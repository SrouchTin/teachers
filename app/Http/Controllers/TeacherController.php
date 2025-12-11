<?php

namespace App\Http\Controllers;

use App\Models\TeacherModel;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    public function index(){
        $teachers = TeacherModel::get();
        return view('teacher',compact('teachers'));
    }
    public function create(){
        return view('teacher.add-teacher');
    }
    public function store(Request $request){
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'gender' => 'required |string|',
            'skill' => 'required|string|max:255',
            'dob' => 'required|date',
            'salary' => 'required|numeric',
        ]);
        TeacherModel::create($validated);
        return redirect('/teachers');
    }

    public function edit($id){
        $teacher = TeacherModel::findOrFail($id);
        return view('teacher.edit-teacher',compact('teacher'));
    }
    public function update(Request $request, $id){
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'gender' => 'required|string|',
            'skill' => 'required|string|max:255',
            'dob' => 'required|date',
            'salary' => 'required|numeric',
        ]);
        $teacher = TeacherModel::findOrFail($id);
        $teacher->update($validated);

        return redirect('/teachers');  
    }

    public function destroy($id){
        $teacher = TeacherModel::findOrFail($id);
        $teacher->destroy($id);
        return redirect('/teachers')->with('success','Delete successfully');
    }
}
