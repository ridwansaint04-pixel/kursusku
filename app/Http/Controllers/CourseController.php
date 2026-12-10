<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\StoreCourseRequest;
use App\Http\Requests\UpdateCourseRequest;
use App\Models\Course;
use App\Models\AuditLog;
use Illuminate\Support\Facades\Storage;

class CourseController extends Controller
{
    // Menampilkan daftar kursus
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q'));
        $status = trim((string) $request->query('status'));

        $allowedStatuses = ['open', 'closed', 'draft'];

        $courses = Course::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('code', 'like', "%{$search}%")
                      ->orWhere('name', 'like', "%{$search}%");
                });
            })
            ->when(
                in_array($status, $allowedStatuses, true),
                function ($query) use ($status) {
                    $query->where('status', $status);
                }
            )
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        if ($request->boolean('partial')) {
            return view('courses._results', compact('courses'));
        }

        return view('courses.index', compact(
            'courses',
            'search',
            'status'
        ));
    }

    // Menampilkan halaman tambah kursus
    public function create()
    {
        return view('courses.create');
    }

    // Menyimpan kursus baru
    public function store(StoreCourseRequest $request)
    {
        $data = $request->validated();

        // Upload cover
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')
                ->store('courses', 'public');
        }

        // Upload ikon
        if ($request->hasFile('icon')) {
            $data['icon'] = $request->file('icon')
                ->store('courses/icons', 'public');
        }

        // Upload video
        if ($request->hasFile('video')) {
            $data['video'] = $request->file('video')
                ->store('courses/videos', 'public');
        }

        $course = Course::create($data);

        if (auth()->user()->role === 'admin') {
            AuditLog::create([
                'user_id' => auth()->id(),
                'action' => 'CREATE',
                'module' => 'Course',
                'record_id' => $course->id,
                'role' => auth()->user()->role,
                'description' => 'Menambahkan kursus: ' . $course->name,
                'ip_address' => $request->ip(),
            ]);
        }

        return to_route('courses.index')
            ->with('success', 'Kursus berhasil ditambahkan.');
    }

    // Menampilkan detail kursus
    public function show(Course $course)
    {
        return view('courses.show', compact('course'));
    }

    // Menampilkan halaman edit kursus
    public function edit(Course $course)
    {
        return view('courses.edit', compact('course'));
    }

    // Memperbarui data kursus
    public function update(UpdateCourseRequest $request, Course $course)
    {
        $data = $request->validated();

        // Mengganti cover lama
        if ($request->hasFile('image')) {
            if ($course->image) {
                Storage::disk('public')->delete($course->image);
            }

            $data['image'] = $request->file('image')
                ->store('courses', 'public');
        }

        // Mengganti ikon lama
        if ($request->hasFile('icon')) {
            if ($course->icon) {
                Storage::disk('public')->delete($course->icon);
            }

            $data['icon'] = $request->file('icon')
                ->store('courses/icons', 'public');
        }

        // Mengganti video lama
        if ($request->hasFile('video')) {
            if ($course->video) {
                Storage::disk('public')->delete($course->video);
            }

            $data['video'] = $request->file('video')
                ->store('courses/videos', 'public');
        }

        $course->update($data);

        if (auth()->user()->role === 'admin') {
            AuditLog::create([
                'user_id' => auth()->id(),
                'action' => 'UPDATE',
                'module' => 'Course',
                'record_id' => $course->id,
                'role' => auth()->user()->role,
                'description' => 'Memperbarui kursus: ' . $course->name,
                'ip_address' => $request->ip(),
            ]);
        }

        return to_route('courses.index')
            ->with('success', 'Kursus berhasil diperbarui.');
    }

    // Menghapus kursus
    public function destroy(Course $course)
    {
        if (auth()->user()->role === 'admin') {
            AuditLog::create([
                'user_id' => auth()->id(),
                'action' => 'DELETE',
                'module' => 'Course',
                'record_id' => $course->id,
                'role' => auth()->user()->role,
                'description' => 'Menghapus kursus: ' . $course->name,
                'ip_address' => request()->ip(),
            ]);
        }

        // Menghapus file media
        if ($course->image) {
            Storage::disk('public')->delete($course->image);
        }

        if ($course->icon) {
            Storage::disk('public')->delete($course->icon);
        }

        if ($course->video) {
            Storage::disk('public')->delete($course->video);
        }

        $course->delete();

        return to_route('courses.index')
            ->with('success', 'Kursus berhasil dihapus.');
    }
}