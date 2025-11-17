<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Language;
use Illuminate\Http\Request;
use Symfony\Component\CssSelector\Node\FunctionNode;
use App\Http\Requests\StoreEmployeeRequest;
use App\Http\Requests\UpdateEmployeeRequest;

class EmployeeController extends Controller
{
  public function index(){


    $employees= Employee::with('languages')->get();
    return view('employees.index',compact('employees'));

  }
  public function create(){
    $languages=Language::all();
    return view('employees.create',compact('languages'));
  }
  public function store(StoreEmployeeRequest $request){
    $employee = Employee::create($request->validated());
    $employee->languages()->sync($request->languages);
    return redirect()->route('employees.index')->with('success','employee created');
  }

  public function edit(Employee $employee){
    $languges= Language::all();
    $employee->load('languages');
    return view('employees.edit',compact('languges','employee'));
  }
  public function update(UpdateEmployeeRequest $request, Employee $employee){
    $employee->update($request->validated());
    $employee->languages()->sync($request->languages);
    return redirect()->route('employee.index')->with('success','employee updated');

  }
  public function destroy(Employee $employee){
    $employee->delete();
    return redirect()->route('employee.index')->with('success','employee deleted');

  }
}
