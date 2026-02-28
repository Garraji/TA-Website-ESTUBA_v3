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

    private array $istirahat = ['09.20 – 09.35', '10.45 – 11.00'];

    public function index()
    {
        $schedules = Schedule::orderBy('class_grade')->get()->keyBy('class_grade');
        return view('admin.schedules.index', compact('schedules'));
    }

    public function edit(int $classGrade)
    {
        $schedule = Schedule::firstOrNew(
            ['class_grade' => $classGrade, 'academic_year' => '2024/2025'],
            ['data' => []]
        );

        $days      = $this->days;
        $timeSlots = $this->timeSlots;
        $istirahat = $this->istirahat;

        return view('admin.schedules.edit', compact('schedule', 'classGrade', 'days', 'timeSlots', 'istirahat'));
    }

    public function update(Request $request, int $classGrade)
    {
        $request->validate([
            'academic_year' => 'required|string|max:20',
        ]);

        $data = [];
        foreach ($this->timeSlots as $time) {
            $data[$time] = [];
            foreach ($this->days as $day) {
                $data[$time][$day] = $request->input("slots.{$time}.{$day}", '-');
            }
        }

        Schedule::updateOrCreate(
            ['class_grade' => $classGrade, 'academic_year' => $request->academic_year],
            ['data' => $data]
        );

        return redirect()->route('admin.schedules.index')->with('success', "Jadwal kelas {$classGrade} berhasil disimpan.");
    }
}
