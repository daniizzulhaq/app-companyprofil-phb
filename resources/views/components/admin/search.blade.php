@props(['placeholder' => 'Cari...'])
<form method="GET" class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center">
    <div class="relative flex-1 sm:max-w-sm">
        <x-icon name="magnifying-glass" class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" />
        <input type="search" name="q" value="{{ request('q') }}" placeholder="{{ $placeholder }}" class="admin-input pl-10">
    </div>
    {{ $slot }}
    <button type="submit" class="btn-secondary !py-2.5">Cari</button>
    @if (request()->hasAny(['q', 'category', 'status']) && collect(request()->only(['q', 'category', 'status']))->filter()->isNotEmpty())
        <a href="{{ url()->current() }}" class="text-sm font-medium text-slate-500 hover:text-secondary">Reset</a>
    @endif
</form>
