<?php

declare(strict_types=1);

require __DIR__ . '/third-party/vendor/autoload.php';

$logger = new \TestProject\Monolog\Logger( 'namespace-prefix-test' );
$logger->pushHandler( new \TestProject\Monolog\Handler\NullHandler() );
$logger->info( 'Namespaced dependency loaded.' );

if ( ! $logger instanceof \TestProject\Psr\Log\LoggerInterface ) {
	throw new \RuntimeException( 'The prefixed PSR-3 interface was not loaded.' );
}

echo "Prefixed dependencies loaded successfully.\n";
