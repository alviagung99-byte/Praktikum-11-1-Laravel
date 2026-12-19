<?php
use Laravel\Fortify\Features;
return ['guard'=>'web','middleware'=>['web'],'auth_middleware'=>'auth','views'=>true,'prefix'=>'','domain'=>null,'home'=>'/','limiters'=>['login'=>'login'],'features'=>[Features::registration()]];

