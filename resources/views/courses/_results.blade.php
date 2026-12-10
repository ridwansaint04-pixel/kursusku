<div id="course-results">

    <div class="table-responsive">

        <table class="table align-middle">

            <thead>
                <tr>
                    <th>Cover</th>
                    <th>Kode</th>
                    <th>Nama Kursus</th>
                    <th>Ikon</th>
                    <th>Biaya</th>
                    <th>Kuota</th>
                    <th>Tanggal Mulai</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse ($courses as $course)

                    <tr>

                        {{-- COVER KURSUS --}}
                        <td>
                            @if ($course->image)
                                <img src="{{ asset('storage/' . $course->image) }}"
                                     alt="Cover {{ $course->name }}"
                                     style="width: 75px; height: 55px; object-fit: cover; border-radius: 8px;">
                            @else
                                <span class="text-muted">Belum ada</span>
                            @endif
                        </td>

                        <td>{{ $course->code }}</td>

                        <td class="fw-semibold">
                            {{ $course->name }}
                        </td>

                        {{-- IKON KURSUS --}}
                        <td>
                            @if ($course->icon)
                                <img src="{{ asset('storage/' . $course->icon) }}"
                                     alt="Ikon {{ $course->name }}"
                                     style="width: 40px; height: 40px; object-fit: contain;">
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>

                        <td>
                            Rp {{ number_format($course->fee, 0, ',', '.') }}
                        </td>

                        <td>{{ $course->quota }}</td>

                        <td>
                            {{ $course->start_date ? $course->start_date->format('d-m-Y') : '-' }}
                        </td>

                        <td>
                            @if ($course->status === 'open')
                                <span class="badge bg-success">Open</span>
                            @elseif ($course->status === 'closed')
                                <span class="badge bg-danger">Closed</span>
                            @else
                                <span class="badge bg-secondary">Draft</span>
                            @endif
                        </td>

                        <td class="text-nowrap">

                            <a href="{{ route('courses.show', $course) }}"
                               class="btn btn-sm btn-info">
                                Detail
                            </a>

                            <a href="{{ route('courses.edit', $course) }}"
                               class="btn btn-sm btn-warning">
                                Edit
                            </a>

                            @if (auth()->user()->role === 'admin')

                                <form action="{{ route('courses.destroy', $course) }}"
                                      method="POST"
                                      class="d-inline">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-sm btn-danger"
                                            onclick="return confirm('Yakin ingin menghapus kursus ini?')">
                                        Hapus
                                    </button>

                                </form>

                            @endif

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="9" class="text-center py-4">
                            Kursus tidak ditemukan.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="mt-3">
        {{ $courses->links() }}
    </div>

</div>