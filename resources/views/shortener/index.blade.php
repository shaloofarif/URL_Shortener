@extends('layouts.app')

@section('content')
<form action="{{ route('shortener.store') }}" method="POST" class="rounded-lg bg-white shadow p-5 space-y-4">
  @csrf
  <div>
    <label class="block text-sm font-medium">Long URL</label>
    <input name="original_url" type="url" required placeholder="https://example.com/some/very/long/path?with=query"
           class="mt-1 w-full rounded-md border px-3 py-2" value="{{ old('original_url') }}">
  </div>

  <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <div>
      <label class="block text-sm font-medium">Custom alias (optional)</label>
      <div class="mt-1 flex">
        <span class="inline-flex items-center rounded-l-md border border-r-0 px-3 bg-slate-50 text-slate-700">
          {{ url('/') }}/
        </span>
        <input name="custom_code" type="text" minlength="4" maxlength="30" placeholder="my-alias"
               class="w-full rounded-r-md border px-3 py-2" value="{{ old('custom_code') }}">
      </div>
      <p class="text-xs text-slate-500 mt-1">Letters, numbers, dashes/underscores.</p>
    </div>

    <div>
      <label class="block text-sm font-medium">Expiry</label>
      <select name="expires_in" class="mt-1 w-full rounded-md border px-3 py-2">
        <option value="never" @selected(old('expires_in')==='never')>Never</option>
        <option value="1h" @selected(old('expires_in')==='1h')>1 hour</option>
        <option value="24h" @selected(old('expires_in')==='24h')>24 hours</option>
        <option value="7d" @selected(old('expires_in')==='7d')>7 days</option>
        <option value="30d" @selected(old('expires_in')==='30d')>30 days</option>
      </select>
    </div>
  </div>

  <div class="pt-2">
    <button class="inline-flex items-center rounded-md bg-black text-white px-4 py-2 font-medium hover:opacity-90">
      Shorten
    </button>
  </div>
</form>

@if($recent->count())
  <div class="mt-8">
    <h2 class="text-lg font-semibold mb-3">Recent links</h2>
    <div class="rounded-lg bg-white shadow divide-y">
      @foreach($recent as $u)
        <div class="p-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
          <div>
            <a class="font-mono underline" href="{{ route('shortener.show', $u->code) }}">{{ $u->short_url }}</a>
            <div class="text-xs text-slate-500 truncate max-w-xl">{{ $u->original_url }}</div>
          </div>
          <div class="text-xs text-slate-500">
            {{ $u->clicks }} clicks
            @if($u->is_expired) • <span class="text-red-600">expired</span> @endif
          </div>
        </div>
      @endforeach
    </div>
  </div>
@endif
@endsection
