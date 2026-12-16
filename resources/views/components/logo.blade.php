@props(['dark' => false, 'showName' => true])
<span {{ $attributes->merge(['class' => 'inline-flex min-w-0 items-center gap-2.5 sm:gap-3']) }}>
    <img src="{{ logo_url() }}" alt="{{ setting('company_name') }}" width="44" height="44" class="h-10 w-10 shrink-0 object-contain sm:h-11 sm:w-11">
    @if ($showName)
        <span class="flex min-w-0 flex-col leading-none">
            <span @class(['truncate font-heading text-[0.76rem] font-extrabold tracking-tight min-[400px]:text-[0.9rem] sm:text-base', 'text-white' => $dark, 'text-secondary' => ! $dark])>{{ setting('company_name', config('app.name')) }}</span>
            @if (setting('company_name_zh'))
                <span @class(['mt-1 truncate text-[0.65rem] font-medium tracking-[0.3em] sm:text-[0.7rem]', 'text-primary' => true])>{{ setting('company_name_zh') }}</span>
            @endif
        </span>
    @endif
</span>
