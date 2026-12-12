<?php
declare(strict_types=1);

/**
 * Database connection for the single-container coursework image.
 * These credentials are intended only for this local classroom demo.
 */
function getDatabaseConnection(): PDO
{
    $host = '127.0.0.1';
    $database = 'portfolio_db';
    $username = 'portfolio_user';
    $password = 'portfolio_pass_123';

    $dsn = "mysql:host={$host};dbname={$database};charset=utf8mb4";

    return new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
}
