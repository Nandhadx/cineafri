<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ModifyPost
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check()) {
            $currentParams = $request->route()->parameters();
            switch ($request->route()->getName()) {
                case 'edit.job':
                    $tableName = 'film_jobs';
                    break;

                case 'edit.audition':
                    $tableName = 'casting_and_auditions';
                    break;

                case 'edit.notice':
                    $tableName = 'notices';
                    break;
                case 'edit.video':
                    $tableName = 'videos';
                    break;

                case 'edit.post':
                    $tableName = 'community';
                    break;

                default:
                    $tableName = '';
                    break;
            }

            if (! empty($tableName)) {
                $user = DB::table($tableName)->select('user_id')->where('slug', $currentParams['slug'])->first();
                if ($user->user_id == Auth::user()->id || Auth::user()->is_admin == 1) {
                    return $next($request);
                }

                return redirect()->route('about');
            }

            return redirect()->route('about');
        }

        return redirect()->route('login');
    }
}
