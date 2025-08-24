<?php
namespace App\Security;

use Nette\Http\Session;
use Nette\Utils\Arrays;

class LoginRateLimiter
{
    public function __construct(private Session $session) {}

    // Nastavení: uprav dle chuti
    private int $maxAttempts = 5;          // kolik špatných pokusů
    private int $lockSeconds = 10 * 60;    // na jak dlouho zamknout (10 min)
    private int $windowSeconds = 15 * 60;  // časové okno pro počítání pokusů (15 min)

    private function &bucket(string $ip, string $identity): array
    {
        $section = $this->session->getSection('loginLimiter');
        $key = sha1($ip . '|' . $identity);
        $data = $section->data ?? [];
        if (!isset($data[$key])) {
            $data[$key] = [
                'attempts' => [],
                'lockUntil' => 0,
            ];
        }
        // vyčisti staré pokusy
        $now = time();
        $data[$key]['attempts'] = array_values(array_filter(
            $data[$key]['attempts'],
            fn(int $ts) => ($now - $ts) <= $this->windowSeconds
        ));
        $section->data = $data;
        return $section->data[$key];
    }

    public function canAttempt(string $ip, string $identity): bool
    {
        $bucket =& $this->bucket($ip, $identity);
        $now = time();
        if ($bucket['lockUntil'] > $now) {
            return false;
        }
        return true;
    }

    public function getRetryAfterSeconds(string $ip, string $identity): int
    {
        $bucket =& $this->bucket($ip, $identity);
        $now = time();
        return max(0, $bucket['lockUntil'] - $now);
    }

    public function recordFailure(string $ip, string $identity): void
    {
        $bucket =& $this->bucket($ip, $identity);
        $bucket['attempts'][] = time();

        if (count($bucket['attempts']) >= $this->maxAttempts) {
            // zamkni
            $bucket['lockUntil'] = time() + $this->lockSeconds;
            // volitelně: po zamknutí vynuluj počítadlo
            $bucket['attempts'] = [];
        }
        $this->session->getSection('loginLimiter')->data = $this->session->getSection('loginLimiter')->data;
    }

    public function recordSuccess(string $ip, string $identity): void
    {
        $bucket =& $this->bucket($ip, $identity);
        $bucket['attempts'] = [];
        $bucket['lockUntil'] = 0;
        $this->session->getSection('loginLimiter')->data = $this->session->getSection('loginLimiter')->data;
    }
}