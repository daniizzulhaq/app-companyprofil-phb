@props(['edit' => null, 'delete' => null, 'message' => null])
<div class="flex items-center justify-end gap-1">
    {{ $slot }}
    @if ($edit)
        <a href="{{ $edit }}" class="inline-flex h-9 w-9 items-center justify-center rounded-lg text-slate-500 transition hover:bg-secondary/5 hover:text-secondary" title="Edit"><x-icon name="pencil-square" class="h-5 w-5" /></a>
    @endif
    @if ($delete)
        <form method="POST" action="{{ $delete }}" x-data @submit.prevent="$dispatch('confirm-delete', { form: $el, message: @js($message) })">
            @csrf @method('DELETE')
            <button type="submit" class="inline-flex h-9 w-9 items-center justify-center rounded-lg text-slate-500 transition hover:bg-red-50 hover:text-red-600" title="Hapus"><x-icon name="trash" class="h-5 w-5" /></button>
        </form>
    @endif
</div>
