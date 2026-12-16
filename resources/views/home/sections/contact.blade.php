@php
    $mapsSrc = setting('maps_embed');
    $info = array_filter([
        ['icon' => 'map-pin', 'label' => __('site.contact.address'), 'value' => setting('address'), 'href' => null],
        ['icon' => 'envelope', 'label' => __('site.contact.email'), 'value' => setting('email'), 'href' => setting('email') ? 'mailto:'.setting('email') : null],
        ['icon' => 'phone', 'label' => __('site.contact.whatsapp'), 'value' => setting('whatsapp') ? setting('phone', '+'.wa_number()) : null, 'href' => setting('whatsapp') ? wa_link(__('site.wa.message')) : null],
        ['icon' => 'clock', 'label' => __('site.contact.hours'), 'value' => setting_t('office_hours'), 'href' => null],
    ], fn ($i) => filled($i['value']));
@endphp
<section id="contact" class="section bg-cream">
    <div class="container-site">
        <x-section-heading :eyebrow="__('site.contact.eyebrow')" :title="__('site.contact.title')" :lead="__('site.contact.lead')" />

        <div class="mt-14 grid gap-8 lg:grid-cols-12">
            <div class="space-y-4 lg:col-span-5" data-animate>
                @foreach ($info as $item)
                    <div class="card flex gap-4 p-5">
                        <div class="icon-tile"><x-icon :name="$item['icon']" /></div>
                        <div class="min-w-0">
                            <p class="text-sm font-medium text-muted">{{ $item['label'] }}</p>
                            @if ($item['href'])
                                <a href="{{ $item['href'] }}" @if (str_starts_with($item['href'], 'http')) target="_blank" rel="noopener" @endif class="mt-0.5 block break-words font-semibold text-ink transition hover:text-secondary">{{ $item['value'] }}</a>
                            @else
                                <p class="mt-0.5 font-semibold text-ink">{{ $item['value'] }}</p>
                            @endif
                        </div>
                    </div>
                @endforeach

                @if ($mapsSrc)
                    <div class="overflow-hidden rounded-2xl border border-slate-200/70 shadow-soft">
                        <iframe src="{{ $mapsSrc }}" title="Google Maps" class="h-64 w-full border-0" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
                    </div>
                @endif
            </div>

            <div class="lg:col-span-7" data-animate style="--delay: 100ms">
                <form method="POST" action="{{ route('contact.store') }}" class="card p-6 sm:p-8" x-data="{ sending: false }" @submit="sending = true" novalidate>
                    @csrf
                    <input type="hidden" name="_ts" value="{{ \Illuminate\Support\Facades\Crypt::encryptString((string) now()->timestamp) }}">
                    {{-- Honeypot anti-spam: disembunyikan dari manusia --}}
                    <div class="absolute -left-[9999px] h-0 w-0 overflow-hidden" aria-hidden="true">
                        <label for="website">Website</label>
                        <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
                    </div>

                    @if (session('contact_success'))
                        <div class="mb-6 flex gap-3 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800" role="status">
                            <x-icon name="check-circle" class="h-5 w-5 shrink-0" /> {{ session('contact_success') }}
                        </div>
                    @endif
                    @error('throttle')
                        <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700" role="alert">{{ $message }}</div>
                    @enderror

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="name" class="form-label">{{ __('site.contact.name') }}</label>
                            <input id="name" name="name" type="text" value="{{ old('name') }}" required maxlength="100" autocomplete="name" class="form-input @error('name') !border-red-400 @enderror">
                            @error('name') <p class="form-error">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="email" class="form-label">{{ __('site.contact.email') }}</label>
                            <input id="email" name="email" type="email" value="{{ old('email') }}" required maxlength="150" autocomplete="email" class="form-input @error('email') !border-red-400 @enderror">
                            @error('email') <p class="form-error">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="phone" class="form-label">{{ __('site.contact.phone') }} <span class="font-normal text-muted">({{ __('site.contact.optional') }})</span></label>
                            <input id="phone" name="phone" type="tel" value="{{ old('phone') }}" maxlength="30" autocomplete="tel" class="form-input @error('phone') !border-red-400 @enderror">
                            @error('phone') <p class="form-error">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="subject" class="form-label">{{ __('site.contact.subject') }} <span class="font-normal text-muted">({{ __('site.contact.optional') }})</span></label>
                            <input id="subject" name="subject" type="text" value="{{ old('subject') }}" maxlength="150" class="form-input @error('subject') !border-red-400 @enderror">
                            @error('subject') <p class="form-error">{{ $message }}</p> @enderror
                        </div>
                        <div class="sm:col-span-2">
                            <label for="message" class="form-label">{{ __('site.contact.message') }}</label>
                            <textarea id="message" name="message" rows="5" required maxlength="3000" placeholder="{{ __('site.contact.placeholder_message') }}" class="form-input @error('message') !border-red-400 @enderror">{{ old('message') }}</textarea>
                            @error('message') <p class="form-error">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <button type="submit" class="btn-primary mt-6 w-full px-6 py-3.5 text-base sm:w-auto" :disabled="sending">
                        <span x-show="!sending">{{ __('site.contact.send') }}</span>
                        <span x-show="sending" x-cloak>{{ __('site.contact.sending') }}</span>
                        <x-icon name="arrow-right" class="h-4 w-4" stroke="2" x-show="!sending" />
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>
