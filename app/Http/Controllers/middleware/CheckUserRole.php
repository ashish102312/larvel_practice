<?php
class CheckUserRole{
    public function handle(Request $request, closure $next){
        echo "Middleware running sucessfully ";
        return $next($request);
    }
}