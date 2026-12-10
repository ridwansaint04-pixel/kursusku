<?php

namespace App\Http\Controllers;

use App\Models\Participant;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ParticipantController extends Controller
{
    // Menampilkan data Participant
    public function index()
    {
        $participants = Participant::withCount('enrollments')
            ->latest()
            ->paginate(10);

        return view('participants.index', compact('participants'));
    }

    // Menampilkan form tambah Participant
    public function create()
    {
        return view('participants.create');
    }

    // Menyimpan Participant baru
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:100'],
            'email' => ['required', 'email', 'max:120', 'unique:participants,email'],
            'phone' => ['nullable', 'string', 'max:20'],
            'photo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')
                ->store('participants', 'public');
        }

        $participant = Participant::create($data);

        $this->recordAudit(
            'CREATE',
            $participant,
            'Menambahkan participant: ' . $participant->name
        );

        return redirect()->route('participants.index')
            ->with('success', 'Participant berhasil ditambahkan.');
    }

    // Menampilkan form edit Participant
    public function edit(Participant $participant)
    {
        return view('participants.edit', compact('participant'));
    }

    // Memperbarui Participant
    public function update(Request $request, Participant $participant)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:100'],
            'email' => [
                'required',
                'email',
                'max:120',
                Rule::unique('participants', 'email')
                    ->ignore($participant->id),
            ],
            'phone' => ['nullable', 'string', 'max:20'],
            'photo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);

        if ($request->hasFile('photo')) {
            if ($participant->photo) {
                Storage::disk('public')->delete($participant->photo);
            }

            $data['photo'] = $request->file('photo')
                ->store('participants', 'public');
        }

        $participant->update($data);

        $this->recordAudit(
            'UPDATE',
            $participant,
            'Memperbarui data participant: ' . $participant->name
        );

        return redirect()->route('participants.index')
            ->with('success', 'Data participant berhasil diperbarui.');
    }

    // Menghapus Participant
    public function destroy(Participant $participant)
    {
        $participantName = $participant->name;

        $this->recordAudit(
            'DELETE',
            $participant,
            'Menghapus participant: ' . $participantName
        );

        if ($participant->photo) {
            Storage::disk('public')->delete($participant->photo);
        }

        $participant->delete();

        return redirect()->route('participants.index')
            ->with('success', 'Participant berhasil dihapus.');
    }

    // Fungsi pencatatan Audit Log
    private function recordAudit($action, $participant, $description)
    {
        AuditLog::create([
            'user_id' => auth()->id(),
            'role' => auth()->user()->role,
            'action' => $action,
            'module' => 'Participant',
            'record_id' => $participant->id,
            'description' => $description,
            'ip_address' => request()->ip(),
        ]);
    }
}