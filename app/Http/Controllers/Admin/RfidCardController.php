<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RfidCard;
use Illuminate\Http\Request;

class RfidCardController extends Controller
{
    private function normalizeUid(string $uid): string
    {
        $uid = trim($uid);
        $uid = strtoupper($uid);
        $uid = str_replace(['-', ' '], ':', $uid);
        $uid = preg_replace('/:+/', ':', $uid);
        $uid = trim($uid, ':');
        return $uid;
    }

    public function index(Request $request)
    {
        $q = $request->query('q');

        $cards = RfidCard::query()
            ->when($q, function ($qry) use ($q) {
                $qry->where('uid', 'like', "%{$q}%")
                    ->orWhere('owner_name', 'like', "%{$q}%")
                    ->orWhere('role', 'like', "%{$q}%");
            })
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.rfid-cards.index', compact('cards', 'q'));
    }

    public function create()
    {
        return view('admin.rfid-cards.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'uid' => 'required|string|max:32',
            'owner_name' => 'nullable|string|max:120',
            'role' => 'nullable|in:tech,maint',
            'is_active' => 'nullable|boolean',
        ]);

        $data['uid'] = $this->normalizeUid($data['uid']);
        $data['is_active'] = (bool)($data['is_active'] ?? true);

        RfidCard::create($data);

        return redirect()->route('admin.rfid-cards.index')->with('status', 'Kartu RFID berhasil ditambahkan.');
    }

    public function edit(RfidCard $rfid_card)
    {
        return view('admin.rfid-cards.edit', ['card' => $rfid_card]);
    }

    public function update(Request $request, RfidCard $rfid_card)
    {
        $data = $request->validate([
            'uid' => 'required|string|max:32',
            'owner_name' => 'nullable|string|max:120',
            'role' => 'nullable|in:tech,maint',
            'is_active' => 'nullable|boolean',
        ]);

        $data['uid'] = $this->normalizeUid($data['uid']);
        $data['is_active'] = (bool)($data['is_active'] ?? false);

        $rfid_card->update($data);

        return redirect()->route('admin.rfid-cards.index')->with('status', 'Kartu RFID berhasil diupdate.');
    }

    public function destroy(RfidCard $rfid_card)
    {
        $rfid_card->delete();
        return redirect()->route('admin.rfid-cards.index')->with('status', 'Kartu RFID berhasil dihapus.');
    }
}
