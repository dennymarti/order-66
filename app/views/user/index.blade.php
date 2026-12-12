@extends('layouts.app')

@section('title', 'Account')

@section('content')
<div class="form">
    <div class="box">
        <h1 class="form-title">Account</h1>
    </div>

    <div class="box">
        @flash('notice')
            <div class="notice-box">
                <p>{{ $message }}</p>
            </div>
        @endflash

        <div class="form-row">
            <input class="input" value="{{ $user->firstname }}" aria-label="Firstname" readonly>
        </div>

        <div class="form-row">
            <input class="input" value="{{ $user->name }}" aria-label="Name" readonly>
        </div>

        <div class="form-row">
            <input class="input" value="{{ $user->username }}" aria-label="Username" readonly>
        </div>

        <form class="form-text" method="post" action="/user/delete"
              onsubmit="return confirm('Delete your account and all your orders?')">
            Don't need account anymore? <button class="link-button" type="submit">Delete</button>
        </form>
    </div>

    <div class="form-submit">
        <button class="submit" type="button" onclick="window.location.href='/order/show'">See orders</button>
    </div>
</div>
@endsection
