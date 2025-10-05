<?php
session_start();

/**
 * Mengecek apakah user sudah login
 */
function isLoggedIn(): bool
{
    return isset($_SESSION['user']);
}

/**
 * Mendapatkan data user yang login
 */
function currentUser(): ?array
{
    return $_SESSION['user'] ?? null;
}

/**
 * Mengecek role user (kalab, laboran, mahasiswa)
 */
function hasRole(string $role): bool
{
    return (isset($_SESSION['user']['role']) && $_SESSION['user']['role'] === $role);
}

/**
 * Redirect aman ke URL lain
 */
function redirect(string $url)
{
    header("Location: " . $url);
    exit;
}
