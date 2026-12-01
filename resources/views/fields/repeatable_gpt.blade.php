<!-- repeatable.blade.php -->
@include('crud::fields.inc.wrapper_start')
@php
    $field = \Uiarts\BackpackRepeatable\FieldConfiguration::normalize($field);

    if(isset($field['value']) && is_string($field['value'])){
        $field['value'] = json_decode($field['value'], true);
    }

    // Ensure the value is a properly indexed array (not an object with numeric keys)
    if (isset($field['value']) && is_array($field['value'])) {
        $field['value'] = array_values($field['value']);
    }

    // Count total elements for lazy loading decision
    $totalElements = 0;
    if (old($field['name'])) {
        $totalElements = count(old($field['name']));
    } elseif (isset($field['value']) && $field['value']) {
        $totalElements = count($field['value']);
    }

    // If more than 5 elements, use lazy loading
    $useLazyLoad = $totalElements > config('backpack-repeatable.lazy_threshold', 5);

    // Collect all unique field types for preloading
    $preloadFieldTypes = [];
    if(!function_exists('collectAllFieldTypes')) {
        function collectAllFieldTypes($fields, &$types) {
            foreach ($fields as $f) {
                if (!isset($types[$f['type']])) {
                    $types[$f['type']] = $f;
                }
                if ($f['type'] === 'repeatable' && isset($f['fields'])) {
                    collectAllFieldTypes($f['fields'], $types);
                }
            }
        }
    }
    collectAllFieldTypes($field['fields'], $preloadFieldTypes);

    // Remove 'repeatable' as it's this field itself
    unset($preloadFieldTypes['repeatable']);

@endphp

<label>{!! $field['label'] !!}</label>
<div>
    <div class="{{ !empty($field['child']) ? 'container-repeatable-elements' : 'container-repeatable-elements-root' }}"
         data-fields-by-type="{{ json_encode($field['fields_by_type'] ?? config('backpack-repeatable.fields_by_type', [])) }}"
         @if($useLazyLoad)
             data-lazy-load="true"
             data-field-name="{{ $field['name'] }}"
             data-field-config="{{ json_encode($field['fields']) }}"
             data-field-values="{{ json_encode(array_values($field['value'] ?? old($field['name']) ?? [])) }}"
         @endif
    >
        <div class="controls">
            <button type="button" class="close delete-element-gpt">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>

        @if($useLazyLoad)
            {{-- Lazy load placeholder --}}
            <div class="lazy-load-placeholder" style="padding: 20px; text-align: center; background: #f8f9fa; border-radius: 4px; margin: 10px 0;">
                <div class="spinner-border spinner-border-sm text-primary" role="status">
                    <span class="sr-only">Завантаження...</span>
                </div>
                <span style="margin-left: 10px;">Завантаження {{ $totalElements }} елементів...</span>
                <div class="progress mt-2" style="height: 4px;">
                    <div class="progress-bar" role="progressbar" style="width: 0%"></div>
                </div>
            </div>
        @else
            {{-- Normal render for small datasets --}}
            @if (old($field['name']))
                @foreach (old($field['name']) as $key => $repeatableElement)
                    @include('uiarts.backpack-repeatable::fields.repeatable_element', [
                        'repeatable_fields' => $field['fields'],
                        'prefix' => $field['name'] . '[' . $key . ']',
                        'field_value' => old($field['name'])[$key]
                    ])
                @endforeach
            @elseif (isset($field['value']) && $field['value'])
                @foreach ($field['value'] as $key => $repeatableElement)
                    @include('uiarts.backpack-repeatable::fields.repeatable_element', [
                        'repeatable_fields' => $field['fields'],
                        'prefix' => $field['name'] . '[' . $key . ']',
                        'field_value' => $field['value'][$key]
                    ])
                @endforeach
            @elseif (isset($field['fields']) && is_array($field['fields']))
                @include('uiarts.backpack-repeatable::fields.repeatable_element', [
                        'repeatable_fields' => $field['fields'],
                        'prefix' => $field['name'] . '[' . 0 . ']',
                    ])
            @endif
        @endif
    </div>
    <button type="button" class="btn btn-sm btn-primary add-repeatable-element" data-repeatable-fields="{{ json_encode($field['fields']) }}" data-field-name="{{ $field['name'] }}">Додати елемент</button>
    <template data-repeatable-new-row>
        @include('uiarts.backpack-repeatable::fields.repeatable_element', [
            'repeatable_fields' => $field['fields'],
            'prefix' => $field['name'] . '[__REPEATABLE_NEW_INDEX__]',
            'field_value' => null,
        ])
    </template>
    @if (isset($field['hint']))
        <p class="help-block">{!! $field['hint'] !!}</p>
    @endif
