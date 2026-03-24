<?php

use App\Models\Nature;
use Carbon\Carbon;
use Illuminate\Container\Attributes\Auth;
use Illuminate\Support\Facades\Auth as FacadesAuth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;



if (!function_exists('dMY')) {
    function dMY($date)
    {
        if (!$date) { return null; }
        return Carbon::parse($date)->format('d M Y');
    }
}



 