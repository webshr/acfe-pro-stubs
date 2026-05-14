<?php

declare(strict_types=1);

use StubsGenerator\Finder;

return Finder::create()
    ->in( __DIR__ . '/acf-extended-pro' )
    ->notPath( 'languages' )
    ->notPath( 'assets' );