</div>

@include('crud::fields.inc.wrapper_end')

{{--
    SERVER-SIDE PRELOADING OF FIELD SCRIPTS
    This renders each field type once in a hidden container so their init scripts are loaded.
    This is necessary because AJAX-loaded fields don't include the script registration.
--}}
<div id="bp-field-scripts-preloader" style="display:none !important; visibility:hidden !important; position:absolute !important; left:-9999px !important; height:0 !important; overflow:hidden !important;">
    @foreach($preloadFieldTypes as $fieldType => $fieldConfig)
        @php
            $preloadField = [
                'name' => '__preload_' . $fieldType . '__',
                'label' => $fieldConfig['label'] ?? ucfirst(str_replace('_', ' ', $fieldType)),
                'type' => $fieldType,
                'value' => '',
                'options' => $fieldConfig['options'] ?? ['_placeholder' => 'placeholder'],
                'attributes' => $fieldConfig['attributes'] ?? [],
                'allows_null' => $fieldConfig['allows_null'] ?? true,
                'wrapper' => ['class' => 'form-group col-sm-12 d-none'],
                'columns' => $fieldConfig['columns'] ?? ['col1' => 'Column 1'],
                'fields' => $fieldConfig['fields'] ?? [],
                'hint' => $fieldConfig['hint'] ?? null,
            ];
        @endphp
        @include(\Uiarts\BackpackRepeatable\FieldView::resolve($fieldType, $fieldConfig['view_namespace'] ?? null), ['field' => $preloadField])
    @endforeach
</div>

@push('crud_fields_styles')
    <style>
        .container-repeatable-elements .form-group,
        .container-repeatable-elements-root .form-group {
            margin-bottom: 1em;
        }
        .close {
            color: #161c2d;
            float: right;
            font-size: 1.5rem;
            font-weight: 700;
            line-height: 1;
            opacity: .5;
            text-shadow: 0 1px 0 #fff;
        }
        button.close {
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
            background-color: transparent;
            border: 0;
            padding: 0;
        }
        .repeatable-element-gpt.is-loading {
            opacity: 0.6;
            pointer-events: none;
        }
        .repeatable-element-gpt .field-loading {
            min-height: 60px;
            background: #f5f5f5;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 4px;
            margin-bottom: 1em;
        }
        .repeatable-element-gpt {
            opacity: 0;
            animation: fadeInElement 0.2s ease forwards;
        }
        @keyframes fadeInElement {
            to { opacity: 1; }
        }
    </style>
@endpush

@if ($crud->fieldTypeNotLoaded($field))
    @php
        $crud->markFieldTypeAsLoaded($field);
    @endphp
    @push('crud_fields_scripts')

        <script>
            window.BackpackRepeatableConfig = {
                debug: @json((bool) config('app.debug')),
                fieldUrl: @json(route('backpack-repeatable.field', ['type' => '__TYPE__'])),
                fieldsByTypes: @json(config('backpack-repeatable.fields_by_type', []))
            };
        </script>
        <script src="{{ asset('vendor/uiarts/backpack-repeatable/repeatable.js') }}"></script>
    @endpush
@endif
