<?php
declare(strict_types=1);

function umi_env(string $name, string $default = ''): string {
    $value = getenv($name);
    return ($value === false || $value === '') ? $default : $value;
}
function umi_connect(): ?\PgSql\Connection {
    $parts = [
        'host' => umi_env('MOODLE_DB_HOST', 'localhost'),
        'port' => umi_env('MOODLE_DB_PORT', '5432'),
        'dbname' => umi_env('MOODLE_DB_NAME', 'moodle'),
        'user' => umi_env('MOODLE_DB_USER', 'postgres'),
        'password' => umi_env('MOODLE_DB_PASSWORD'),
        'connect_timeout' => '5',
    ];
    $pairs = [];
    foreach ($parts as $key => $value) {
        $pairs[] = $key . "='" . str_replace(['\\', "'"], ['\\\\', "\\'"], $value) . "'";
    }
    $connection = @pg_connect(implode(' ', $pairs), PGSQL_CONNECT_FORCE_NEW);
    return $connection === false ? null : $connection;
}
function umi_wait(): int {
    $deadline = time() + (int) umi_env('MOODLE_DB_WAIT_SECONDS', '600');
    $attempt = 0;
    do {
        $attempt++;
        $connection = umi_connect();
        if ($connection !== null) {
            pg_close($connection);
            fwrite(STDOUT, "[umi-db] PostgreSQL is reachable\n");
            return 0;
        }
        fwrite(STDOUT, "[umi-db] waiting for PostgreSQL (attempt {$attempt})\n");
        sleep(3);
    } while (time() < $deadline);
    fwrite(STDERR, "[umi-db] database did not become reachable before timeout\n");
    return 1;
}
function umi_installed(): int {
    $connection = umi_connect();
    if ($connection === null) {
        fwrite(STDERR, "[umi-db] database connection failed\n");
        return 1;
    }
    $table = umi_env('MOODLE_DB_PREFIX', 'mdl_') . 'config';
    $result = pg_query_params(
        $connection,
        'SELECT 1 FROM information_schema.tables WHERE table_schema = current_schema() AND table_name = $1',
        [$table]
    );
    if ($result === false) {
        fwrite(STDERR, "[umi-db] installation-state query failed\n");
        pg_close($connection);
        return 1;
    }
    $exists = pg_num_rows($result) > 0;
    pg_close($connection);
    return $exists ? 0 : 3;
}
$command = $argv[1] ?? '';
exit(match ($command) {
    'wait' => umi_wait(),
    'installed' => umi_installed(),
    default => (function (): int {
        fwrite(STDERR, "usage: php umi-db.php wait|installed\n");
        return 1;
    })(),
});
