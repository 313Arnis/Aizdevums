<?php

namespace App\Http\Controllers;

use App\Models\Aizdevums;
use App\Mail\AtgadinajumaVestule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class AizdevumsController extends Controller
{
    public function index()
    {
        // Atlasām tikai neatdotos un sakārtojam pēc termiņa
        $aizdevumi = Aizdevums::where('ir_atgriezts', false)
            ->orderBy('atgriezsanas_datums', 'asc')
            ->get();

        return view('aizdevumi.index', compact('aizdevumi'));
    }

    public function store(Request $request)
{
    // 1. Apskaties, ko vispār saņem no formas
    // dd($request->all()); 

    $dati = $request->validate([
        'veids' => 'required',
        'prieksmets' => 'required|string',
        'draugs' => 'required|string',
        'drauga_epasts' => 'required|email',
        'aizdosanas_datums' => 'required|date',
        'atgriezsanas_datums' => 'required|date',
    ]);

    try {
        Aizdevums::create($dati);
        return back()->with('success', 'Viss bumbās!');
    } catch (\Exception $e) {
        return back()->withErrors(['db_error' => $e->getMessage()]);
    }
}

    public function show(Aizdevums $aizdevums)
    {
        return view('aizdevumi.show', compact('aizdevums'));
    }

    public function sutitAtgadinajumu(Aizdevums $aizdevums)
    {
        Mail::to($aizdevums->drauga_epasts)->send(new AtgadinajumaVestule($aizdevums));

        return back()->with('success', 'Atgādinājums aizsūtīts!');
    }

    public function destroy(Aizdevums $aizdevums)
    {
        // Izmantojam Route Model Binding (Aizdevums $aizdevums) - kods tīrāks
        $aizdevums->delete();

        return redirect('/')->with('success', 'Manta atzīmēta kā atgriezta!');
    }
}