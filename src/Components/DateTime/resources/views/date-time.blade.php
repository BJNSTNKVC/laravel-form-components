@php($bottom = $border === 'bottom')
@php($notched = $labelType === 'floating' && ! $bottom)
@php($hasIcon = $showIcon && $icon)

<label
    @class([
        'fc-form-group fc:group fc:relative fc:grid fc:auto-rows-max fc:text-left fc:text-sm fc:leading-4 fc:[.fc-form-group+&]:mt-4 fc:font-base fc:dark:scheme-dark',
        "fc:grid-cols-1 fc:[grid-template-areas:'title'_'input'_'error']" => $labelType === 'column',
        "fc:grid-cols-[min-content_1fr] fc:[grid-template-areas:'title_input'_'._error']" => $labelType === 'row',
        "fc:grid-cols-1 fc:[grid-template-areas:'input'_'error']" => $labelType === 'floating',
        $label,
    ])
    @error($name) invalid @enderror
    for="{{ $id }}"
    x-data="form_date_time"
    @if($interactive) data-interactive @endif
>
    <input
        {{ $attributes->class([
            'fc:peer fc:[grid-area:input] fc:block fc:box-border fc:w-full fc:min-w-0 fc:h-10 fc:m-0 fc:text-[length:inherit] fc:leading-[inherit] fc:font-base fc:text-field-foreground fc:bg-field fc:outline-0',
            'fc:border-current fc:group-[[invalid]]:border-danger' => ! $notched,
            'fc:border-transparent' => $notched,
            'fc:px-4' => ! $bottom,
            'fc:p-0' => $bottom,
            'fc:border-2' => ! $bottom,
            'fc:border-0 fc:border-b-2 fc:rounded-none' => $bottom,
            'fc:rounded-none' => ! $bottom && $borderRadius === 'squared',
            'fc:rounded-small' => ! $bottom && $borderRadius === 'rounded-s',
            'fc:rounded-pill' => ! $bottom && $borderRadius === 'rounded',
            'fc:pr-10' => $hasIcon && ! $bottom,
            'fc:pr-6' => $hasIcon && $bottom,
            'fc:[&::-webkit-calendar-picker-indicator]:absolute fc:[&::-webkit-calendar-picker-indicator]:opacity-0 fc:[&::-webkit-calendar-picker-indicator]:appearance-none fc:[&::-webkit-inner-spin-button]:absolute fc:[&::-webkit-inner-spin-button]:opacity-0 fc:[&::-webkit-inner-spin-button]:appearance-none',
            'fc:[&::-webkit-calendar-picker-indicator]:right-4 fc:[&::-webkit-inner-spin-button]:right-4' => ! $bottom,
            'fc:[&::-webkit-calendar-picker-indicator]:right-0 fc:[&::-webkit-inner-spin-button]:right-0' => $bottom,
        ])->merge([
            'step' => '1',
        ]) }}
        type="datetime-local"
        id="{{ $id }}"
        name="{{ $name }}"
        value="{{ $value }}"
        aria-labelledby="{{ $id }}-title"
        @error($name) aria-invalid="true" @enderror
        @error($name) aria-describedby="{{ $id }}-error" @enderror
        x-ref="input"
    >

    @if($notched)
        <fieldset
            aria-hidden="true"
            @class([
                'fc:[grid-area:input] fc:-mt-2 fc:mx-0 fc:mb-0 fc:px-2 fc:py-0 fc:min-w-0 fc:pointer-events-none fc:border-2 fc:border-current fc:font-semibold fc:text-field-foreground fc:group-[[invalid]]:text-danger',
                'fc:*:invisible fc:*:p-0 fc:*:h-4 fc:*:whitespace-nowrap fc:*:overflow-hidden fc:*:transition-[max-width] fc:*:duration-250 fc:*:ease-linear',
                "fc:*:max-w-full fc:peer-[[value='']]:*:max-w-[0.01px]",
                'fc:rounded-none' => $borderRadius === 'squared',
                'fc:rounded-small' => $borderRadius === 'rounded-s',
                'fc:rounded-pill' => $borderRadius === 'rounded',
            ])
        >
            <legend>
                <span class="fc:px-2">{{ $title }}</span>
            </legend>
        </fieldset>
    @endif

    <span
        @class([
            'fc:font-semibold',
            'fc:group-[[invalid]]:text-danger' => $invalidatedTitle,
            'fc:[grid-area:title]' => $labelType !== 'floating',
            'fc:mb-1' => $labelType === 'column',
            'fc:min-w-[100px] fc:mr-4 fc:py-2.5' => $labelType === 'row',
            'fc:[grid-area:input] fc:absolute fc:transition-all fc:duration-250 fc:ease-linear' => $labelType === 'floating',
            "fc:-top-2 fc:opacity-100 fc:peer-[[value='']]:top-2.5 fc:peer-[[value='']]:opacity-0" => $labelType === 'floating',
            'fc:left-2.5 fc:px-2 fc:rounded-full' => $labelType === 'floating' && ! $bottom,
            'fc:left-0' => $labelType === 'floating' && $bottom,
        ])
        id="{{ $id }}-title"
    >
        {{ $title }}
    </span>

    @if($hasIcon)
        <span
            aria-hidden="true"
            @class([
                'fc:[grid-area:input] fc:flex fc:items-center fc:justify-center fc:box-border fc:h-10 fc:ml-auto fc:select-none fc:pointer-events-none fc:text-inherit fc:fill-current fc:*:grow fc:*:w-auto fc:*:fill-current',
                'fc:min-w-10 fc:*:last-of-type:px-2' => ! $bottom,
                'fc:min-w-6' => $bottom,
            ])
        >
            {!! $icon !!}
        </span>
    @endif

    <x-form::error
        name="{{ $name }}"
        id="{{ $id }}-error"
        x-ref="error"
    />
</label>
