public function handle($request, Closure $next)
{
    if(auth()->user()->role != 'teacher'){
        return redirect('/dashboard');
    }

    return $next($request);
}