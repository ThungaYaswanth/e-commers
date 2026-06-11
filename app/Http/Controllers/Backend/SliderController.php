<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Slider;
use Illuminate\Http\Request;

class SliderController extends Controller
{
    public function index()
    {
        return view('backend.pages.sliders.index'); 
    }
    public function create()
    {
        return view('backend.pages.sliders.create'); 
    }
    public function store(Request $request)
    {
        dd($request->all());
        $request->validate([
            'name' => 'required',
        ]);

        Slider::create([
            'name' => $request->name,
        ]);

        return redirect()->route('sliders.index');
    }
    public function edit($id)
    {
        $slider = Slider::findOrFail($id);

        return view('backend.pages.sliders.edit', compact('slider'));
    }
}
