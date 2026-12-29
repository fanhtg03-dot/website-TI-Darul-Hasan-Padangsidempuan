<?php

namespace App\Http\Controllers;

use App\Models\Agenda;

class AgendaPublikController extends Controller
{
    // Menampilkan daftar agenda publik
    public function index()
    {
        $agendas = Agenda::where('status', true)
            ->whereDate('tanggal_mulai', '>=', now()->toDateString())
            ->orderBy('tanggal_mulai', 'asc')
            ->paginate(9);

        return view('pages.agenda.index', compact('agendas'));
    }

    // Menampilkan detail agenda
    public function show($slug)
    {
        $agenda = Agenda::where('slug', $slug)
            ->where('status', true)
            ->firstOrFail();

        return view('pages.agenda.show', compact('agenda'));
    }
}
