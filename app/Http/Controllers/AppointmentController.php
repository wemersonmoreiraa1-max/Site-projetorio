<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AppointmentController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if ($user->role === 'CLIENTE') {
            $appointments = Appointment::where('cliente_id',$user->id)->get();
            return view('appointments.index', compact('appointments'));
        }

        if ($user->role === 'FUNCIONARIO') {
            $appointments = Appointment::where('funcionario_id',$user->id)->get();
            return view('appointments.index', compact('appointments'));
        }

        abort(403);
    }

    public function create()
    {
        $services = Service::where('ativo',true)->get();
        return view('appointments.create', compact('services'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'service_id'=>'required|exists:services,id',
            'inicio'=>'required|date',
        ]);

        $service = Service::find($data['service_id']);
        $inicio = new \DateTime($data['inicio']);
        $fim = (clone $inicio)->modify('+' . $service->duracao_min . ' minutes');

        $appointment = Appointment::create([
            'cliente_id'=>Auth::id(),
            'service_id'=>$service->id,
            'inicio'=>$inicio->format('Y-m-d H:i:s'),
            'fim'=>$fim->format('Y-m-d H:i:s'),
            'status'=>'AGENDADO'
        ]);

        return redirect()->route('appointments.index')->with('status','Agendamento criado');
    }

    public function cancel($id)
    {
        $appt = Appointment::findOrFail($id);
        $this->authorize('update', $appt);
        $appt->status = 'CANCELADO';
        $appt->save();
        return back()->with('status','Agendamento cancelado');
    }
}
