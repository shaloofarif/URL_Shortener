@extends('layouts.app')

@section('content')
<div class="rounded-lg bg-white shadow p-5 space-y-4">
  <div>
    <h2 class="text-xl font-semibold">Your short link</h2>
    <div class="mt-2 flex items-center gap-2">
      <input id="short-url" class="w-full font-mono rounded-md border px-3 py-2" readonly value="{{ $url->short_url }}">
      <button onclick="navigator.clipboard.writeText(document.getElementById('short-url').value)"
              class="rounded-md border px-3 py-2 hover:bg-slate-50">Copy</button>
      <a href="{{ $url->short_url }}" target="_blank"
         class="rounded-md bg-black text-white px-3 py-2">Open</a>
    </div>
  </div>

  <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <div class="rounded-md border p-4">
      <div class="text-xs text-slate-500">QR Code</div>
      {!! QrCode::size(160)->generate($url->short_url) !!}
    </div>
    <div class="rounded-md border p-4">
      <div class="text-xs text-slate-500">Original URL</div>
      <a href="{{ $url->original_url }}" target="_blank" class="break-all underline">{{ $url->original_url }}</a>
    </div>
    <div class="rounded-md border p-4">
      <div class="text-xs text-slate-500">Stats</div>
      <div class="mt-1 text-sm">
        Clicks: <strong>{{ $url->clicks }}</strong><br>
        Last accessed: <strong>{{ $url->last_accessed_at?->diffForHumans() ?? '—' }}</strong><br>
        Expires: <strong>{{ $url->expires_at ? $url->expires_at->diffForHumans() : 'Never' }}</strong>
      </div>
    </div>
  </div>

  <div class="text-xs text-slate-500">
    Share: <span class="font-mono">{{ $url->short_url }}</span>
  </div>
</div>
@endsection
