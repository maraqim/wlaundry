<?php
// app/Config/Database.php
// Sesuaikan username, password, dan database dengan XAMPP kamu

namespace Config;

use CodeIgniter\Database\Config;

class Database extends Config
{
    public string $defaultGroup = 'default';

    public array $default = [
        'DSN'          => '',
        'hostname'     => 'localhost',  // host database
        'username'     => 'root',       // username XAMPP default: root
        'password'     => '',           // password XAMPP default: kosong
        'database'     => 'wlaundry',  // nama database yang sudah dibuat
        'DBDriver'     => 'MySQLi',
        'DBPrefix'     => '',
        'pConnect'     => false,
        'DBDebug'      => true,
        'charset'      => 'utf8mb4',
        'DBCollat'     => 'utf8mb4_general_ci',
        'swapPre'      => '',
        'encrypt'      => false,
        'compress'     => false,
        'strictOn'     => false,
        'failover'     => [],
        'port'         => 3306,
    ];
}
