@extends('admin.layouts.app')

@section('title', 'Settings')
@section('subtitle', 'Contact details, social links, shop options and SEO. Tick “Pending” for values the clinic still has to confirm.')
@section('actions')
    @if ($pendingOnly)
        <a href="{{ route('admin.settings.index') }}" class="btn-ghost btn-sm">Show all settings</a>
    @else
        <a href="{{ route('admin.settings.index', ['pending' => 1]) }}" class="btn-secondary btn-sm"><i data-lucide="clipboard-list" class="h-4 w-4"></i> Pending ({{ $pendingCount }})</a>
    @endif
@endsection

@section('content')
    @if ($groups->isEmpty())
        @include('admin.partials.empty', ['icon' => 'settings', 'title' => $pendingOnly ? 'Nothing pending' : 'No settings found'])
    @else
        <form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-6">
            @csrf @method('PUT')
            @foreach ($groups as $group => $settings)
                <section class="card overflow-hidden">
                    <h2 class="border-b border-beige/70 px-5 py-4 text-2xl">{{ \App\Http\Controllers\Admin\SettingController::GROUP_LABELS[$group] ?? \Illuminate\Support\Str::headline($group) }}</h2>
                    <div class="divide-y divide-beige/60">
                        @foreach ($settings as $setting)
                            @php
                                $name = "settings[{$setting->id}][value]";
                                $pendingChecked = session()->hasOldInput() ? (bool) old("settings.{$setting->id}.is_pending") : $setting->is_pending;
                            @endphp
                            <div @class(['grid grid-cols-1 gap-3 px-5 py-4 md:grid-cols-12 md:items-start', 'bg-gold-300/10' => $setting->is_pending])>
                                <div class="md:col-span-4">
                                    <label for="f_settings_{{ $setting->id }}" class="block text-sm font-medium text-ink">{{ $setting->label }}</label>
                                    <p class="font-mono text-base text-ink-muted">{{ $setting->key }}</p>
                                </div>
                                <div class="min-w-0 md:col-span-6">
                                    @if ($setting->type === 'boolean')
                                        @php $on = session()->hasOldInput() ? old("settings.{$setting->id}.value") === '1' : $setting->value === '1'; @endphp
                                        <input type="hidden" name="{{ $name }}" value="0">
                                        <label class="inline-flex items-center gap-2 text-sm text-ink-soft">
                                            <input id="f_settings_{{ $setting->id }}" type="checkbox" name="{{ $name }}" value="1" @checked($on) class="h-4 w-4 rounded accent-burgundy-600"> Enabled
                                        </label>
                                    @else
                                        @include('admin.partials.field', [
                                            'name' => $name, 'label' => null, 'id' => 'f_settings_'.$setting->id, 'value' => $setting->value,
                                            'type' => match ($setting->type) { 'textarea' => 'textarea', 'email' => 'email', 'url' => 'url', 'number' => 'number', default => 'text' },
                                            'rows' => 3, 'attrs' => $setting->type === 'number' ? ['step' => 'any', 'min' => '0'] : [],
                                            'placeholder' => $setting->type === 'url' ? 'https://…' : '',
                                        ])
                                    @endif
                                </div>
                                <div class="md:col-span-2 md:text-right">
                                    <label class="inline-flex cursor-pointer items-center gap-2 rounded-full border border-dashed border-gold-500 bg-gold-300/15 px-3 py-1 text-xs font-medium text-gold-600">
                                        <input type="checkbox" name="settings[{{ $setting->id }}][is_pending]" value="1" @checked($pendingChecked) class="h-3.5 w-3.5 rounded accent-burgundy-600"> Pending
                                    </label>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endforeach
            <div class="sticky bottom-0 z-10 -mx-4 border-t border-beige bg-white/95 px-4 py-3 backdrop-blur sm:mx-0 sm:rounded-2xl sm:border">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <p class="text-xs text-ink-muted">Changes apply to the website immediately.</p>
                    <button type="submit" class="btn-primary btn-sm"><i data-lucide="check" class="h-4 w-4"></i> Save settings</button>
                </div>
            </div>
        </form>
    @endif
@endsection
