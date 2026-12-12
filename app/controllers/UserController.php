<?php

namespace App\Controllers;

use App\Models\User;
use App\Services\OrderService;
use App\Services\UsernameGenerator;

class UserController extends Controller
{
    private const NAME_PATTERN = '/^[a-zA-Z]{3,}$/';
    private const PASSWORD_PATTERN = '/^(?=.*?[A-Z])(?=.*?[a-z])(?=.*?[0-9])(?=.*?[#?!@$%&*\-+\/]).{8,}$/';

    public function index()
    {
        return response()->render('user.index', [
            'user' => User::find(auth()->id()),
        ]);
    }

    public function signup()
    {
        return response()->render('user.signup');
    }

    public function store()
    {
        $data = $this->validateSignup();

        if (!$data) {
            return response()->render('user.signup', [
                'errors' => array_values(request()->errors()),
                'old' => request()->get(['firstname', 'name'], false),
            ], 422);
        }

        $username = make(UsernameGenerator::class)->generate();

        $registered = auth()->register([
            'firstname' => $data['firstname'],
            'name' => $data['name'],
            'username' => $username,
            'password' => $data['password'],
        ]);

        if (!$registered) {
            return response()->render('user.signup', [
                'errors' => array_values(auth()->errors()),
                'old' => $data,
            ], 422);
        }

        return response()
            ->withFlash('notice', "Welcome! Your username is \"$username\". You need it to log in.")
            ->redirect('/user');
    }

    public function destroy()
    {
        $userId = (int) auth()->id();

        make(OrderService::class)->deleteAllForUser($userId);
        User::destroy($userId);
        auth()->logout();

        return response()->redirect('/');
    }

    private function validateSignup()
    {
        $validator = request()->validator();

        $validator->rule(
            'personname',
            fn ($value) => is_string($value) && preg_match(self::NAME_PATTERN, $value) === 1,
            '{Field} must have at least 3 characters and may only contain letters.'
        );
        $validator->rule(
            'strongpassword',
            fn ($value) => is_string($value) && preg_match(self::PASSWORD_PATTERN, $value) === 1,
            '{Field} must have at least 8 characters and contain an uppercase and a lowercase letter, a number and a special character.'
        );
        $validator->message('confirm_password.matchesvalueof', "Passwords don't match.");

        return request()->validate([
            'firstname' => 'personname',
            'name' => 'personname',
            'password' => 'strongpassword',
            'confirm_password' => 'matchesvalueof:password',
        ]);
    }
}
