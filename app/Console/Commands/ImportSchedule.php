<?php

namespace App\Console\Commands;

use App\Models\Room;
use App\Models\Section;
use App\Models\ScheduleEntry;
use App\Support\Availability;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ImportSchedule extends Command
{
    protected $signature = 'schedule:import {file=database/data/schedule.txt}';
    protected $description = 'Replace the semester schedule with the contents of a SECTION|SUBJECT|DAYS|START-END|ROOM file';

    public function handle(): int
    {
        $path = base_path($this->argument('file'));
        if (! is_file($path)) {
            $this->error("File not found: $path");
            return self::FAILURE;
        }

        $days = ['M' => 1, 'T' => 2, 'W' => 3, 'H' => 4, 'F' => 5, 'S' => 6];
        $count = 0;

        DB::transaction(function () use ($path, $days, &$count) {
            ScheduleEntry::query()->delete(); // also clears cancellations tied to old entries
            foreach (file($path, FILE_IGNORE_NEW_LINES) as $line) {
                $line = trim($line);
                if ($line === '' || $line[0] === '#') {
                    continue;
                }
                [$section, $code, $dayStr, $time, $roomName] = array_map('trim', explode('|', $line));
                [$from, $to] = explode('-', $time);
                $room = Room::firstOrCreate(['name' => $roomName]);
                Section::firstOrCreate(['name' => $section]);
                foreach (str_split(strtoupper($dayStr)) as $ch) {
                    ScheduleEntry::create([
                        'section' => $section,
                        'subject_code' => $code,
                        'room_id' => $room->id,
                        'day' => $days[$ch],
                        'start_min' => Availability::toMin($from),
                        'end_min' => Availability::toMin($to),
                    ]);
                    $count++;
                }
            }
        });

        $this->info("Imported $count weekly class meetings.");
        return self::SUCCESS;
    }
}
