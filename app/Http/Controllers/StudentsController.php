<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Students;

class StudentsController extends Controller
{
    public function index()
    {
        //
        return view('obaid.firstfile');
    }
    public function store(Request $request)
    {
        $store= new Students;
        $store->Fname=$request->Fname;
        $store->Lname=$request->Lname;
        $store->save();
        // return redirect()->back();
          return redirect()->back()->with('success', 'Student added successfully!');
    }
    public function show(Request $request){
        
        $list= Students::all();
        return view('obaid.list',compact('list'));
        

    }
    use App\Models\User;

    public function edit($id)
    {
        $user = User::findOrFail($id); 
        return view('obaid.update', compact('user')); 
    }
    

}
