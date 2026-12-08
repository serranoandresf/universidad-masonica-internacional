<?php
unset($CFG);
global $CFG;
$CFG = new stdClass();

$umi_env = static function (string $name, ?string $default = null): ?string {
    $value = getenv($name);
    return ($value === false || $value === '') ? $default : $value;
};

$CFG->dbtype = 'pgsql';
$CFG->dblibrary = 'native';
$CFG->dbhost = $umi_env('MOODLE_DB_HOST', 'localhost');
$CFG->dbname = $umi_env('MOODLE_DB_NAME', 'moodle');
$CFG->dbuser = $umi_env('MOODLE_DB_USER', 'postgres');
$CFG->dbpass = $umi_env('MOODLE_DB_PASSWORD', '');
$CFG->prefix = $umi_env('MOODLE_DB_PREFIX', 'mdl_');
$CFG->dboptions = [
    'dbpersist' => false,
    'dbsocket' => false,
    'dbport' => $umi_env('MOODLE_DB_PORT', '5432'),
    'connecttimeout' => 10,
];

$CFG->wwwroot = rtrim((string) $umi_env('MOODLE_URL', 'http://localhost'), '/');
$CFG->sslproxy = str_starts_with($CFG->wwwroot, 'https://');
$CFG->routerconfigured = true;

$CFG->dataroot = $umi_env('MOODLE_DATAROOT', '/var/moodledata');
$CFG->localcachedir = '/var/cache/moodle';
$CFG->directorypermissions = 02770;
$CFG->admin = 'admin';

$redis_host = $umi_env('MOODLE_REDIS_HOST');
if ($redis_host !== null) {
    $CFG->session_handler_class = '\core\session\redis';
    $CFG->session_redis_host = $redis_host;
    $CFG->session_redis_port = (int) $umi_env('MOODLE_REDIS_PORT', '6379');
    $CFG->session_redis_auth = (string) $umi_env('MOODLE_REDIS_PASSWORD', '');
    $CFG->session_redis_database = 0;
    $CFG->session_redis_prefix = 'umi_sess_';
    $CFG->session_redis_acquire_lock_timeout = 120;
    $CFG->session_redis_lock_expire = 7200;
} else {
    $CFG->session_handler_class = '\core\session\database';
}

$CFG->disableupdateautodeploy = true;
$CFG->preventexecpath = true;
$CFG->pathtogs = '/usr/bin/gs';
$CFG->pathtopdftoppm = '/usr/bin/pdftoppm';
$CFG->pathtodu = '/usr/bin/du';
$CFG->cronclionly = true;

unset($umi_env, $redis_host);
require_once(__DIR__ . '/lib/setup.php');
