@props(['name', 'label', 'type' => 'text', 'required' => false, 'value' => null, 'options' => null, 'placeholder' => null, 'rows' => 4, 'help' => null])
@php $id = 'f_'.str_replace(['[', ']', '.'], '_', $name); $dotName = str_replace(['[', ']'], ['.', ''], $name); $val = old($dotName, $value); @endphp
<div {{ $attributes->only('class') }}>
    <label for="{{ $id }}" class="form-label">{{ $label }} @if ($required)<span class="text-burgundy-600" aria-hidden="true">*</span>@endif</label>
    @if ($type === 'textarea')
        <textarea id="{{ $id }}" name="{{ $name }}" rows="{{ $rows }}" class="form-input" placeholder="{{ $placeholder }}" @required($required) {{ $attributes->except('class') }}>{{ $val }}</textarea>
    @elseif ($type === 'select')
        <select id="{{ $id }}" name="{{ $name }}" class="form-input" @required($required) {{ $attributes->except('class') }}>
            <option value="">{{ $placeholder ?? 'Select…' }}</option>
            @foreach ($options as $k => $v)
                <option value="{{ $k }}" @selected((string) $val === (string) $k)>{{ $v }}</option>
            @endforeach
        </select>
    @else
        <input id="{{ $id }}" type="{{ $type }}" name="{{ $name }}" value="{{ $type === 'password' ? '' : $val }}" class="form-input" placeholder="{{ $placeholder }}" @required($required) {{ $attributes->except('class') }}>
    @endif
    @if ($help)<p class="mt-1 text-xs text-ink-muted">{{ $help }}</p>@endif
    @error($dotName)<p class="form-error">{{ $message }}</p>@enderror
</div>
