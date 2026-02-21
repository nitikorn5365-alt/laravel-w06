<?php

namespace App\Http\Controllers;
use App\Models\Communities;
use Illuminate\Http\Request;

class CommunitiesController extends Controller
{
    public function index()
    {
        $communities = Communities::all();
        return view('communities.index', compact('communities'));
    }

    public function create()
    {
        return view('communities.create');
    }

   public function store(Request $request){
    $data = $request->validate([
        'name' => 'required',
        'lat' => 'required',
        'long' => 'required',
        'district' => 'required',
        'province' => 'required',
    ]);

    Communities::create($data);

    return redirect()->route('communities.index')->with('success','Community has been added');
}

    public function edit(Communities $communities)
    {
        return view('communities.edit', compact('communities'));
    }

    public function update(Request $request, Communities $communities)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'lat'      => ['required'],
            'long'     => ['required'],
            'district' => ['required', 'string', 'max:255'],
            'province' => ['required', 'string', 'max:255'],
        ]);

        $communities->update($data);

        return redirect()->route('communities.index')
            ->with('success', 'Community has been updated');
    }

    public function destroy(Communities $communities)
    {
        $communities->delete();

        return redirect()->route('communities.index')
            ->with('success', 'Community has been deleted');
    }
}