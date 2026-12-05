@extends('layouts.app')
@section('title', 'Cancel classes')
@section('content')
@php($admin = auth()->user()->isAdmin())
<h1>{{ $admin ? 'Class Cancellations' : 'Cancel My Class' }}</h1>
<p class="sub">
    @if($admin) Mark any class as cancelled on a specific date.
    @else You can only cancel classes of <b>{{ $section }}</b>. @endif
    The room becomes available at that time; the original semester schedule is never deleted and returns to normal the next week.
</p>

@if(! $admin && ! $section)
    <div class="flash err">This account is not linked to a section. Ask the administrator.</div>
@else
<div class="panel">
    <form class="row" method="GET" action="{{ route('manage') }}">
        <div><label>Date</label><input type="date" name="date" value="{{ $date->toDateString() }}"></div>
        @if($admin)
        <div><label>Section</label>
            <select name="section"><option value="">— all —</option>@foreach($sections as $s)<option @selected(request('section')===$s)>{{ $s }}</option>@endforeach</select></div>
        @endif
        <button class="btn">Show classes</button>
    </form>
</div>

<div class="panel"><h2>{{ $date->format('l, F j, Y') }}{{ $admin ? '' : ' · '.$section }}</h2>
    @if($entries->isEmpty())<div class="empty">No regular classes on this day.</div>@else
    <div class="scroll"><table>
        <tr><th>Time</th>@if($admin)<th>Section</th>@endif<th>Subject</th><th>Room</th><th>Status</th><th></th></tr>
        @foreach($entries as $e)
            @php($c = $e->cancellations->first())
            <tr>
                <td>{{ $e->time }}</td>@if($admin)<td>{{ $e->section }}</td>@endif<td>{{ $e->subject_code }}</td><td>{{ $e->room->name }}</td>
                <td>@if($c)<span class="tag cancelled">Cancelled</span> <span class="muted">{{ $c->reason }}</span>@else<span class="tag approved">Regular</span>@endif</td>
                <td>
                    @if($c)
                        <form method="POST" action="{{ route('manage.restore') }}" class="inline">@csrf @method('DELETE')
                            <input type="hidden" name="entry_id" value="{{ $e->id }}"><input type="hidden" name="date" value="{{ $date->toDateString() }}"><input type="hidden" name="section" value="{{ request('section') }}">
                            <button class="btn ghost sm">Restore</button></form>
                    @elseif($date->gte(\Carbon\Carbon::today()))
                        <form method="POST" action="{{ route('manage.cancel') }}" class="inline" onsubmit="return confirm('Cancel this class on {{ $date->format('M j') }}?')">@csrf
                            <input type="hidden" name="entry_id" value="{{ $e->id }}"><input type="hidden" name="date" value="{{ $date->toDateString() }}"><input type="hidden" name="section" value="{{ request('section') }}">
                            <input name="reason" placeholder="Reason (optional)" style="min-width:140px;padding:5px 8px;">
                            <button class="btn red sm">Cancel</button></form>
                    @endif
                </td>
            </tr>
        @endforeach
    </table></div>@endif
</div>
@endif
@endsection
