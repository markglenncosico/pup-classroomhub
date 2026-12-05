@extends('layouts.app')
@section('title', 'Edit schedule')
@section('content')
<h1>Edit Semester Schedule</h1>
<p class="sub">Permanent changes to the weekly schedule. For a one-time cancellation use “Cancel classes”. To re-import the whole semester, edit <code>database/data/schedule.txt</code> and run <code>php artisan schedule:import</code>.</p>

<div class="panel"><h2>Add a class meeting</h2>
    <form class="row" method="POST" action="{{ route('admin.schedule.store') }}">@csrf
        <div><label>Section</label><input name="section" value="{{ old('section', request('section')) }}" placeholder="BSIT 3-1" required></div>
        <div><label>Subject</label><input name="subject_code" value="{{ old('subject_code') }}" placeholder="COMP 016" required></div>
        <div><label>Room</label><input name="room" value="{{ old('room') }}" placeholder="204" required></div>
        <div><label>Day</label><select name="day">@foreach(\App\Support\Availability::DAYS as $n => $name)<option value="{{ $n }}">{{ $name }}</option>@endforeach</select></div>
        <div><label>Start</label><input type="time" name="start" required></div>
        <div><label>End</label><input type="time" name="end" required></div>
        <button class="btn">Add</button>
    </form>
</div>

<div class="panel"><h2>View / remove by section</h2>
    <form class="row" method="GET" action="{{ route('admin.schedule') }}">
        <div><label>Section</label><select name="section">@foreach($sections as $s)<option @selected(request('section')===$s)>{{ $s }}</option>@endforeach</select></div>
        <button class="btn">Show</button>
    </form>
    @if($entries->isNotEmpty())
    <div class="scroll" style="margin-top:14px;"><table>
        <tr><th>Day</th><th>Time</th><th>Subject</th><th>Room</th><th></th></tr>
        @foreach($entries as $e)
            <tr><td>{{ \App\Support\Availability::DAYS[$e->day] }}</td><td>{{ $e->time }}</td><td>{{ $e->subject_code }}</td><td>{{ $e->room->name }}</td>
                <td><form method="POST" action="{{ route('admin.schedule.destroy', $e) }}" class="inline" onsubmit="return confirm('Remove this class meeting permanently?')">@csrf @method('DELETE')<button class="btn red sm">Remove</button></form></td></tr>
        @endforeach
    </table></div>@endif
</div>
@endsection
