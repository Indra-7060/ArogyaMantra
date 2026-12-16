{{--
    Admin form field. Params: name, label, type (text|textarea|select|number|email|url|date|datetime-local|password|file|color),
    value, options (for select; nested arrays become optgroups), required, help, rows, placeholder (false = no empty option),
    attrs (array of extra attributes), class (wrapper), id, inputClass.
--}}
@php
    $type = $type ?? 'text';
    $dot = str_replace(['[]', '[', ']'], ['', '.', ''], $name);
    $fieldId = $id ?? 'f_'.preg_replace('/[^A-Za-z0-9_]/', '_', $name);
    $current = old($dot, $value ?? null);
    $isRequired = $required ?? false;
    $extra = $attrs ?? [];
    $hasError = $errors->has($dot);
    $inputClasses = 'form-input py-2.5 '.($hasError ? 'border-burgundy-400 ' : '').($inputClass ?? '');
@endphp
<div class="{{ $class ?? '' }}">
    @if (! empty($label))
        <label for="{{ $fieldId }}" class="form-label">{{ $label }} @if ($isRequired)<span class="text-burgundy-600" aria-hidden="true">*</span>@endif</label>
    @endif
    @if ($type === 'textarea')
        <textarea id="{{ $fieldId }}" name="{{ $name }}" rows="{{ $rows ?? 4 }}" class="{{ $inputClasses }} leading-relaxed" placeholder="{{ $placeholder ?? '' }}" @required($isRequired) @foreach ($extra as $attrName => $attrValue) {{ $attrName }}="{{ $attrValue }}" @endforeach @if ($hasError) aria-invalid="true" @endif>{{ $current }}</textarea>
    @elseif ($type === 'select')
        <select id="{{ $fieldId }}" name="{{ $name }}" class="{{ $inputClasses }}" @required($isRequired) @foreach ($extra as $attrName => $attrValue) {{ $attrName }}="{{ $attrValue }}" @endforeach @if ($hasError) aria-invalid="true" @endif>
            @if (($placeholder ?? null) !== false)
                <option value="">{{ $placeholder ?? 'Select…' }}</option>
            @endif
            @foreach ($options ?? [] as $optValue => $optLabel)
                @if (is_iterable($optLabel))
                    <optgroup label="{{ $optValue }}">
                        @foreach ($optLabel as $subValue => $subLabel)
                            <option value="{{ $subValue }}" @selected((string) $current === (string) $subValue)>{{ $subLabel }}</option>
                        @endforeach
                    </optgroup>
                @else
                    <option value="{{ $optValue }}" @selected((string) $current === (string) $optValue)>{{ $optLabel }}</option>
                @endif
            @endforeach
        </select>
    @else
        <input id="{{ $fieldId }}" type="{{ $type }}" name="{{ $name }}" @if (! in_array($type, ['password', 'file'], true)) value="{{ $current }}" @endif class="{{ $inputClasses }}" placeholder="{{ $placeholder ?? '' }}" @required($isRequired) @foreach ($extra as $attrName => $attrValue) {{ $attrName }}="{{ $attrValue }}" @endforeach @if ($hasError) aria-invalid="true" @endif>
    @endif
    @if (! empty($help))<p class="mt-1 text-xs text-ink-muted">{{ $help }}</p>@endif
    @error($dot)<p class="form-error">{{ $message }}</p>@enderror
</div>
