<?php

namespace App\Services;

use Carbon\Carbon;

class AccountDeviceService
{
    public function describe(?string $userAgent, ?string $ipAddress, int|string|null $lastActivity): array
    {
        $ua = $userAgent ?: '';
        $os = $this->detectOperatingSystem($ua);
        $browser = $this->detectBrowser($ua);
        $device = $this->detectDevice($ua);
        $lastActivityAt = $lastActivity
            ? Carbon::createFromTimestamp((int) $lastActivity)
            : null;

        return [
            'name' => trim($device . ' ' . $os . ($browser ? ' - ' . $browser : '')),
            'device' => $device,
            'os' => $os,
            'browser' => $browser,
            'ip_address' => $ipAddress ?: 'Không xác định',
            'last_activity_at' => $lastActivityAt,
            'last_activity_text' => $this->relativeTime($lastActivityAt),
        ];
    }

    private function detectDevice(string $ua): string
    {
        if (preg_match('/iPad/i', $ua)) {
            return 'Máy tính bảng';
        }
        if (preg_match('/Mobile|Android|iPhone/i', $ua)) {
            return 'Điện thoại';
        }

        return 'Máy tính';
    }

    private function detectOperatingSystem(string $ua): string
    {
        return match (true) {
            (bool) preg_match('/Windows NT 10\.0/i', $ua) => 'Windows',
            (bool) preg_match('/Windows/i', $ua) => 'Windows',
            (bool) preg_match('/Android/i', $ua) => 'Android',
            (bool) preg_match('/iPhone|iPad|iPod/i', $ua) => 'iOS',
            (bool) preg_match('/Macintosh|Mac OS X/i', $ua) => 'macOS',
            (bool) preg_match('/Linux/i', $ua) => 'Linux',
            default => 'Không xác định',
        };
    }

    private function detectBrowser(string $ua): string
    {
        return match (true) {
            (bool) preg_match('/Edg\//i', $ua) => 'Edge',
            (bool) preg_match('/OPR\//i', $ua) => 'Opera',
            (bool) preg_match('/Firefox\//i', $ua) => 'Firefox',
            (bool) preg_match('/Chrome\//i', $ua) => 'Chrome',
            (bool) preg_match('/Safari\//i', $ua) => 'Safari',
            default => 'Trình duyệt khác',
        };
    }

    private function relativeTime(?Carbon $time): string
    {
        if (!$time) {
            return 'Không xác định';
        }

        $seconds = max(0, now()->diffInSeconds($time));
        if ($seconds < 60) {
            return $seconds . ' giây trước';
        }

        $minutes = (int) floor($seconds / 60);
        if ($minutes < 60) {
            return $minutes . ' phút trước';
        }

        $hours = (int) floor($minutes / 60);
        if ($hours < 24) {
            return $hours . ' giờ trước';
        }

        $days = (int) floor($hours / 24);
        if ($days < 30) {
            return $days . ' ngày trước';
        }

        return $time->format('d/m/Y H:i');
    }
}
