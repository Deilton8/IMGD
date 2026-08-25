<?php
namespace App\Core;

class Config
{
    private static array $cache = [];
    private static bool  $loaded = false;

    /**
     * Carrega o ficheiro .env uma única vez
     */
    private static function load(): void
    {
        if (self::$loaded) return;

        $envFile = dirname(__DIR__, 2) . '/public/.env';
        if (!file_exists($envFile)) {
            self::$loaded = true;
            return;
        }

        $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '' || str_starts_with($line, '#')) continue;
            if (!str_contains($line, '=')) continue;

            [$key, $value] = explode('=', $line, 2);
            $key   = trim($key);
            $value = trim(explode('#', $value, 2)[0]); // strip inline comments
            $value = trim($value, '"\'');

            self::$cache[$key] = $value;
            if (!isset($_ENV[$key])) putenv("{$key}={$value}");
        }

        self::$loaded = true;
    }

    /**
     * Obtém um valor de configuração.
     * Prioridade: .env > valores padrão hardcoded
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        self::load();

        // Map de chaves de BD para variáveis de ambiente
        $envMap = [
            'db_host' => 'DB_HOST',
            'db_port' => 'DB_PORT',
            'db_name' => 'DB_NAME',
            'db_user' => 'DB_USER',
            'db_pass' => 'DB_PASS',
        ];

        $envKey = $envMap[$key] ?? strtoupper($key);

        // 1. Variável de ambiente do sistema
        if (($val = getenv($envKey)) !== false) return $val;
        // 2. Cache do .env
        if (isset(self::$cache[$envKey])) return self::$cache[$envKey];
        // 3. Defaults de fallback
        $defaults = [
            'db_host' => 'localhost',
            'db_port' => '3306',
            'db_name' => 'igreja',
            'db_user' => 'root',
            'db_pass' => '',
        ];

        return $defaults[$key] ?? $default;
    }
}
