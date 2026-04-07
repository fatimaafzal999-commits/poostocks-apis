<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Throwable;
use Illuminate\Auth\AuthenticationException;
use Symfony\Component\HttpKernel\Exception\HttpException;


class Handler extends ExceptionHandler
{
    /**
     * The list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     */
    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            //
        });
    }

    protected function unauthenticated($request, AuthenticationException $exception)
    {
        return $request->expectsJson()
            ? response()->json(['status' => false, 'message' => 'You are not authorized.'], 403)
            : redirect()->guest(route('login'));
    }

    public function render($request, Throwable $exception)
    {
        $response = parent::render($request, $exception);

        if ($response->getStatusCode() === 500) {
            return response()->json(['status' => false, 'message' => 'Something went wrong.'], 200);
        }

        return $response;
    }
}
