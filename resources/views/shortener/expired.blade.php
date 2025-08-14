@extends('layouts.app')

@section('content')
<div class="rounded-lg bg-white shadow p-6 text-center space-y-2">
  <div class="text-2xl font-semibold">Link expired</div>
  <div class="text-slate-600">The short link <span class="font-mono">{{ $url->short_url }}</span> has expired.</div>
  <a href="{{ route('shortener.index') }}" class="inline-block mt-4 rounded-md bg-black text-white px-4 py-2">
    Create a new one
  </a>
</div>
@endsection
