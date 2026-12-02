<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(Request $request): View
    {
        $catalogue = config('learning');
        $search = mb_substr(trim((string) $request->query('q', '')), 0, 100);

        return view('home', [
            'workshops' => $this->filter($catalogue['workshops'], $search, true),
            'webinars' => $this->filter($catalogue['webinars'], $search),
            'courses' => $this->filter($catalogue['courses'], $search),
            'workshopCategories' => $this->categories($catalogue['workshops']),
            'courseCategories' => $this->categories($catalogue['courses']),
            'search' => $search,
        ]);
    }

    private function filter(array $items, string $search, bool $isWorkshop = false): Collection
    {
        return collect($items)
            ->map(function (array $item) use ($isWorkshop): object {
                if ($isWorkshop) {
                    $item['starts_at'] = Carbon::now('America/Lima')
                        ->addDays($item['days_until'])
                        ->setTimeFromTimeString($item['time']);
                } elseif (array_key_exists('video_url', $item)) {
                    $item['youtube_id'] = $this->youtubeVideoId($item['video_url']);
                }

                return (object) $item;
            })
            ->filter(function (object $item) use ($search): bool {
                $searchable = mb_strtolower(implode(' ', [
                    $item->title,
                    $item->description,
                    $item->category,
                    $item->instructor_name,
                ]));

                return $search === '' || str_contains($searchable, mb_strtolower($search));
            })
            ->values();
    }

    private function youtubeVideoId(mixed $videoUrl): ?string
    {
        if (! is_string($videoUrl) || trim($videoUrl) === '') {
            return null;
        }

        $parts = parse_url($videoUrl);

        if (! is_array($parts) || ! isset($parts['host'])) {
            return null;
        }

        $host = strtolower($parts['host']);
        $path = trim($parts['path'] ?? '', '/');
        $videoId = null;

        if ($host === 'youtu.be') {
            $videoId = explode('/', $path)[0] ?? null;
        } elseif (in_array($host, [
            'youtube.com',
            'www.youtube.com',
            'm.youtube.com',
            'youtube-nocookie.com',
            'www.youtube-nocookie.com',
        ], true)) {
            if ($path === 'watch') {
                parse_str($parts['query'] ?? '', $query);
                $videoId = $query['v'] ?? null;
            } elseif (preg_match('~^(?:embed|shorts|live)/([A-Za-z0-9_-]{11})~', $path, $matches)) {
                $videoId = $matches[1];
            }
        }

        return is_string($videoId) && preg_match('/^[A-Za-z0-9_-]{11}$/', $videoId)
            ? $videoId
            : null;
    }

    private function categories(array $items): Collection
    {
        return collect($items)
            ->pluck('category')
            ->unique()
            ->sort()
            ->values();
    }
}
