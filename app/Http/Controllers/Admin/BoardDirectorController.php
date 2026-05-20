<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Faq;


class BoardDirectorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function __construct()
    {

        $this->middleware('permission:board-of-director-view,admin', ['only' => ['index']]);
        $this->middleware('permission:board-of-director-create,admin', ['only' => ['create']]);
        $this->middleware('permission:board-of-director-edit,admin', ['only' => ['edit']]);
        $this->middleware('permission:board-of-director-delete,admin', ['only' => ['destroy']]);
    }

    public function index()
    {
        $get_data = Faq::get();
        return view('backend.aboutus.directors.directorlist')->with(compact('get_data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
