<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\UserCreatedMail;
use App\Mail\WelcomeEmailMail;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rules;

class RegisteredUserController extends Controller
{
    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): Response
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'max:255', 'unique:users'],
            'password' => [
                'required',
                'string',
                'min:8',
                'regex:/[a-z]/',
                'regex:/[A-Z]/',
                'regex:/[0-9]/',
                'regex:/[@$!%*#?&]/',
            ],
            [
                'password.regex' => 'Minimum 8 characters, at least one uppercase letter, one lowercase letter, one number, and one special character',
            ]
        ]);

        return DB::transaction(function () use ($request) {

            $input = [
                'name' => $request->name,
                'email' => strtolower($request->email),
                'password' => Hash::make($request->password),
                'status' => 1,
                'confirmed' => 1,
                'platform' => 'web',
                'source' => 'web',
            ];

            $user = User::create($input);

            Auth::login($user);

            //Create notification preferences as default
            $user->notificationPreferences()->create([]);

            event(new Registered($user));

            // Mail::to($user->email)->send(new UserCreatedMail($user));
            Mail::to($user->email)->send(new WelcomeEmailMail());
            // Return a success response
            return response()->noContent();
        });
    }
}
