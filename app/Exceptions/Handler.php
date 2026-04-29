<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * Developer email for error notifications
     */
    protected string $developerEmail = 'csenerds@gmail.com';

    /**
     * A list of exception types with their corresponding custom log levels.
     *
     * @var array<class-string<\Throwable>, \Psr\Log\LogLevel::*>
     */
    protected $levels = [
        //
    ];

    /**
     * A list of the exception types that are not reported.
     *
     * @var array<int, class-string<\Throwable>>
     */
    protected $dontReport = [
        \Illuminate\Auth\AuthenticationException::class,
        \Illuminate\Auth\Access\AuthorizationException::class,
        \Symfony\Component\HttpKernel\Exception\HttpException::class,
        \Illuminate\Database\Eloquent\ModelNotFoundException::class,
        \Illuminate\Validation\ValidationException::class,
    ];

    /**
     * A list of the inputs that are never flashed to the session on validation exceptions.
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
     *
     * @return void
     */
    public function register()
    {
        $this->reportable(function (Throwable $e) {
            // Log critical errors to dedicated channel
            if ($this->shouldNotifyDeveloper($e)) {
                $this->logCriticalError($e);
                $this->notifyDeveloper($e);
            }
        });
    }

    /**
     * Render an exception into an HTTP response.
     */
    public function render($request, Throwable $e)
    {
        // Force JSON response for API routes
        if ($request->is('api/*') || $request->expectsJson()) {
            return $this->renderApiException($request, $e);
        }

        // Check for Gmail rate limit error
        if ($e instanceof \Symfony\Component\Mailer\Exception\TransportException) {
            $message = $e->getMessage();
            
            // Gmail daily limit exceeded
            if (strpos($message, '550-5.4.5') !== false || strpos($message, 'sending limit') !== false) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Email service is temporarily unavailable. Please try again later or contact admin.',
                    ], 503);
                }
                
                return response()->view('errors.email-limit', [
                    'message' => 'Our email service has reached its daily limit. Please try again in a few hours or contact admin at admin@yogatimewithprachi.com'
                ], 503);
            }
        }

        return parent::render($request, $e);
    }

    /**
     * Render API exceptions as JSON
     */
    protected function renderApiException($request, Throwable $e)
    {
        // Authentication Exception
        if ($e instanceof \Illuminate\Auth\AuthenticationException) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthenticated. Please login first.',
            ], 401);
        }

        // Authorization Exception
        if ($e instanceof \Illuminate\Auth\Access\AuthorizationException) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to perform this action.',
            ], 403);
        }

        // Validation Exception
        if ($e instanceof \Illuminate\Validation\ValidationException) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors(),
            ], 422);
        }

        // Model Not Found Exception
        if ($e instanceof \Illuminate\Database\Eloquent\ModelNotFoundException) {
            return response()->json([
                'success' => false,
                'message' => 'Resource not found.',
            ], 404);
        }

        // Not Found Exception
        if ($e instanceof \Symfony\Component\HttpKernel\Exception\NotFoundHttpException) {
            return response()->json([
                'success' => false,
                'message' => 'Endpoint not found.',
            ], 404);
        }

        // Method Not Allowed Exception
        if ($e instanceof \Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException) {
            return response()->json([
                'success' => false,
                'message' => 'Method not allowed.',
            ], 405);
        }

        // Token Mismatch Exception
        if ($e instanceof \Illuminate\Session\TokenMismatchException) {
            return response()->json([
                'success' => false,
                'message' => 'CSRF token mismatch.',
            ], 419);
        }

        // Generic HTTP Exception
        if ($e instanceof \Symfony\Component\HttpKernel\Exception\HttpException) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage() ?: 'Server error',
            ], $e->getStatusCode());
        }

        // Default error response
        $statusCode = method_exists($e, 'getStatusCode') ? $e->getStatusCode() : 500;
        
        return response()->json([
            'success' => false,
            'message' => config('app.debug') ? $e->getMessage() : 'Server error. Please try again later.',
            'error' => config('app.debug') ? [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ] : null,
        ], $statusCode);
    }

    /**
     * Determine if this exception warrants developer notification
     */
    protected function shouldNotifyDeveloper(Throwable $e): bool
    {
        // Don't notify for common/expected exceptions
        $ignoredExceptions = [
            \Illuminate\Auth\AuthenticationException::class,
            \Illuminate\Auth\Access\AuthorizationException::class,
            \Symfony\Component\HttpKernel\Exception\NotFoundHttpException::class,
            \Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException::class,
            \Illuminate\Validation\ValidationException::class,
            \Illuminate\Session\TokenMismatchException::class,
        ];

        foreach ($ignoredExceptions as $ignoredException) {
            if ($e instanceof $ignoredException) {
                return false;
            }
        }

        return true;
    }

    /**
     * Log the error to a dedicated critical errors channel
     */
    protected function logCriticalError(Throwable $e): void
    {
        Log::channel('critical')->error('Critical Error', [
            'message' => $e->getMessage(),
            'file' => $e->getFile(),
            'line' => $e->getLine(),
            'trace' => $e->getTraceAsString(),
            'url' => request()->fullUrl(),
            'method' => request()->method(),
            'user_id' => auth()->id(),
            'ip' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }

    /**
     * Send developer email notification for critical errors
     * Rate limited to prevent email flooding
     */
    protected function notifyDeveloper(Throwable $e): void
    {
        // Use developer email (not admin)
        $developerEmail = $this->developerEmail;
        
        if (!$developerEmail) {
            return;
        }

        // Rate limit: max 5 error emails per hour per exception class
        $cacheKey = 'error_notify_' . md5(get_class($e) . $e->getFile() . $e->getLine());
        
        try {
            $count = cache()->get($cacheKey, 0);
            
            if ($count >= 5) {
                return; // Skip - too many similar errors
            }
            
            cache()->put($cacheKey, $count + 1, now()->addHour());
        } catch (\Exception $cacheException) {
            // Cache failed (Redis not available, etc.) - continue without rate limiting
            // This prevents infinite loop when cache itself throws an exception
        }

        try {
            Mail::raw($this->buildErrorEmailContent($e), function ($message) use ($developerEmail) {
                $message->to($developerEmail)
                    ->subject('[YTWP Error] ' . app()->environment() . ' - ' . now()->format('Y-m-d H:i'));
            });
        } catch (\Exception $mailException) {
            // Silently fail - don't create infinite loop
            Log::error('Failed to send error notification email', [
                'error' => $mailException->getMessage()
            ]);
        }
    }

    /**
     * Build the error email content
     */
    protected function buildErrorEmailContent(Throwable $e): string
    {
        return "
Critical Error Detected
=======================

Environment: " . app()->environment() . "
Time: " . now()->format('Y-m-d H:i:s T') . "

Error Details:
--------------
Message: {$e->getMessage()}
File: {$e->getFile()}
Line: {$e->getLine()}

Request Details:
----------------
URL: " . request()->fullUrl() . "
Method: " . request()->method() . "
IP: " . request()->ip() . "
User ID: " . (auth()->id() ?? 'Guest') . "

Stack Trace:
------------
{$e->getTraceAsString()}
        ";
    }
}
