<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::all();
        return view('services.index', compact('services'));
    }

    public function create()
    {
        return view('services.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nome'=>'required|string',
            'duracao_min'=>'required|integer',
            'preco'=>'required|numeric'
        ]);
        Service::create($data);
        return redirect()->route('services.index')->with('status','Serviço criado');
    }

    public function edit(Service $service)
    {
        return view('services.edit', compact('service'));
    }

    public function update(Request $request, Service $service)
    {
        $data = $request->validate(['nome'=>'required','duracao_min'=>'required|integer','preco'=>'required|numeric']);
        $service->update($data);
        return redirect()->route('services.index')->with('status','Serviço atualizado');
    }

    public function destroy(Service $service)
    {
        $service->delete();
        return back()->with('status','Serviço removido');
    }
}
