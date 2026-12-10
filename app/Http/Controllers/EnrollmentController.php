<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Participant;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EnrollmentController extends Controller
{
    // Menampilkan seluruh data enrollment
    public function index()
    {
        $enrollments = Enrollment::with(['participant', 'course'])
            ->latest()
            ->get();

        return view('enrollments.index', compact('enrollments'));
    }

    // Form tambah enrollment
    public function create()
    {
        $participants = Participant::orderBy('name')->get();

        $courses = Course::where('status', 'open')
            ->orderBy('name')
            ->get();

        return view(
            'enrollments.database-create',
            compact('participants', 'courses')
        );
    }

    // Menyimpan enrollment oleh Admin atau Operator
    public function store(Request $request)
    {
        $data = $request->validate([
            'participant_id' => ['required', 'exists:participants,id'],
            'course_id' => [
                'required',
                'exists:courses,id',
                Rule::unique('enrollments')->where(
                    fn ($query) => $query->where(
                        'participant_id',
                        $request->participant_id
                    )
                ),
            ],
        ], [
            'course_id.unique' =>
                'Participant ini sudah terdaftar pada course tersebut.',
        ]);

        $data['status'] = 'registered';

        $enrollment = Enrollment::create($data);

        $this->recordAudit(
            'CREATE',
            $enrollment,
            'Menambahkan enrollment untuk participant ID '
                . $enrollment->participant_id
                . ' pada course ID '
                . $enrollment->course_id
        );

        return redirect()->route('enrollments.index')
            ->with('success', 'Enrollment berhasil disimpan.');
    }

    // Menampilkan form edit enrollment
    public function edit(Enrollment $enrollment)
    {
        $participants = Participant::orderBy('name')->get();

        $courses = Course::orderBy('name')->get();

        return view(
            'enrollments.edit',
            compact('enrollment', 'participants', 'courses')
        );
    }

    // Memperbarui enrollment
    public function update(Request $request, Enrollment $enrollment)
    {
        $data = $request->validate([
            'participant_id' => ['required', 'exists:participants,id'],
            'course_id' => [
                'required',
                'exists:courses,id',
                Rule::unique('enrollments')
                    ->where(fn ($query) => $query->where(
                        'participant_id',
                        $request->participant_id
                    ))
                    ->ignore($enrollment->id),
            ],
        ], [
            'course_id.unique' =>
                'Participant ini sudah terdaftar pada course tersebut.',
        ]);

        $enrollment->update($data);

        $this->recordAudit(
            'UPDATE',
            $enrollment,
            'Memperbarui enrollment ID '
                . $enrollment->id
                . ' untuk participant ID '
                . $enrollment->participant_id
                . ' pada course ID '
                . $enrollment->course_id
        );

        return redirect()->route('enrollments.index')
            ->with('success', 'Enrollment berhasil diperbarui.');
    }

    // Menghapus enrollment
    public function destroy(Enrollment $enrollment)
    {
        $enrollmentId = $enrollment->id;
        $participantId = $enrollment->participant_id;
        $courseId = $enrollment->course_id;

        $this->recordAudit(
            'DELETE',
            $enrollment,
            'Menghapus enrollment ID '
                . $enrollmentId
                . ' untuk participant ID '
                . $participantId
                . ' pada course ID '
                . $courseId
        );

        $enrollment->delete();

        return redirect()->route('enrollments.index')
            ->with('success', 'Enrollment berhasil dihapus.');
    }
// Menampilkan formulir pendaftaran publik
public function createVisitor()
{
    $courses = Course::where('status', 'open')
        ->orderBy('name')
        ->get();

    return view('enrollments.create', compact('courses'));
}
    // Pendaftaran kursus melalui halaman publik
    public function registerVisitor(Request $request)
    {
        $data = $request->validate([
            'course_id' => ['required', 'exists:courses,id'],
            'name' => ['required', 'string', 'min:3', 'max:100'],
            'email' => ['required', 'email', 'max:120'],
            'phone' => ['nullable', 'string', 'max:20'],
            'photo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);

        $participant = Participant::firstOrCreate(
            ['email' => $data['email']],
            [
                'name' => $data['name'],
                'phone' => $data['phone'] ?? null,
            ]
        );

        // Audit Log Participant baru
        if ($participant->wasRecentlyCreated) {
            AuditLog::create([
                'user_id' => null,
                'role' => 'visitor',
                'action' => 'CREATE',
                'module' => 'Participant',
                'record_id' => $participant->id,
                'description' => 'Pengunjung baru mendaftar sebagai participant: '
                    . $participant->name,
                'ip_address' => $request->ip(),
            ]);
        }

        // Memeriksa pendaftaran ganda
        if (
            $participant->enrollments()
                ->where('course_id', $data['course_id'])
                ->exists()
        ) {
            return back()->withErrors([
                'email' => 'Anda sudah terdaftar pada kursus ini.',
            ])->withInput();
        }

        // Upload foto participant
        if ($request->hasFile('photo')) {
            $participant->update([
                'photo' => $request->file('photo')
                    ->store('participants', 'public'),
            ]);
        }

        // Membuat enrollment
        $enrollment = Enrollment::create([
            'participant_id' => $participant->id,
            'course_id' => $data['course_id'],
            'status' => 'registered',
        ]);

        // Audit Log Enrollment dari pengunjung
        AuditLog::create([
            'user_id' => null,
            'role' => 'visitor',
            'action' => 'CREATE',
            'module' => 'Enrollment',
            'record_id' => $enrollment->id,
            'description' => 'Pendaftaran kursus oleh pengunjung untuk participant ID '
                . $participant->id,
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('home')
            ->with('success', 'Pendaftaran kursus berhasil!');
    }

    // Fungsi pencatatan Audit Log Admin/Operator
    private function recordAudit($action, $enrollment, $description)
    {
        AuditLog::create([
            'user_id' => auth()->id(),
            'role' => auth()->user()->role,
            'action' => $action,
            'module' => 'Enrollment',
            'record_id' => $enrollment->id,
            'description' => $description,
            'ip_address' => request()->ip(),
        ]);
    }
}