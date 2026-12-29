<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->string('q')->toString();

        $members = Member::query()
            ->when($q, function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('name', 'like', "%{$q}%")
                        ->orWhere('member_code', 'like', "%{$q}%")
                        ->orWhere('phone', 'like', "%{$q}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('members.index', compact('members', 'q'));
    }

    public function create()
    {
        return view('members.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'member_code' => ['required', 'string', 'max:30', 'unique:members,member_code'],
            'name' => ['required', 'string', 'max:150'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:500'],
            'status' => ['required', 'in:ACTIVE,SUSPENDED'],
            'joined_at' => ['required', 'date'],
        ]);

        Member::create($data);

        return redirect()->route('members.index')->with('success', 'Anggota berhasil ditambahkan.');
    }

    public function edit(Member $member)
    {
        return view('members.edit', compact('member'));
    }

    public function update(Request $request, Member $member)
    {
        $data = $request->validate([
            'member_code' => ['required', 'string', 'max:30', 'unique:members,member_code,' . $member->id],
            'name' => ['required', 'string', 'max:150'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:500'],
            'status' => ['required', 'in:ACTIVE,SUSPENDED'],
            'joined_at' => ['required', 'date'],
        ]);

        $member->update($data);

        return redirect()->route('members.index')->with('success', 'Data anggota diperbarui.');
    }

    public function destroy(Member $member)
    {
        if ($member->loans()->where('status', 'BORROWED')->exists()) {
            return back()->withErrors(['member' => 'Anggota masih punya peminjaman aktif.']);
        }

        $member->delete();
        return redirect()->route('members.index')->with('success', 'Anggota dihapus.');
    }
}