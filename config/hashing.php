<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default Hash Driver
    |--------------------------------------------------------------------------
    |
    | This option controls the default hash driver used for hashing passwords
    | for your application. You can use "bcrypt" (recommended) or "argon2".
    |
    */

    'driver' => 'bcrypt',

    /*
    |--------------------------------------------------------------------------
    | Bcrypt Options
    |--------------------------------------------------------------------------
    |
    | These options control the Bcrypt algorithm. The "rounds" value determines
    | the cost of hashing. The higher the cost, the slower the hash verification.
    |
    */

    'bcrypt' => [
        'rounds' => 12,
    ],

    /*
    |--------------------------------------------------------------------------
    | Argon Options
    |--------------------------------------------------------------------------
    |
    | These options control the Argon2 algorithm, which may be used if you
    | choose "argon" as your driver.
    |
    */

    'argon' => [
        'memory'  => 65536,
        'threads' => 1,
        'time'    => 4,
    ],

];