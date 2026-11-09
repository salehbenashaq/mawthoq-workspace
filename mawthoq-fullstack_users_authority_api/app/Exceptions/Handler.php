<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * The list of the inputs that are never flashed to the session on
     * validation exceptions.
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
        // Business rules surface as normal validation-style 422 responses, so
        // the Flutter app and the website can show one consistent message.
        $this->renderable(function (DomainRuleException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        });

        $this->reportable(function (Throwable $e) {
            //
        });
    }
}
