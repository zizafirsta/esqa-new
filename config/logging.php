<?php
return ['default'=>env('LOG_CHANNEL','single'),'deprecations'=>['channel'=>null,'trace'=>false],
 'channels'=>['single'=>['driver'=>'single','path'=>storage_path('logs/laravel.log'),'level'=>'debug','replace_placeholders'=>true]]];
