<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\RoomRequest;
use App\Models\Section;
use App\Models\User;
use App\Models\ScheduleEntry;
use App\Support\Availability;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function requests()
    {
        return view('admin.requests', [
            'pending' => RoomRequest::with(['room', 'user'])->where('status', 'pending')->orderBy('date')->get(),
            'history' => RoomRequest::with(['room', 'user'])->where('status', '!=', 'pending')->latest()->limit(20)->get(),
        ]);
    }

    public function decide(Request $r, RoomRequest $roomRequest)
    {
        $action = $r->validate(['action' => 'required|in:approve,reject'])['action'];
        if ($roomRequest->status !== 'pending') {
            return back()->withErrors(['action' => 'Already decided.']);
        }

        if ($action === 'approve') {
            $room = Availability::check($roomRequest->date, $roomRequest->start_min, $roomRequest->end_min)->firstWhere('id', $roomRequest->room_id);
            if ($room->status !== 'Available') {
                return back()->withErrors(['action' => "Cannot approve: room {$room->name} is now {$room->status} ({$room->note})."]);
            }
        }

        $roomRequest->update(['status' => $action === 'approve' ? 'approved' : 'rejected', 'reviewed_by' => $r->user()->id]);
        return back()->with('ok', 'Request ' . $roomRequest->status . '.');
    }

    public function rooms()
    {
        return view('admin.rooms', ['rooms' => Room::orderBy('name')->get()]);
    }

    public function roomUpdate(Request $r, Room $room)
    {
        $room->update(['restricted' => $r->boolean('restricted'), 'restriction_note' => $r->input('restriction_note') ?: null]);
        return back()->with('ok', "Room {$room->name} updated.");
    }

    public function schedule(Request $r)
    {
        return view('admin.schedule', [
            'entries' => $r->filled('section') ? ScheduleEntry::with('room')->where('section', $r->query('section'))->orderBy('day')->orderBy('start_min')->get() : collect(),
            'sections' => ScheduleEntry::distinct()->orderBy('section')->pluck('section'),
        ]);
    }

    public function scheduleStore(Request $r)
    {
        $d = $r->validate([
            'section' => 'required|string|max:50', 'subject_code' => 'required|string|max:50', 'room' => 'required|string|max:50',
            'day' => 'required|integer|between:1,6', 'start' => 'required|date_format:H:i', 'end' => 'required|date_format:H:i|after:start',
        ]);
        Section::firstOrCreate(['name' => $d['section']]);
        ScheduleEntry::create([
            'section' => $d['section'], 'subject_code' => $d['subject_code'], 'day' => $d['day'],
            'room_id' => Room::firstOrCreate(['name' => $d['room']])->id,
            'start_min' => Availability::toMin($d['start']), 'end_min' => Availability::toMin($d['end']),
        ]);
        return redirect()->route('admin.schedule', ['section' => $d['section']])->with('ok', 'Class meeting added.');
    }

    public function scheduleDestroy(ScheduleEntry $scheduleEntry)
    {
        $section = $scheduleEntry->section;
        $scheduleEntry->delete();
        return redirect()->route('admin.schedule', ['section' => $section])->with('ok', 'Class meeting removed.');
    }
    /** Section accounts: who has one, who does not. */
    public function accounts()
    {
        return view('admin.accounts', ['sections' => Section::with('user')->orderBy('name')->get()]);
    }

    public function sectionStore(Request $r)
    {
        $name = trim($r->validate(['name' => 'required|string|max:50'])['name']);
        Section::firstOrCreate(['name' => $name]);
        return back()->with('ok', "Section {$name} added. You can now create its account.");
    }

    public function accountStore(Request $r, Section $section)
    {
        if ($section->user) {
            return back()->withErrors(['email' => "{$section->name} already has an account."]);
        }
        $d = $r->validate(['email' => 'required|email|unique:users,email', 'password' => 'required|string|min:8']);

        $user = new User(['name' => $section->name, 'email' => $d['email'], 'password' => Hash::make($d['password'])]);
        $user->role = 'student';
        $user->section = $section->name;
        $user->save();

        return back()->with('ok', "Account created for {$section->name}.");
    }

    public function accountReset(Request $r, Section $section)
    {
        $d = $r->validate(['password' => 'required|string|min:8']);
        abort_unless($section->user, 404);
        $section->user->update(['password' => Hash::make($d['password'])]);
        return back()->with('ok', "Password reset for {$section->name}.");
    }
}
