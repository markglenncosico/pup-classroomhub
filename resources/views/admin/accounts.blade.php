@extends('layouts.app')
@section('title', 'Accounts')
@section('content')
<h1>Section Accounts</h1>
<p class="sub">Each section gets one account. Only that account can cancel its own classes or borrow rooms as that section.</p>

@php($with = $sections->filter(fn ($s) => $s->user)->count())
<div class="chips">
    <span class="tag approved">{{ $with }} with account</span>
    <span class="tag pending">{{ $sections->count() - $with }} without account</span>
</div>

<div class="panel"><h2>Add a new section</h2>
    <form class="row" method="POST" action="{{ route('admin.sections.store') }}">@csrf
        <div><label>Section name</label><input name="name" placeholder="e.g. BSIT 1-3" required></div>
        <button class="btn">Add section</button>
    </form>
    <p class="muted" style="margin-top:10px;font-size:.88rem;">After adding it, create its account below. Add its classes under “Edit schedule”.</p>
</div>

<div class="panel"><h2>Sections</h2>
    <div class="scroll"><table>
        <tr><th>Section</th><th>Account</th><th>Action</th></tr>
        @foreach($sections as $sec)
            <tr>
                <td><b>{{ $sec->name }}</b></td>
                @if($sec->user)
                    <td><span class="tag approved">Has account</span> <span class="muted">{{ $sec->user->email }}</span></td>
                    <td>
                        <form method="POST" action="{{ route('admin.accounts.reset', $sec) }}" class="inline">@csrf @method('PATCH')
                            <input type="password" name="password" placeholder="New password" minlength="8" required style="min-width:140px;padding:5px 8px;">
                            <button class="btn ghost sm">Reset password</button></form>
                    </td>
                @else
                    <td><span class="tag pending">No account yet</span></td>
                    <td>
                        <form method="POST" action="{{ route('admin.accounts.store', $sec) }}" class="inline">@csrf
                            <input type="email" name="email" placeholder="Email" required style="min-width:170px;padding:5px 8px;">
                            <input type="password" name="password" placeholder="Password (min 8)" minlength="8" required style="min-width:140px;padding:5px 8px;">
                            <button class="btn sm">Create account</button></form>
                    </td>
                @endif
            </tr>
        @endforeach
    </table></div>
</div>
@endsection
