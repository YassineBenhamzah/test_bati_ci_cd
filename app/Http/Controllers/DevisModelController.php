<?php

namespace App\Http\Controllers;

use App\Models\DevisModel;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDevisModelRequest;
use App\Http\Requests\UpdateDevisModelRequest;
use Illuminate\Http\Request;

class DevisModelController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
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
            $devis = $request->validate([
                "name" => "required",
                "email" => "required",
                "telephone" => "required",
                "code_postal" => "required",
                "traveau" => "required",
            ]);
            

            $devis = new DevisModel;
            $devis->name = trim($request->name);
            $devis->email = trim($request->email);
            $devis->telephone = trim($request->telephone);
            $devis->code_postal = trim($request->code_postal);
            $devis->traveau = trim($request->traveau);
            $devis->save();
            return redirect()->back();

    }

    /**
     * Display the specified resource.
     */
    public function show(DevisModel $devisModel)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(DevisModel $devisModel)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateDevisModelRequest $request, DevisModel $devisModel)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(DevisModel $devisModel)
    {
        //
    }
}
