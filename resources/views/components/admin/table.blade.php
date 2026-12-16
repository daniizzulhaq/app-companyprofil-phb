@props(['paginator' => null, 'empty' => 'Belum ada data.'])
<div class="admin-card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-100">
            <thead class="bg-slate-50/80"><tr>{{ $head }}</tr></thead>
            <tbody class="divide-y divide-slate-100">
                @if ($slot->isEmpty())
                    <tr><td colspan="20" class="px-4 py-16 text-center text-sm text-slate-500">{{ $empty }}</td></tr>
                @else
                    {{ $slot }}
                @endif
            </tbody>
        </table>
    </div>
    @if ($paginator && $paginator->hasPages())
        <div class="border-t border-slate-100 px-4 py-3">{{ $paginator->onEachSide(1)->links('vendor.pagination.admin') }}</div>
    @endif
</div>
