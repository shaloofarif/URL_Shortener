<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ config('app.name') }}</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-900">
  <div class="max-w-3xl mx-auto px-4 py-10">
    <h1 class="text-3xl font-bold tracking-tight">{{ config('app.name') }}</h1>
    <p class="text-sm text-slate-600 mt-1">Paste a long URL, get a short one. Optional alias & expiry.</p>

    @if (session('success'))
      <div class="mt-4 rounded-md border border-green-200 bg-green-50 px-4 py-3 text-green-800">
        {{ session('success') }}
      </div>
    @endif
    @if ($errors->any())
      <div class="mt-4 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-red-800">
        <ul class="list-disc pl-4">
          @foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach
        </ul>
      </div>
    @endif

    <div class="mt-6">
      @yield('content')
    </div>

    <footer class="mt-16 text-xs text-slate-500">
      Built with Laravel • {{ now()->year }}
    </footer>
  </div>
</body>
</html>
