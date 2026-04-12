<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Schedule;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    private array $days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];

    private array $timeSlots = [
        '07.00 – 07.35', '07.35 – 08.10', '08.10 – 08.45',
        '08.45 – 09.20', '09.20 – 09.35', '09.35 – 10.10',
        '10.10 – 10.45', '10.45 – 11.00', '11.00 – 11.35',
        '11.35 – 12.10',
    ];

    private array $breakIndexes = [4, 7];

    public function index()
    {
        $schedules = Schedule::orderBy('class_grade')->get()->keyBy('class_grade');
        return view('admin.schedules.index', compact('schedules'));
    }

    public function edit(int $classGrade)
    {
        $schedule = Schedule::where('class_grade', $classGrade)
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->first();

        if (! $schedule) {
            $schedule = new Schedule([
                'class_grade'   => $classGrade,
                'academic_year' => '2024/2025',
                'data'          => [],
            ]);
        }

        $days      = $this->days;
        $timeSlots = !empty($schedule->data) ? array_keys($schedule->data) : $this->timeSlots;
        $breakIndexes = $this->breakIndexes;

        return view('admin.schedules.edit', compact('schedule', 'classGrade', 'days', 'timeSlots', 'breakIndexes'));
    }

    public function update(Request $request, int $classGrade)
    {
        $request->validate([
            'academic_year' => 'required|string|max:20',
            'original_academic_year' => 'nullable|string|max:20',
            'times' => 'required|array|min:1',
            'times.*' => 'required|string|max:30',
            'original_times' => 'required|array|min:1',
            'original_times.*' => 'required|string|max:30',
        ]);

        $slotsInput = $request->input('slots', []);
        $originalTimes = array_values($request->input('original_times', []));
        $editedTimes = array_values($request->input('times', []));

        $data = [];
        foreach ($originalTimes as $index => $originalTime) {
            $editedTime = trim((string) ($editedTimes[$index] ?? $originalTime));
            $timeKey = $editedTime !== '' ? $editedTime : $originalTime;

            $data[$timeKey] = [];
            foreach ($this->days as $day) {
                // PHP request parsing may normalize dots in array keys to underscores.
                $normalizedTime = str_replace('.', '_', $originalTime);
                $value = $slotsInput[$originalTime][$day]
                    ?? $slotsInput[$normalizedTime][$day]
                    ?? '-';

                $subject = is_string($value) ? trim($value) : '-';
                if (preg_match('/^(IPA|IPS)$/i', $subject) === 1) {
                    $subject = 'IPAS';
                }

                $data[$timeKey][$day] = $subject !== '' ? $subject : '-';
            }
        }

        $originalAcademicYear = $request->input('original_academic_year');

        $schedule = null;
        if ($originalAcademicYear) {
            $schedule = Schedule::where('class_grade', $classGrade)
                ->where('academic_year', $originalAcademicYear)
                ->first();
        }

        if (! $schedule) {
            $schedule = Schedule::firstOrNew([
                'class_grade' => $classGrade,
                'academic_year' => $request->academic_year,
            ]);
        }

        $schedule->academic_year = $request->academic_year;
        $schedule->data = $data;
        $schedule->save();

        return redirect()->route('admin.schedules.index')->with('success', "Jadwal kelas {$classGrade} berhasil disimpan.");
    }
}
