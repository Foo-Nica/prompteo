<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('prompteo:rappels')->dailyAt('09:00')->timezone('Africa/Porto-Novo');
