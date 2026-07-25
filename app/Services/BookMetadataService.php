<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BookMetadataService
{
    /**
     * Fetch metadata from Google Books or Open Library API.
     *
     * @param string|null $isbn
     * @return array ['description' => ?string, 'cover_url' => ?string]
     */
    public static function fetchMetadata(?string $isbn): array
    {
        if (!$isbn) {
            return ['description' => null, 'cover_url' => null];
        }

        try {
            $google = Http::timeout(3)->get('https://www.googleapis.com/books/v1/volumes', ['q' => "isbn:$isbn"]);

            if ($google->successful() && isset($google['items'][0])) {
                $info = $google['items'][0]['volumeInfo'];
                $desc = self::sanitizeDescription($info['description'] ?? null);
                
                $coverUrl = isset($info['imageLinks']['thumbnail']) 
                    ? str_replace('http://', 'https://', $info['imageLinks']['thumbnail']) 
                    : null;
                
                $localCover = self::downloadCover($coverUrl, $isbn);

                return [
                    'description' => $desc,
                    'cover_url' => $localCover
                ];
            }

            $open = Http::timeout(3)->get('https://openlibrary.org/api/books', [
                'bibkeys' => "ISBN:$isbn",
                'format' => 'json',
                'jscmd' => 'data'
            ]);

            if ($open->successful()) {
                $data = $open->json();
                if (isset($data["ISBN:$isbn"])) {
                    $book = $data["ISBN:$isbn"];
                    $desc = self::sanitizeDescription($book['notes'] ?? null);
                    
                    $coverUrl = isset($book['cover'])
                        ? ($book['cover']['large'] ?? $book['cover']['medium'] ?? $book['cover']['small'] ?? null)
                        : null;
                        
                    $localCover = self::downloadCover($coverUrl, $isbn);

                    return [
                        'description' => $desc,
                        'cover_url' => $localCover
                    ];
                }
            }
        } catch (\Exception $e) {
            // Ignore network errors
        }

        return [
            'description' => null,
            'cover_url' => null
        ];
    }
    /**
     * Download and save a cover image locally.
     *
     * @param string|null $url Remote image URL
     * @param string $isbn ISBN for naming the file
     * @return string|null Local path (e.g. /storage/covers/isbn.jpg)
     */
    public static function downloadCover(?string $url, string $identifier): ?string
    {
        if (!$url || !$identifier) {
            return null;
        }

        try {
            $existing = collect(Storage::disk('public')->files('covers'))
                ->first(fn($file) => str_starts_with(basename($file), $identifier . '.'));

            if ($existing) {
                return $existing;
            }

            $response = Http::timeout(10)->retry(2, 500)->get($url);
            
            if ($response->successful() && str_starts_with($response->header('Content-Type'), 'image/')) {
                $contentType = $response->header('Content-Type');
                $extension = 'jpg';
                if (str_contains($contentType, 'png')) $extension = 'png';
                elseif (str_contains($contentType, 'webp')) $extension = 'webp';
                elseif (str_contains($contentType, 'gif')) $extension = 'gif';

                $filename = "covers/{$identifier}.{$extension}";
                
                Storage::disk('public')->put($filename, $response->body());
                
                return $filename;
            }
        } catch (\Exception $e) {
            // Ignore download failures, return null
        }

        return null;
    }

    /**
     * Sanitize and truncate book description.
     */
    public static function sanitizeDescription(?string $description, int $limit = 1000): ?string
    {
        if (!$description) {
            return null;
        }

        // Strip HTML tags
        $cleanText = strip_tags($description);
        
        // Decode HTML entities (e.g., &amp; -> &)
        $cleanText = html_entity_decode($cleanText, ENT_QUOTES, 'UTF-8');
        
        // Remove excess whitespace
        $cleanText = preg_replace('/\s+/', ' ', trim($cleanText));
        
        // Truncate cleanly
        return Str::limit($cleanText, $limit);
    }
}
