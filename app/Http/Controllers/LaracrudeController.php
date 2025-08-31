<?php

namespace App\Http\Controllers;

use App\Models\laracrude;
use Illuminate\Http\Request;

class LaracrudeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
      $data=laracrude::get();
      return view('test.index',compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
    return view('test.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
     laracrude::create($request->all());
     return redirect()->route('test.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(laracrude $laracrude)
    {
       //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(laracrude $test)
    {
     return view('test.edit',compact('test'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, laracrude $test)
    {
         $test->update($request->all());
      return redirect()->route('test.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(laracrude $test)
    {
         $test->delete();
      return redirect()->route('test.index');
    }
}
