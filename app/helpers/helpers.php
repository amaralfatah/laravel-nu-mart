<?php

if (!function_exists('formatRupiah')) {
    function formatRupiah($number)
    {
        return 'Rp ' . number_format($number, 0, ',', '.');
    }
}

if (!function_exists('getYouTubeVideoLink')) {
    function getYouTubeVideoLink($url)
    {
        if (empty($url)) return null;

        // Get video ID from different types of YouTube URLs
        $videoId = null;

        // Pattern for various YouTube URL formats
        $patterns = [
            '/youtube\.com\/watch\?v=([^\&\?\/]+)/', // Regular youtube.com/watch?v= URLs
            '/youtube\.com\/embed\/([^\&\?\/]+)/',    // Embed URLs
            '/youtube\.com\/v\/([^\&\?\/]+)/',        // Another format
            '/youtu\.be\/([^\&\?\/]+)/',             // youtu.be URLs
        ];

        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $url, $matches)) {
                $videoId = $matches[1];
                break;
            }
        }

        // If video ID was found, return proper embed URL
        if ($videoId) {
            return "https://www.youtube.com/embed/" . $videoId;
        }

        // If the URL is already in correct embed format, return as is
        if (strpos($url, 'youtube.com/embed/') !== false) {
            return $url;
        }

        return null;
    }
}
