<?php

namespace App\Http\Controllers;

use App\Http\Requests\ShortenUrlRequest;
use App\Models\Url;
use App\Services\ShortCodeGenerator;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ShortUrlController extends Controller
{
    // Home: form + recent links (optional)
    public function index()
    {
        $recent = Url::latest()->take(10)->get();
        return view('shortener.index', compact('recent'));
    }

    // Create short link
    public function store(ShortenUrlRequest $request, ShortCodeGenerator $generator)
    {
        $expiresAt = null;
        switch ($request->input('expires_in')) {
            case '1h':  $expiresAt = now()->addHour(); break;
            case '24h': $expiresAt = now()->addDay();  break;
            case '7d':  $expiresAt = now()->addDays(7); break;
            case '30d': $expiresAt = now()->addDays(30); break;
            case 'never':
            case null:
            default:    $expiresAt = null;
        }

        $code = $request->filled('custom_code')
            ? strtolower($request->input('custom_code'))
            : $generator->makeUnique();

        $url = Url::create([
            'original_url' => $request->input('original_url'),
            'code'         => $code,
            'expires_at'   => $expiresAt,
            'created_ip'   => $request->ip(),
            'created_ua'   => substr((string) request()->userAgent(), 0, 512),
        ]);

        return redirect()->route('shortener.show', $url->code)
            ->with('success', 'Short link created!');
    }

    // Show details page for a short link (copy button, stats)
    public function show(Url $url)
    {
        return view('shortener.show', compact('url'));
    }

    // Redirect handler: /{code}
    public function go(Url $url)
    {
        if ($url->is_expired) {
            return view('shortener.expired', compact('url'));
        }

        $url->increment('clicks');
        $url->last_accessed_at = now();
        $url->save();

        // Prevent open redirect issues? We only redirect to stored absolute URLs we validated.
        return redirect()->away($url->original_url, 302);
    }

    // (Optional) JSON stats API
    public function stats(Url $url)
    {
        return response()->json([
            'code'  => $url->code,
            'short' => $url->short_url,
            'url'   => $url->original_url,
            'clicks'=> $url->clicks,
            'last_accessed_at' => optional($url->last_accessed_at)->toIso8601String(),
            'expires_at'       => optional($url->expires_at)->toIso8601String(),
        ]);
    }
}

