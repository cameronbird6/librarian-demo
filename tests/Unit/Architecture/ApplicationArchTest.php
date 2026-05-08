<?php

arch('kb console commands are organized by domain namespace')
    ->expect('App\\Console\\Commands\\Kb')
    ->toBeClasses()
    ->toHaveSuffix('Command');

arch('models extend eloquent base model')
    ->expect('App\\Models')
    ->toBeClasses()
    ->toExtend('Illuminate\\Database\\Eloquent\\Model');

arch('actions are invokable classes')
    ->expect('App\\Actions')
    ->toBeClasses();

arch('no debugging statements left in code')
    ->expect(['dd', 'dump', 'ray', 'var_dump'])
    ->not->toBeUsed();
