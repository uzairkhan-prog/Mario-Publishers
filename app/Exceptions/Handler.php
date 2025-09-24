<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Throwable;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use App\Models\Service;
use App\Models\Blog;
use App\Models\Portfolio;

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

    public function render($request, Throwable $exception)
    {
        $services = Service::whereNull('parent_id')->get();
        $blogs = Blog::take(6)->get();
        $portfolios = Portfolio::all();

        if ($exception instanceof NotFoundHttpException) {
            return response()->view('errors.404', compact('services', 'blogs', 'portfolios'), 404);
        }

        return parent::render($request, $exception);
    }
}
