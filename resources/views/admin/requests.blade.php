@extends('layouts.app')
@section('title', 'Borrow requests')
@section('content')
<h1>Borrowing Requests</h1>
<p class="sub">Approving re-checks that the room is still free.</p>

<div class="panel"><h2>Pending</h2>
    @if($pending->isEmpty())<div class="empty">Nothing waiting for review.</div>@else
    <div class="scroll"><table>
        <tr><th>Date</th><th>Time</th><th>Room</th><th>Section</th><th>Requested by</th><th>Purpose</th><th></th></tr>
        @foreach($pending as $q)
            <tr><td>{{ $q->date->format('D, M j') }}</td><td>{{ $q->time }}</td><td>{{ $q->room->name }}</td><td>{{ $q->section }}</td><td>{{ $q->user->name }}</td><td>{{ $q->purpose }}</td>
                <td style="white-space:nowrap;">
                    @foreach(['approve' => 'green', 'reject' => 'red'] as $act => $cls)
                    <form method="POST" action="{{ route('admin.decide', $q) }}" class="inline">@csrf<input type="hidden" name="action" value="{{ $act }}"><button class="btn sm {{ $cls }}">{{ ucfirst($act) }}</button></form>
                    @endforeach
                </td></tr>
        @endforeach
    </table></div>@endif
</div>

<div class="panel"><h2>Recently decided</h2>
    @if($history->isEmpty())<div class="empty">No history yet.</div>@else
    <div class="scroll"><table>
        <tr><th>Date</th><th>Time</th><th>Room</th><th>Section</th><th>Requested by</th><th>Status</th></tr>
        @foreach($history as $q)
            <tr><td>{{ $q->date->format('D, M j') }}</td><td>{{ $q->time }}</td><td>{{ $q->room->name }}</td><td>{{ $q->section }}</td><td>{{ $q->user->name }}</td><td><span class="tag {{ $q->status }}">{{ ucfirst($q->status) }}</span></td></tr>
        @endforeach
    </table></div>@endif
</div>
@endsection
