<?php
//app\Jobs\FetchBookMetadata.php
namespace App\Jobs;

use App\Models\Book;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;

class FetchBookMetadata implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $book;

    public function __construct(Book $book)
    {
        $this->book = $book;
    }

    public function handle(): void
    {
        if (!$this->book->isbn)
            return;

        $isbn = $this->book->isbn;

        try {
            $apiData = \App\Services\BookMetadataService::fetchMetadata($isbn);
            
            $this->book->update([
                'description' => $apiData['description'] ?? $this->book->description,
                'cover_url' => $apiData['cover_url'] ?? $this->book->cover_url
            ]);
        } catch (\Exception $e) {
            // Ignore network timeouts so the queue doesn't crash
        }

    }
}