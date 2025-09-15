<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class LogHttpRequests
{
    /** 
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        // Логируем информацию о запросе
        $this->logRequest($request);

        return $next($request);
    }

    /**
     * Логирует информацию о HTTP запросе.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return void
     */
    protected function logRequest(Request $request)
    {
        $logData = [
            'method' => $request->method(),
            'url' => $request->fullUrl(),
            'ip' => $request->ip(),
            'headers' => $request->headers->all(),
            'query_params' => $request->query->all(),
            'request_params' => $request->request->all(),
            'content' => $request->getContent(),
            'cookies' => $request->cookies->all(),
            'files' => $request->allFiles(),
        ];

        Log::channel('requests')->info('HTTP Request', $logData);
    }
}