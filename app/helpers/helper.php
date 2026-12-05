<?php

function dd($data)
{
    echo "<pre>";
    print_r($data);
    echo "</pre>";
}

/**
 * Extract keywords from text using simple frequency analysis
 */
function extractKeywords(string $text, int $maxCount = 7): array
{
    $text = strip_tags($text);
    $text = preg_replace('/[^\p{L}\p{N}\s]/u', ' ', $text);
    $text = preg_replace('/\s+/u', ' ', $text);
    $text = mb_strtolower($text, 'UTF-8');

    // Remove common Indonesian stopwords
    $stopwords = [
        'dan', 'di', 'ke', 'dari', 'untuk', 'dengan', 'ini', 'itu', 'anda',
        'saya', 'kami', 'mereka', 'ia', 'sering', 'atau', 'bahwa', 'sebagai',
        'pada', 'oleh', 'ataupun', 'jika', 'karena', 'yang', 'bukan', 'adalah',
        'ada', 'dalam', 'tidak', 'lebih', 'sangat', 'memiliki', 'juga', 'dapat',
        'akan', 'sudah', 'para', 'banget', 'dengan', 'sekali', 'maka'
    ];

    $words = array_count_values(preg_split('/\s+/u', $text, -1, PREG_SPLIT_NO_EMPTY));

    // Filter stopwords and short words
    $filtered = [];
    foreach ($words as $word => $count) {
        $word = trim($word);
        if (strlen($word) < 3) continue;
        if (in_array($word, $stopwords, true)) continue;
        $filtered[$word] = $count;
    }

    // Sort by frequency
    arsort($filtered);
    return array_keys(array_slice($filtered, 0, $maxCount, true));
}

/**
 * Generate SEO-friendly meta description (~150 chars)
 */
function generateMetaDescription(string $content): string
{
    // Strip HTML tags but keep readable text
    $clean = strip_tags($content);
    $clean = preg_replace('/\s+/u', ' ', $clean);

    // Take first 150 characters of meaningful content
    $description = mb_substr($clean, 0, 150, 'UTF-8');

    // Try to complete to nearest sentence
    $lastDot = strrpos($description, '.');
    if ($lastDot !== false && $lastDot > 100) {
        $description = mb_substr($description, 0, $lastDot + 1, 'UTF-8');
    }

    return trim($description) . (strlen($clean) > 150 ? '...' : '');
}
