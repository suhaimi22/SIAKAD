
<!DOCTYPE html>
<html>
<head>
    <title>Edit Jadwal</title>
</head>
<body>
    <h1>Edit Jadwal Pelajaran</h1>

    @if($errors->any())
        <p style="color: red;">{{ $errors->first() }}</p>
    @endif

    <form action="{{ route('schedules.update', $schedule->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Kelas</label><br>
        <select name="class_id" required>
            @foreach($classes as $class)
                <option value="{{ $class->id }}"
                    {{ old('class_id', $schedule->class_id) == $class->id ? 'selected' : '' }}>
                    {{ $class->class_name }}
                </option>
            @endforeach
        </select>
        <br><br>

        <label>Mata Pelajaran</label><br>
        <select name="subject_id" required>
            @foreach($subjects as $subject)
                <option value="{{ $subject->id }}"
                    {{ old('subject_id', $schedule->subject_id) == $subject->id ? 'selected' : '' }}>
                    {{ $subject->name }}
                </option>
            @endforeach
        </select>
        <br><br>

        <label>Guru</label><br>
        <select name="teacher_id" required>
            @foreach($teachers as $teacher)
                <option value="{{ $teacher->id }}"
                    {{ old('teacher_id', $schedule->teacher_id) == $teacher->id ? 'selected' : '' }}>
                    {{ $teacher->name }}
                </option>
            @endforeach
        </select>
        <br><br>

        <label>Hari</label><br>
        <select name="day" required>
            @foreach(['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'] as $day)
                <option value="{{ $day }}"
                    {{ old('day', $schedule->day) == $day ? 'selected' : '' }}>
                    {{ $day }}
                </option>
            @endforeach
        </select>
        <br><br>

        <label>Jam Mulai</label><br>
        <input type="time" name="start_time"
            value="{{ old('start_time', substr($schedule->start_time, 0, 5)) }}" required>
        <br><br>

        <label>Jam Selesai</label><br>
        <input type="time" name="end_time"
            value="{{ old('end_time', substr($schedule->end_time, 0, 5)) }}" required>
        <br><br>

        <label>Ruangan</label><br>
        <input type="text" name="room" value="{{ old('room', $schedule->room) }}">
        <br><br>

        <button type="submit">Simpan Perubahan</button>
        <a href="{{ route('schedules.index') }}">Batal</a>
    </form>
</body>
</html>
