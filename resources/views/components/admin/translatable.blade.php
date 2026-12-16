@props(['name', 'label', 'model' => null, 'type' => 'text', 'required' => false, 'rows' => 4, 'help' => null, 'maxlength' => null])
@php
    $locales = config('site.locales');
    $value = function ($locale) use ($name, $model, $type) {
        $key = "{$name}_{$locale}";
        $current = $model ? $model->getAttribute($key) : setting($key);
        $old = old($key, $current);
        return is_array($old) ? implode("\n", $old) : $old;
    };
    $hasError = fn ($locale) => $errors->has("{$name}_{$locale}") || $errors->has("{$name}_{$locale}.*");
    $firstError = collect(array_keys($locales))->first(fn ($l) => $hasError($l)) ?? 'id';
@endphp
<div x-data="{ tab: '{{ $firstError }}' }">
    <div class="mb-1.5 flex flex-wrap items-center justify-between gap-2">
        <span class="admin-label !mb-0">{{ $label }} @if ($required)<span class="text-red-500">*</span>@endif</span>
        <div class="inline-flex rounded-lg bg-slate-100 p-0.5" role="tablist">
            @foreach ($locales as $code => $localeLabel)
                <button type="button" @click="tab = '{{ $code }}'" :class="tab === '{{ $code }}' ? 'bg-white text-secondary shadow-sm' : 'text-slate-500 hover:text-slate-700'"
                        class="relative rounded-md px-2.5 py-1 text-xs font-semibold transition">
                    {{ $code === 'zh' ? '中文' : strtoupper($code) }}
                    @if ($hasError($code))<span class="absolute -right-0.5 -top-0.5 h-2 w-2 rounded-full bg-red-500"></span>@endif
                </button>
            @endforeach
        </div>
    </div>
    @foreach ($locales as $code => $localeLabel)
        @php $field = "{$name}_{$code}"; $isRequired = $required && $code === config('site.default_locale'); @endphp
        <div x-show="tab === '{{ $code }}'" @if (! $loop->first) x-cloak @endif>
            @if ($type === 'text')
                <input type="text" name="{{ $field }}" value="{{ $value($code) }}" @required($isRequired) @if ($maxlength) maxlength="{{ $maxlength }}" @endif
                       lang="{{ $code }}" placeholder="{{ $code === 'id' ? '' : 'Kosongkan untuk memakai versi Indonesia' }}"
                       @class(['admin-input', '!border-red-300' => $hasError($code)])>
            @else
                <textarea name="{{ $field }}" rows="{{ $rows }}" lang="{{ $code }}" @if ($type === 'editor') data-editor @endif @if ($maxlength) maxlength="{{ $maxlength }}" @endif
                          placeholder="{{ $code === 'id' ? ($type === 'lines' ? 'Satu item per baris' : '') : 'Kosongkan untuk memakai versi Indonesia' }}"
                          @class(['admin-input', '!border-red-300' => $hasError($code)])>{{ $value($code) }}</textarea>
            @endif
            @foreach (collect($errors->get($field))->merge(collect($errors->get("{$field}.*"))->flatten())->unique() as $message)
                <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
            @endforeach
        </div>
    @endforeach
    @if ($help)<p class="mt-1.5 text-xs text-slate-500">{{ $help }}</p>@endif
</div>
