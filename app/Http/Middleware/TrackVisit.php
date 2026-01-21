<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\PageVisit;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;

class TrackVisit
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        
        // تتبع فقط صفحات الويب الرئيسية
        $currentPath = $request->path();
        
        // Skip API routes and admin routes
        if (str_starts_with($currentPath, 'api') || str_starts_with($currentPath, 'admin')) {
            return $response;
        }
        
        // تتبع فقط الصفحات الرئيسية (path() returns '/' for root, 'media' for /media, etc.)
        $allowedPaths = ['/', 'media', 'places'];
        if (!in_array($currentPath, $allowedPaths)) {
            return $response;
        }
        
        // إنشاء أو الحصول على visitor_id من cookie
        $visitorId = $request->cookie('visitor_id');
        if (!$visitorId) {
            $visitorId = Str::uuid()->toString();
            $response->cookie('visitor_id', $visitorId, 60 * 24 * 365); // سنة واحدة
        }
        
        // تحديد اسم الصفحة
        $requestPath = $request->path();
        // Normalize path
        if ($requestPath === '/' || $requestPath === '') {
            $pagePath = '/';
            $pageName = 'Home';
        } else {
            $pagePath = '/' . ltrim($requestPath, '/');
            $pageName = match($requestPath) {
                'media' => 'Media',
                'places' => 'Places',
                default => null,
            };
        }
        
        // Skip if page name is null
        if (!$pageName) {
            return $response;
        }
        
        // التحقق إذا كان زائر متكرر (زار صفحة أخرى من قبل)
        $isReturning = PageVisit::where('visitor_id', $visitorId)
            ->where(function($query) use ($pagePath, $requestPath) {
                $query->where('page_path', '!=', $pagePath)
                      ->orWhere('page_path', '!=', $requestPath);
            })
            ->exists();
        
        // تحديد مصدر الزيارة
        $referrer = $request->header('referer');
        $trafficSource = $this->getTrafficSource($referrer);
        
        // تحليل User Agent
        $userAgent = $request->userAgent();
        $deviceInfo = $this->parseUserAgent($userAgent);
        
        // حفظ الزيارة (سيتم تحديث المدة لاحقاً عبر JavaScript)
        try {
            PageVisit::create([
                'session_id' => session()->getId(),
                'visitor_id' => $visitorId,
                'page_path' => $pagePath,
                'page_name' => $pageName,
                'is_returning' => $isReturning,
                'ip_address' => $request->ip(),
                'user_agent' => $userAgent,
                'device_type' => $deviceInfo['device_type'],
                'browser' => $deviceInfo['browser'],
                'browser_version' => $deviceInfo['browser_version'],
                'os' => $deviceInfo['os'],
                'referrer' => $referrer,
                'traffic_source' => $trafficSource,
                'visited_at' => now(),
            ]);
        } catch (\Exception $e) {
            // Log error but don't break the request
            \Log::error('Failed to track visit: ' . $e->getMessage());
        }
        
        return $response;
    }
    
    private function getTrafficSource($referrer): string
    {
        if (!$referrer) {
            return 'direct';
        }
        
        $referrerHost = parse_url($referrer, PHP_URL_HOST);
        
        // محركات البحث
        $searchEngines = ['google', 'bing', 'yahoo', 'duckduckgo', 'yandex'];
        foreach ($searchEngines as $engine) {
            if (stripos($referrerHost, $engine) !== false) {
                return 'search';
            }
        }
        
        // وسائل التواصل الاجتماعي
        $socialNetworks = ['facebook', 'twitter', 'instagram', 'linkedin', 'youtube', 'tiktok', 'snapchat'];
        foreach ($socialNetworks as $social) {
            if (stripos($referrerHost, $social) !== false) {
                return 'social';
            }
        }
        
        return 'referral';
    }
    
    private function parseUserAgent($userAgent): array
    {
        $deviceType = 'desktop';
        $browser = 'Unknown';
        $browserVersion = '';
        $os = 'Unknown';
        
        // تحديد نوع الجهاز
        if (preg_match('/mobile|android|iphone|ipad|ipod|blackberry|iemobile|opera mini/i', $userAgent)) {
            if (preg_match('/tablet|ipad/i', $userAgent)) {
                $deviceType = 'tablet';
            } else {
                $deviceType = 'mobile';
            }
        }
        
        // تحديد المتصفح
        if (preg_match('/Chrome\/([0-9.]+)/i', $userAgent, $matches)) {
            $browser = 'Chrome';
            $browserVersion = $matches[1];
        } elseif (preg_match('/Safari\/([0-9.]+)/i', $userAgent, $matches) && !preg_match('/Chrome/i', $userAgent)) {
            $browser = 'Safari';
            $browserVersion = $matches[1];
        } elseif (preg_match('/Firefox\/([0-9.]+)/i', $userAgent, $matches)) {
            $browser = 'Firefox';
            $browserVersion = $matches[1];
        } elseif (preg_match('/Edge\/([0-9.]+)/i', $userAgent, $matches)) {
            $browser = 'Edge';
            $browserVersion = $matches[1];
        } elseif (preg_match('/Opera\/([0-9.]+)/i', $userAgent, $matches)) {
            $browser = 'Opera';
            $browserVersion = $matches[1];
        }
        
        // تحديد نظام التشغيل
        if (preg_match('/Windows NT ([0-9.]+)/i', $userAgent, $matches)) {
            $os = 'Windows';
        } elseif (preg_match('/Mac OS X ([0-9_]+)/i', $userAgent, $matches)) {
            $os = 'macOS';
        } elseif (preg_match('/Linux/i', $userAgent)) {
            $os = 'Linux';
        } elseif (preg_match('/iPhone OS ([0-9_]+)/i', $userAgent, $matches)) {
            $os = 'iOS';
        } elseif (preg_match('/Android ([0-9.]+)/i', $userAgent, $matches)) {
            $os = 'Android';
        }
        
        return [
            'device_type' => $deviceType,
            'browser' => $browser,
            'browser_version' => $browserVersion,
            'os' => $os,
        ];
    }
}
