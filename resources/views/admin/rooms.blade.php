@extends('layouts.app')
@section('title', 'Rooms')
@section('content')
<h1>Room Restrictions</h1>
<p class="sub">A restricted room (special activity, under maintenance, etc.) shows as Reserved and cannot be borrowed.</p>
<div class="panel">
    @foreach($rooms as $room)
        <form class="row" method="POST" action="{{ route('admin.rooms.update', $room) }}" style="padding:10px 0;border-bottom:1px solid var(--line);">
            @csrf @method('PATCH')
            <div style="width:120px;"><b>{{ $room->name }}</b></div>
            <label style="display:flex;gap:6px;align-items:center;margin:0;"><input type="checkbox" name="restricted" value="1" @checked($room->restricted) style="min-width:0;"> Restricted</label>
            <input name="restriction_note" value="{{ $room->restriction_note }}" placeholder="Note, e.g. Foundation Day event" style="flex:1;min-width:200px;">
            <button class="btn ghost sm">Save</button>
        </form>
    @endforeach
</div>
@endsection
