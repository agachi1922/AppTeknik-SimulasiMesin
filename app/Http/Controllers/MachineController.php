<?php

namespace App\Http\Controllers;

use App\Models\Machine;
use Illuminate\Http\Request;

class MachineController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->query('q');

        $machines = Machine::query()
            ->when($q, fn($qq) => $qq->where('kode','like',"%$q%")
                                   ->orWhere('nama','like',"%$q%")
                                   ->orWhere('lokasi','like',"%$q%"))
            ->orderBy('is_active', 'desc')
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        return view('admin.mesin.index', compact('machines', 'q'));
    }

    public function create()
    {
        return view('admin.mesin.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kode' => ['required','string','max:50','unique:machines,kode'],
            'nama' => ['required','string','max:255'],
            'lokasi' => ['nullable','string','max:255'],
            'is_active' => ['nullable'],
        ]);

        $data['is_active'] = $request->boolean('is_active');

        Machine::create($data);

        return redirect()->route('admin.mesin.index')->with('success','Mesin berhasil ditambahkan.');
    }

    public function edit(Machine $machine)
    {
        return view('admin.mesin.edit', compact('machine'));
    }

    public function update(Request $request, Machine $machine)
    {
        $data = $request->validate([
            'kode' => ['required','string','max:50','unique:machines,kode,'.$machine->id],
            'nama' => ['required','string','max:255'],
            'lokasi' => ['nullable','string','max:255'],
            'is_active' => ['nullable'],
        ]);

        $data['is_active'] = $request->boolean('is_active');

        $machine->update($data);

        return redirect()->route('admin.mesin.index')->with('success','Mesin berhasil diupdate.');
    }

    public function destroy(Machine $machine)
    {
        $machine->delete();
        return redirect()->route('admin.mesin.index')->with('success','Mesin berhasil dihapus.');
    }

    public function show(Machine $machine)
    {
        $machine->load(['productions:id,machine_id,nama_produk,created_at']);

        $produk = $machine->productions
            ->pluck('nama_produk')
            ->filter()
            ->unique()
            ->values();

        return response()->json([
            'id'         => $machine->id,
            'kode'       => $machine->kode,
            'nama'       => $machine->nama,
            'lokasi'     => $machine->lokasi,
            'is_active'  => (bool) $machine->is_active,
            'spesifikasi'=> $machine->spesifikasi,
            'produk'     => $produk,
        ]);
    }
}
