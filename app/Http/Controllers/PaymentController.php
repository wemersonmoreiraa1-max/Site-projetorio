<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if ($user->role === 'CLIENTE') {
            $payments = Payment::whereHas('appointment', function($q) use($user){ $q->where('cliente_id',$user->id); })->get();
            return view('payments.index', compact('payments'));
        }
        if ($user->role === 'ADMIN') {
            $payments = Payment::all();
            return view('payments.index', compact('payments'));
        }
        abort(403);
    }
}
