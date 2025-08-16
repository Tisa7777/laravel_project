<?php

namespace App\Http\Controllers;
use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    
    /*public function index()
    {
        return Student::orderBy('name')->get();

    }
    */
    public function index()
    {
        // $students = Student::all();
        $students = Student::lastest('sid')->paginate(10);
        return view('students.index', compact('students'));
    }
    public function create(){
        return view('students.create');
    }
    /**
     * Show the form for creating a new resource.
     */
    

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'gender' => 'required|string',
            'major' => 'required|string',
            'year' => 'required|numeric',
        ]);
        Student::create($request->all());
        return redirect()
            ->route('students.index')
            ->with('success', 'Student added.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $student = Student::findOrFail($id);
        return view('students.show', compact('student'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $student = Student::findOrFail($id);
        return view('students.edit', compact('student'));
    }

    public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);
        $request->validate([
            'name' => 'required|string',
            'gender' => 'required|string',
            'major' => 'required|string',
            'year' => 'required|numeric',
        ]);
        $student->update($request->all());
        return redirect()->route('students.index')->with('success', 'Student updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $student = Student::findOrFail($id);
        $student->delete();
        return redirect()->route('students.index')->with('success', 'Student deleted.');
    }
}
