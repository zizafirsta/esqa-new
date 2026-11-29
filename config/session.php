<?php
return ['driver'=>env('SESSION_DRIVER','file'),'lifetime'=>240,'expire_on_close'=>false,'encrypt'=>false,
 'files'=>storage_path('framework/sessions'),'connection'=>null,'table'=>'sessions','store'=>null,'lottery'=>[2,100],
 'cookie'=>'esqa_session','path'=>'/','domain'=>null,'secure'=>null,'http_only'=>true,'same_site'=>'lax','partitioned'=>false];
