@extends('layouts.app')

@section('title', 'Sign up')

@section('content')
<form action="/user/create" class="form signup" id="form" name="signup" method="post">
    <div class="box">
        <h1 class="form-title">Sign up</h1>
    </div>

    <div class="box">
        @foreach ($errors ?? [] as $error)
            <div class="alert-box">
                <p class="alert-message">{{ $error }}</p>
            </div>
        @endforeach

        @foreach ([
            ['id' => 'firstname', 'name' => 'firstname', 'label' => 'Firstname', 'type' => 'text', 'check' => 'validateText'],
            ['id' => 'name', 'name' => 'name', 'label' => 'Name', 'type' => 'text', 'check' => 'validateText'],
            ['id' => 'password', 'name' => 'password', 'label' => 'Password', 'type' => 'password', 'check' => 'validatePassword'],
            ['id' => 'confirmPassword', 'name' => 'confirm_password', 'label' => 'Confirm password', 'type' => 'password', 'check' => 'validatePassword'],
        ] as $field)
            <div class="form-row">
                <div class="form-field">
                    <input autocomplete="off" class="input" id="{{ $field['id'] }}" name="{{ $field['name'] }}"
                           type="{{ $field['type'] }}" data-label="{{ $field['label'] }}"
                           value="{{ $field['type'] === 'text' ? ($old[$field['name']] ?? '') : '' }}"
                           onchange="{{ $field['check'] }}(event)" required>
                    <label class="form-label" for="{{ $field['id'] }}">{{ $field['label'] }}</label>
                    <i class="bx bxs-check-circle hide"></i>
                    <i class="bx bxs-x-circle hide"></i>
                </div>

                <div class="error-box hide">
                    <p class="error-message"></p>
                </div>
            </div>
        @endforeach

        <p class="form-text">
            Have an account? <a class="link" href="/auth/login">Login</a>
        </p>
    </div>

    <div class="form-submit">
        <button class="submit" id="submit" type="submit">Submit</button>
    </div>
</form>
@endsection
