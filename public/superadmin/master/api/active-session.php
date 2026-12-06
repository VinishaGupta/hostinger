<?php

function activeSessionFile(): string
{
    return sys_get_temp_dir() . '/masteradmin-active-sessions.json';
}

function activeSessionKey(string $username): string
{
    return strtolower(trim($username));
}

function updateActiveSessions(callable $update): mixed
{
    $handle = fopen(activeSessionFile(), 'c+');

    if ($handle === false) {
        throw new RuntimeException('Unable to open active session store.');
    }

    try {
        if (!flock($handle, LOCK_EX)) {
            throw new RuntimeException('Unable to lock active session store.');
        }

        $contents = stream_get_contents($handle);
        $sessions = json_decode($contents ?: '{}', true);
        $sessions = is_array($sessions) ? $sessions : [];
        $result = $update($sessions);

        ftruncate($handle, 0);
        rewind($handle);
        fwrite($handle, json_encode($sessions, JSON_THROW_ON_ERROR));
        fflush($handle);
        flock($handle, LOCK_UN);

        return $result;
    } finally {
        fclose($handle);
    }
}

function claimActiveSession(string $username, string $sessionId, string $loginInstanceId): bool
{
    $key = activeSessionKey($username);

    return updateActiveSessions(function (array &$sessions) use ($key, $sessionId, $loginInstanceId): bool {
        // A successful login is the single active login for this username.
        // Replacing this record makes the previous browser/device stale.
        $sessions[$key] = [
            'session_id' => $sessionId,
            'login_instance_id' => $loginInstanceId
        ];
        return true;
    });
}

function hasActiveSession(string $username, string $sessionId, string $loginInstanceId): bool
{
    $key = activeSessionKey($username);

    return updateActiveSessions(function (array &$sessions) use ($key, $sessionId, $loginInstanceId): bool {
        $activeSession = $sessions[$key] ?? null;
        if (is_string($activeSession)) {
            $activeSession = ['session_id' => $activeSession, 'login_instance_id' => ''];
        }

        return is_array($activeSession)
            && hash_equals((string)($activeSession['session_id'] ?? ''), $sessionId)
            && hash_equals((string)($activeSession['login_instance_id'] ?? ''), $loginInstanceId);
    });
}

function releaseActiveSession(string $username, string $sessionId, string $loginInstanceId): void
{
    $key = activeSessionKey($username);

    updateActiveSessions(function (array &$sessions) use ($key, $sessionId, $loginInstanceId): void {
        $activeSession = $sessions[$key] ?? null;

        if (is_array($activeSession)
            && ($activeSession['session_id'] ?? null) === $sessionId
            && ($activeSession['login_instance_id'] ?? null) === $loginInstanceId
        ) {
            unset($sessions[$key]);
        }
    });
}
