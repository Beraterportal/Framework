<?php

namespace Framework\Authentication;

use Random\RandomException;
use RuntimeException;
use Framework\Models\Sessions\Session;
use Framework\Models\Sessions\SessionWithPlainToken;
use Framework\Models\Users\User;
use Framework\Repositories\SessionRepository;

/**
 * Provides helper methods fpr session token-related stuff.
 */
class SessionHelper
{
    /**
     * Gets the project-wide name for the session cookie.
     *
     * @return string A string representing the session cookie name.
     */
    public static function getSessionCookieName(): string
    {
        return '__Session-token';
    }

    /**
     * Hashes the specified token.
     *
     * @param string $token The token to hash.
     * @return string A string representing the calculated hash value.
     */
    public static function hashToken(string $token): string
    {
        return hash('sha256', $token);
    }

    /**
     * Creates a new session for the specified user.
     * @param User $owner The owner of the session.
     * @param int $expiresIn An integer representing the session's validity period in hours.
     * @return SessionWithPlainToken The newly created session.
     * @throws RuntimeException If a cryptographically secure token could not be generated.
     */
    public static function create(User $owner, int $expiresIn = 1): SessionWithPlainToken
    {
        try {
            $createdAt = time();
            $expiresAt = $createdAt + self::hoursToSeconds($expiresIn);
            $token = bin2hex(random_bytes(32));
            return new SessionWithPlainToken($token, $expiresAt, $createdAt, $owner, fn ($token) => self::hashToken($token));
        } catch (RandomException $e) {
            throw new RuntimeException("Cannot create token.", $e->getCode(), $e);
        }
    }

    /**
     * Sets the session cookie in secure HTTP-only manner.
     *
     * @param ?SessionWithPlainToken $session The session cookie to be set or null if a session cookie should be unset.
     * @return void
     */
    public static function setSessionCookie(?SessionWithPlainToken $session): void
    {
        setcookie(
            self::getSessionCookieName(),
            $session?->token ?? '',
            [
                'expires' => $session?->expiresAt ?? 1,
                'path' => '/',
                'secure' => true,
                'httponly' => true,
                'samesite' => 'Lax'
            ]
        );
    }

    /**
     * Gets a session from the global cookie data.
     *
     * @param SessionRepository $sessionRepository The repository responsible for retrieving sessions.
     * @return ?Session An object representing the session.
     */
    public static function getSessionFromGlobals(SessionRepository $sessionRepository): ?Session
    {
        $token = $_COOKIE[self::getSessionCookieName()] ?? null;
        if (!isset($token))
            return null;

        $session = $sessionRepository->findByTokenHash(self::hashToken($token));
        if (!$session?->isValid())
            return null;

        return $session;
    }

    /**
     * Converts the specified hours to seconds.
     *
     * @param int $hours The hours to be converted.
     * @return int An integer value representing the amount of seconds {@see $hours} contains.
     */
    private static function hoursToSeconds(int $hours): int
    {
        return $hours * 60 * 60;
    }
}