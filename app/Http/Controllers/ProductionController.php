<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Production;
use App\Models\Machine;

class ProductionController extends Controller
{
    public function index(Request $request)
    {
        $q    = $request->query('q');
        $sort = $request->query('sort', 'created_at');
        $dir  = $request->query('dir', 'desc');

        if (!in_array($dir, ['asc', 'desc'])) $dir = 'desc';

        $items = Production::query()
            ->leftJoin('machines', 'machines.id', '=', 'productions.machine_id')
            ->select('productions.*') // penting biar model Production tetap kebaca
            ->with('machine')
            ->when($q, function ($query) use ($q) {
                $query->where(function ($qq) use ($q) {
                    $qq->where('productions.nama_produk', 'like', "%{$q}%")
                       ->orWhere('productions.bahan', 'like', "%{$q}%")
                       ->orWhere('productions.warna_produk', 'like', "%{$q}%")
                       ->orWhere('productions.berat_produk', 'like', "%{$q}%")
                       ->orWhere('productions.keterangan', 'like', "%{$q}%")
                       ->orWhere('machines.nama', 'like', "%{$q}%")
                       ->orWhere('machines.kode', 'like', "%{$q}%");
                });
            });

        $allowedSort = ['created_at','nama_produk','bahan','warna_produk','berat_produk','machine_nama'];
        if (!in_array($sort, $allowedSort)) $sort = 'created_at';

        if ($sort === 'machine_nama') {
            $items->orderBy('machines.nama', $dir);
        } else {
            $items->orderBy("productions.$sort", $dir);
        }

        $items = $items->paginate(10)->withQueryString();

        return view('data.index', compact('items', 'q', 'sort', 'dir'));
    }

    public function create()
    {
        $mesins = Machine::where('is_active', true)->orderBy('nama')->get();
        return view('data.create', compact('mesins'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'machine_id'   => ['required', 'exists:machines,id'],
            'nama_produk'  => ['required', 'string', 'max:255'],
            'warna_produk' => ['nullable', 'string', 'max:255'],
            'berat_produk' => ['nullable', 'string', 'max:255'],
            'bahan'        => ['nullable', 'string', 'max:255'],
            'keterangan'   => ['nullable', 'array'],
            'keterangan.*' => ['nullable', 'string', 'max:500'],
            'issue_status' => ['required', 'in:open,closed'],
        ]);

        $keteranganArray = collect($validated['keterangan'] ?? [])
            ->map(fn($x) => trim((string)$x))
            ->filter()
            ->values();

        $issueStatus = $validated['issue_status'];
        $resolvedAt = $issueStatus === 'closed' ? now() : null;

        $payload = [
            'nama_mesin'   => $validated['nama_mesin'],
            'nama_produk'  => $validated['nama_produk'],
            'warna_produk' => $validated['warna_produk'] ?? null,
            'berat_produk' => $validated['berat_produk'] ?? null,
            'bahan'        => $validated['bahan'] ?? null,
            'keterangan'   => $keteranganArray->isEmpty() ? null : $keteranganArray->implode("\n"),
        ];

        Production::create([
            'machine_id'   => $validated['machine_id'],
            'nama_produk'  => $validated['nama_produk'],
            'warna_produk' => $validated['warna_produk'] ?? null,
            'berat_produk' => $validated['berat_produk'] ?? null,
            'bahan'        => $validated['bahan'] ?? null,
            'keterangan'   => $keteranganArray->isEmpty() ? null : $keteranganArray->implode("\n"),
            'issue_status' => $issueStatus,
            'issue_resolved_at' => $resolvedAt,
        ]);

        return redirect()->route('data.index')->with('success', 'Data berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    public function edit(Production $data)
    {
        $mesins = Machine::where('is_active', true)->orderBy('nama')->get();

        $keteranganRows = $data->keterangan
            ? preg_split("/\r\n|\n|\r/", $data->keterangan)
            : [''];

        return view('data.edit', compact('data', 'mesins', 'keteranganRows'));
    }

    public function update(Request $request, Production $data)
    {
        $validated = $request->validate([
            'machine_id' => ['required', 'exists:machines,id'],
            'nama_produk'  => ['required', 'string', 'max:255'],
            'warna_produk' => ['nullable', 'string', 'max:255'],
            'berat_produk' => ['nullable', 'string', 'max:255'],
            'bahan'        => ['nullable', 'string', 'max:255'],
            'keterangan'   => ['nullable', 'array'],
            'keterangan.*' => ['nullable', 'string', 'max:500'],
            'issue_status' => ['required', 'in:open,closed'],
        ]);

        $keteranganArray = collect($validated['keterangan'] ?? [])
            ->map(fn($x) => trim((string)$x))
            ->filter()
            ->values();

        $issueStatus = $validated['issue_status'];

        $resolvedAt = $issueStatus === 'closed'
            ? ($data->issue_resolved_at ?? now())  
            : null; 

        $data->update([
            'machine_id' => $validated['machine_id'],
            'nama_produk'  => $validated['nama_produk'],
            'warna_produk' => $validated['warna_produk'] ?? null,
            'berat_produk' => $validated['berat_produk'] ?? null,
            'bahan'        => $validated['bahan'] ?? null,
            'keterangan'   => $keteranganArray->isEmpty() ? null : $keteranganArray->implode("\n"),
            'issue_status' => $issueStatus,
            'issue_resolved_at' => $resolvedAt,
        ]);

        return redirect()->route('data.index')->with('success', 'Data berhasil diupdate.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
