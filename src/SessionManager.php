<?php

declare(strict_types=1);

namespace Yussuf\Core;

class SessionManager
{
    private static ?SessionManager $instance = null;

    private function __construct()
    {
        self::ensureSessionStarted();
    }

    private static function ensureSessionStarted(): void
    {
        if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
            session_start();
        }
    }

    public static function getInstance(): SessionManager
    {
        if (self::$instance === null) {
            self::$instance = new SessionManager();
        }
        return self::$instance;
    }

    public static function getData(string $key): mixed
    {
        self::ensureSessionStarted();
        return $_SESSION[$key] ?? null;
    }

    public static function saveData(string $key, mixed $value): void
    {
        self::ensureSessionStarted();
        $_SESSION[$key] = $value;
    }

    public static function hasKey(string $key): bool
    {
        self::ensureSessionStarted();
        return isset($_SESSION[$key]);
    }

    public static function currentUser(): ?string
    {
        self::ensureSessionStarted();
        $user = $_SESSION["userConnected"] ?? null;
        if (is_object($user)) {
            if (method_exists($user, 'getNomComplet')) {
                return $user->getNomComplet();
            }
            if (property_exists($user, 'nomComplet')) {
                return (string)$user->nomComplet;
            }
        }
        if (is_array($user)) {
            return $user["nomComplet"] ?? $user["nomcomplet"] ?? $user["nom"] ?? null;
        }
        return null;
    }

    public static function getUser(): mixed
    {
        self::ensureSessionStarted();
        return $_SESSION["userConnected"] ?? null;
    }

    public static function isConnected(): bool
    {
        self::ensureSessionStarted();
        return isset($_SESSION["userConnected"]);
    }

    public static function removeData(string $key): void
    {
        self::ensureSessionStarted();
        if (isset($_SESSION[$key])) {
            unset($_SESSION[$key]);
        }
    }

    public static function destroy(): void
    {
        self::ensureSessionStarted();
        session_destroy();
        $_SESSION = [];
    }
}
