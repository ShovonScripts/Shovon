@props([
    'name',
    'label',
    'type' => 'text',
    'value' => '',
    'placeholder' => '',
    'hint' => null,
    'error' => null,
    'required' => false,
    'rows' => 5,
    'id' => null,
])

@php
    $fieldId = $id ?? 'field-'.str_replace(['[', ']', '.'], '-', $name);
    $describedBy = collect([
        $hint ? $fieldId.'-hint' : null,
        $error ? $fieldId.'-error' : null,
    ])->filter()->implode(' ');
    $inputClasses = 'w-full rounded-xl border bg-paper px-4 py-3 font-sans text-base text-ink placeholder:text-ink-muted transition-all duration-200 focus:border-accent focus:ring-4 focus:ring-accent/15 focus:outline-none '.($error ? 'border-google-red' : 'border-rule');
@endphp

<div {{ $attributes->only('class')->merge(['class' => 'flex flex-col gap-1.5']) }}>
    <label for="{{ $fieldId }}" class="font-sans text-sm font-medium text-ink">
        {{ $label }}
        @if ($required)
            <span class="text-google-red" aria-hidden="true">*</span>
        @endif
    </label>

    @if ($type === 'textarea')
        <textarea
            id="{{ $fieldId }}"
            name="{{ $name }}"
            rows="{{ $rows }}"
            placeholder="{{ $placeholder }}"
            @if ($required) required @endif
            @if ($error) aria-invalid="true" @endif
            @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
            {{ $attributes->except(['class', 'id', 'name', 'rows', 'placeholder'])->merge(['class' => $inputClasses.' min-h-[120px] resize-y']) }}
        >{{ $value }}</textarea>
    @else
        <input
            id="{{ $fieldId }}"
            name="{{ $name }}"
            type="{{ $type }}"
            value="{{ $value }}"
            placeholder="{{ $placeholder }}"
            @if ($required) required @endif
            @if ($error) aria-invalid="true" @endif
            @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
            {{ $attributes->except(['class', 'id', 'name', 'type', 'value', 'placeholder'])->merge(['class' => $inputClasses.' min-h-[44px]']) }}
        />
    @endif

    @if ($hint)
        <p id="{{ $fieldId }}-hint" class="font-sans text-xs text-ink-muted">
            {{ $hint }}
        </p>
    @endif

    @if ($error)
        <p id="{{ $fieldId }}-error" class="font-sans text-xs font-medium text-google-red" role="alert">
            {{ $error }}
        </p>
    @endif
</div>
