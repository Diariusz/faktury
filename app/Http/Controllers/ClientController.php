<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;
use App\Http\Requests\ClientRequest;

class ClientController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $clients = auth()->user()->clients()->latest()->paginate(10);
        return view('clients.index', compact('clients'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('clients.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ClientRequest $request)
    {
        auth()->user()->clients()->create($request->validated());
        return redirect()->route('clients.index')->with('status','Dodano kontrahenta');
    }

    /**
     * Display the specified resource.
     */
    public function show(Client $client)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Client $client)
    {
        // (opcjonalnie) sprawdź, czy to klient zalogowanego usera:
        abort_unless($client->user_id === auth()->id(), 403);

        return view('clients.edit', compact('client'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ClientRequest $request, Client $client)
    {
        abort_unless($client->user_id === auth()->id(), 403);
        $client->update($request->validated());
        return redirect()->route('clients.index')->with('status','Zaktualizowano kontrahenta');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Client $client)
    {
        abort_unless($client->user_id === auth()->id(), 403);

        $client->delete();

        return redirect()->route('clients.index')->with('status','Usunięto kontrahenta');
    }
}
