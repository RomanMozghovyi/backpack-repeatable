<!-- repeatable.blade.php -->
@include('crud::fields.inc.wrapper_start')
@php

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
    $useLazyLoad = $totalElements > 5;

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
        @include('crud::fields.' . $fieldType, ['field' => $preloadField])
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
            (function() {
                'use strict';

                // Cache for field templates to avoid repeated AJAX calls
                const fieldTemplateCache = new Map();

                // Batch size for lazy loading
                const BATCH_SIZE = 3;
                const BATCH_DELAY = 50; // ms between batches

                // Debounce utility
                function debounce(func, wait) {
                    let timeout;
                    return function executedFunction(...args) {
                        const later = () => {
                            clearTimeout(timeout);
                            func(...args);
                        };
                        clearTimeout(timeout);
                        timeout = setTimeout(later, wait);
                    };
                }

                // Track initialized elements to prevent double initialization
                const initializedElements = new WeakSet();

                /**
                 * Initialize Backpack fields by calling their data-init-function
                 */
                function initBackpackFields($scope) {
                    $scope.find('[data-init-function]').each(function() {
                        const $el = $(this);
                        const initFunction = $el.data('init-function');

                        // Skip if already initialized
                        if ($el.attr('data-bp-field-initialized') === 'true') {
                            return;
                        }

                        // Mark as initialized
                        $el.attr('data-bp-field-initialized', 'true');

                        // Call the init function if it exists
                        if (initFunction && typeof window[initFunction] === 'function') {
                            try {
                                window[initFunction]($el);
                            } catch (e) {
                                console.warn('Error initializing field with ' + initFunction + ':', e);
                            }
                        } else {
                            console.warn('Init function not found:', initFunction);
                        }
                    });
                }

                function initializeRepeatable(container) {
                    if (initializedElements.has(container)) {
                        return;
                    }
                    initializedElements.add(container);

                    // Use event delegation instead of attaching to each button
                    if (container === document) {
                        setupEventDelegation();
                        // Start lazy loading if needed
                        initializeLazyContainers();
                    }

                    // Initialize fields - but only for new elements
                    const newElements = container.querySelectorAll('.repeatable-element-gpt:not([data-initialized])');
                    if (newElements.length > 0) {
                        initializeFieldsWithJavascript($(newElements));
                        newElements.forEach(el => el.setAttribute('data-initialized', 'true'));
                    }

                    initializeSelectHandlers(container);
                }

                // Single event delegation setup - runs only once
                let delegationSetup = false;
                function setupEventDelegation() {
                    if (delegationSetup) return;
                    delegationSetup = true;

                    document.addEventListener('click', function(event) {
                        const target = event.target;

                        if (target.closest('.delete-element-gpt')) {
                            event.preventDefault();
                            const element = target.closest('.repeatable-element-gpt');
                            if (element) {
                                element.remove();
                            }
                            return;
                        }

                        if (target.closest('.add-repeatable-element')) {
                            event.preventDefault();
                            handleAddParentItem(target.closest('.add-repeatable-element'));
                            return;
                        }

                        if (target.closest('.add-child-repeatable-element')) {
                            event.preventDefault();
                            handleAddChildItem(target.closest('.add-child-repeatable-element'));
                            return;
                        }
                    }, { passive: false });
                }

                function initializeSelectHandlers(container) {
                    const selects = container.querySelectorAll('.repeatable-element-gpt select:not([data-handler-attached])');

                    selects.forEach(function(item) {
                        item.setAttribute('data-handler-attached', 'true');
                        const sel = $(item);
                        const dataHide = sel.attr('data-hide');

                        if (dataHide) {
                            try {
                                const jsonObject = JSON.parse(dataHide);
                                const jsonKey = Object.keys(jsonObject)[0];
                                const jsonValue = Object.values(jsonObject)[0];

                                sel.on('change', function() {
                                    const parentEl = $(this).closest('.repeatable-element-gpt').find('input');

                                    parentEl.each(function() {
                                        if ($(this).attr('data-hide') === jsonValue) {
                                            $(this).closest('.form-group').toggle(jsonKey === sel.val());
                                        }
                                    });
                                });

                                sel.trigger('change');
                            } catch (e) {
                                console.warn('Invalid JSON in data-hide attribute:', dataHide);
                            }
                        }
                    });

                    afterScriptStart();
                }

                // =====================================================
                // LAZY LOADING FUNCTIONS
                // =====================================================

                async function initializeLazyContainers() {
                    const lazyContainers = document.querySelectorAll('[data-lazy-load="true"]');

                    for (const container of lazyContainers) {
                        await loadContainerLazily(container);
                    }
                }

                async function loadContainerLazily(container) {
                    const fieldName = container.getAttribute('data-field-name');
                    const fieldConfig = JSON.parse(container.getAttribute('data-field-config'));
                    const fieldValues = JSON.parse(container.getAttribute('data-field-values'));
                    const placeholder = container.querySelector('.lazy-load-placeholder');
                    const progressBar = placeholder?.querySelector('.progress-bar');

                    const totalItems = fieldValues.length;
                    let loadedItems = 0;

                    // Pre-fetch all unique field types to cache templates
                    const uniqueTypes = new Set();
                    function collectTypes(fields) {
                        fields.forEach(f => {
                            uniqueTypes.add(f.type);
                            if (f.type === 'repeatable' && f.fields) {
                                collectTypes(f.fields);
                            }
                        });
                    }
                    collectTypes(fieldConfig);

                    // Prefetch templates in parallel
                    await Promise.all([...uniqueTypes].map(type => prefetchFieldTemplate(type, fieldConfig)));

                    // Process items in batches
                    for (let i = 0; i < fieldValues.length; i += BATCH_SIZE) {
                        const batch = fieldValues.slice(i, Math.min(i + BATCH_SIZE, fieldValues.length));

                        const batchPromises = batch.map((values, batchIndex) => {
                            const index = i + batchIndex;
                            return createElementWithValues(fieldConfig, fieldName + '[' + index + ']', values);
                        });

                        const elements = await Promise.all(batchPromises);

                        // Insert elements into DOM FIRST
                        elements.forEach(el => {
                            if (placeholder) {
                                container.insertBefore(el, placeholder);
                            } else {
                                container.appendChild(el);
                            }
                            el.setAttribute('data-initialized', 'true');
                        });

                        // THEN initialize Backpack fields - scripts are already loaded server-side!
                        elements.forEach(el => {
                            initBackpackFields($(el));
                            initializeSelectHandlers(el);
                        });

                        loadedItems += batch.length;
                        if (progressBar) {
                            progressBar.style.width = Math.round((loadedItems / totalItems) * 100) + '%';
                        }

                        if (i + BATCH_SIZE < fieldValues.length) {
                            await new Promise(resolve => setTimeout(resolve, BATCH_DELAY));
                        }
                    }

                    if (placeholder) {
                        placeholder.remove();
                    }

                    container.removeAttribute('data-lazy-load');
                    container.removeAttribute('data-field-values');

                    afterScriptStart();
                }

                async function prefetchFieldTemplate(type, fieldConfig) {
                    let sampleField = null;
                    function findField(fields) {
                        for (const f of fields) {
                            if (f.type === type) {
                                sampleField = f;
                                return true;
                            }
                            if (f.type === 'repeatable' && f.fields && findField(f.fields)) {
                                return true;
                            }
                        }
                        return false;
                    }
                    findField(fieldConfig);

                    if (sampleField && type !== 'repeatable') {
                        await makeAjaxAsync('__FIELD_NAME__', { ...sampleField, label: '__FIELD_LABEL__' });
                    }
                }

                async function createElementWithValues(fieldConfig, baseName, values) {
                    const newElement = document.createElement('div');
                    newElement.classList.add('repeatable-element-gpt', 'col-md-12', 'well', 'repeatable-element', 'row', 'm-1', 'p-2');
                    newElement.innerHTML = `
                        <div class="controls">
                            <button type="button" class="close delete-element-gpt">
                                <span aria-hidden="true">&times;</span>
                            </button>
                            <button type="button" class="close move-element-up">
                                <svg viewBox="0 0 64 80"><path d="M46.8,36.7c-4.3-4.3-8.7-8.7-13-13c-1-1-2.6-1-3.5,0c-4.3,4.3-8.7,8.7-13,13c-2.3,2.3,1.3,5.8,3.5,3.5c4.3-4.3,8.7-8.7,13-13c-1.2,0-2.4,0-3.5,0c4.3,4.3,8.7,8.7,13,13C45.5,42.5,49,39,46.8,36.7L46.8,36.7z"/></svg>
                            </button>
                            <button type="button" class="close move-element-down">
                                <svg viewBox="0 0 64 80"><path d="M17.2,30.3c4.3,4.3,8.7,8.7,13,13c1,1,2.6,1,3.5,0c4.3-4.3,8.7-8.7,13-13c2.3-2.3-1.3-5.8-3.5-3.5c-4.3,4.3-8.7,8.7-13,13c1.2,0,2.4,0,3.5,0c-4.3-4.3-8.7-8.7-13-13C18.5,24.5,15,28,17.2,30.3L17.2,30.3z"/></svg>
                            </button>
                        </div>
                    `;

                    const fieldPromises = fieldConfig.map(field => {
                        const fieldWithValue = {
                            ...field,
                            value: values[field.name] ?? field.default ?? '',
                            default: values[field.name] ?? field.default ?? ''
                        };
                        return createFieldHtmlAsync(fieldWithValue, baseName, null);
                    });

                    const fieldHtmls = await Promise.all(fieldPromises);
                    fieldHtmls.forEach(html => {
                        newElement.insertAdjacentHTML('beforeend', html);
                    });

                    return newElement;
                }

                // =====================================================
                // ADD ELEMENT HANDLERS
                // =====================================================

                async function handleAddParentItem(button) {
                    const container = button.previousElementSibling;
                    const fields = JSON.parse(button.getAttribute('data-repeatable-fields'));
                    const fieldName = button.getAttribute('data-field-name');
                    const lastIndex = getNextIndex(container);

                    const newElement = createRepeatableElement();
                    container.appendChild(newElement);

                    // Load fields asynchronously
                    await loadFieldsAsync(fields, fieldName + '[' + lastIndex + ']', newElement, container);

                    newElement.classList.remove('is-loading');
                    newElement.setAttribute('data-initialized', 'true');

                    // Initialize Backpack fields - scripts are already loaded server-side!
                    initBackpackFields($(newElement));
                    initializeSelectHandlers(newElement);
                    afterScriptStart();
                }

                async function handleAddChildItem(button) {
                    const container = button.parentElement;
                    const fields = JSON.parse(button.getAttribute('data-repeatable-fields'));
                    const fieldName = button.getAttribute('data-field-name');
                    const lastIndex = getNextChildIndex(container);

                    const newElement = createRepeatableElement();
                    container.insertBefore(newElement, button);

                    await loadFieldsAsync(fields, fieldName + '[' + lastIndex + ']', newElement, container);

                    newElement.classList.remove('is-loading');
                    newElement.setAttribute('data-initialized', 'true');

                    initBackpackFields($(newElement));
                    initializeSelectHandlers(newElement);
                }

                function createRepeatableElement() {
                    const newElement = document.createElement('div');
                    newElement.classList.add('repeatable-element-gpt', 'col-md-12', 'well', 'repeatable-element', 'row', 'm-1', 'p-2', 'is-loading');
                    newElement.innerHTML = `
                        <div class="controls">
                            <button type="button" class="close delete-element-gpt">
                                <span aria-hidden="true">&times;</span>
                            </button>
                            <button type="button" class="close move-element-up">
                                <svg viewBox="0 0 64 80"><path d="M46.8,36.7c-4.3-4.3-8.7-8.7-13-13c-1-1-2.6-1-3.5,0c-4.3,4.3-8.7,8.7-13,13c-2.3,2.3,1.3,5.8,3.5,3.5c4.3-4.3,8.7-8.7,13-13c-1.2,0-2.4,0-3.5,0c4.3,4.3,8.7,8.7,13,13C45.5,42.5,49,39,46.8,36.7L46.8,36.7z"/></svg>
                            </button>
                            <button type="button" class="close move-element-down">
                                <svg viewBox="0 0 64 80"><path d="M17.2,30.3c4.3,4.3,8.7,8.7,13,13c1,1,2.6,1,3.5,0c4.3-4.3,8.7-8.7,13-13c2.3-2.3-1.3-5.8-3.5-3.5c-4.3,4.3-8.7,8.7-13,13c1.2,0,2.4,0,3.5,0c-4.3-4.3-8.7-8.7-13-13C18.5,24.5,15,28,17.2,30.3L17.2,30.3z"/></svg>
                            </button>
                        </div>
                    `;
                    return newElement;
                }

                // =====================================================
                // ASYNC FIELD LOADING
                // =====================================================

                async function loadFieldsAsync(fields, baseName, targetElement, container) {
                    const promises = fields.map(field => createFieldHtmlAsync(field, baseName, container));
                    const results = await Promise.all(promises);

                    results.forEach(html => {
                        targetElement.insertAdjacentHTML('beforeend', html);
                    });
                }

                async function createFieldHtmlAsync(field, baseName, container = false) {
                    const fieldName = baseName + '[' + field.name + ']';

                    if (field.type === 'repeatable') {
                        let lastIndex = 0;
                        if (container) {
                            const fieldContainer = container.querySelector('.field-' + field.name);
                            if (fieldContainer) {
                                lastIndex = fieldContainer.querySelectorAll('.repeatable-element-gpt').length;
                            }
                        }

                        let nestedContent = '';
                        if (Array.isArray(field.value) && field.value.length > 0) {
                            const nestedPromises = field.value.map((nestedValues, nestedIndex) => {
                                return createNestedRepeatableContent(field.fields, fieldName + '[' + nestedIndex + ']', nestedValues);
                            });
                            const nestedResults = await Promise.all(nestedPromises);
                            nestedContent = nestedResults.join('');
                        } else {
                            nestedContent = `
                                <div class="repeatable-element-gpt col-md-12 well repeatable-element row m-1 p-2">
                                    <div class="controls">
                                        <button type="button" class="close delete-element-gpt">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                        <button type="button" class="close move-element-up">
                                            <svg viewBox="0 0 64 80"><path d="M46.8,36.7c-4.3-4.3-8.7-8.7-13-13c-1-1-2.6-1-3.5,0c-4.3,4.3-8.7,8.7-13,13c-2.3,2.3,1.3,5.8,3.5,3.5c4.3-4.3,8.7-8.7,13-13c-1.2,0-2.4,0-3.5,0c4.3,4.3,8.7,8.7,13,13C45.5,42.5,49,39,46.8,36.7L46.8,36.7z"/></svg>
                                        </button>
                                        <button type="button" class="close move-element-down">
                                            <svg viewBox="0 0 64 80"><path d="M17.2,30.3c4.3,4.3,8.7,8.7,13,13c1,1,2.6,1,3.5,0c4.3-4.3,8.7-8.7,13-13c2.3-2.3-1.3-5.8-3.5-3.5c-4.3,4.3-8.7,8.7-13,13c1.2,0,2.4,0,3.5,0c-4.3-4.3-8.7-8.7-13-13C18.5,24.5,15,28,17.2,30.3L17.2,30.3z"/></svg>
                                        </button>
                                    </div>
                                    ${await createRepeatableFieldsAsync(field.fields, fieldName + '[0]')}
                                </div>
                            `;
                        }

                        return `
                            <div class="form-group col-sm-12 fields field-${field.name}">
                                <label>${field.label}</label>
                                <div class="container-repeatable-elements">
                                    ${nestedContent}
                                </div>
                                <button type="button" class="btn btn-sm btn-primary add-child-repeatable-element" data-repeatable-fields='${JSON.stringify(field.fields)}' data-field-name="${fieldName}" data-parent-name="${baseName}" data-parent-index="${field.index || 0}">Додати елемент</button>
                            </div>
                        `;
                    }

                    return await makeAjaxAsync(fieldName, field);
                }

                async function createNestedRepeatableContent(fields, baseName, values) {
                    const fieldPromises = fields.map(f => {
                        const fieldWithValue = {
                            ...f,
                            value: values[f.name] ?? f.default ?? '',
                            default: values[f.name] ?? f.default ?? ''
                        };
                        return createFieldHtmlAsync(fieldWithValue, baseName, null);
                    });

                    const fieldHtmls = await Promise.all(fieldPromises);

                    return `
                        <div class="repeatable-element-gpt col-md-12 well repeatable-element row m-1 p-2">
                            <div class="controls">
                                <button type="button" class="close delete-element-gpt">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                                <button type="button" class="close move-element-up">
                                    <svg viewBox="0 0 64 80"><path d="M46.8,36.7c-4.3-4.3-8.7-8.7-13-13c-1-1-2.6-1-3.5,0c-4.3,4.3-8.7,8.7-13,13c-2.3,2.3,1.3,5.8,3.5,3.5c4.3-4.3,8.7-8.7,13-13c-1.2,0-2.4,0-3.5,0c4.3,4.3,8.7,8.7,13,13C45.5,42.5,49,39,46.8,36.7L46.8,36.7z"/></svg>
                                </button>
                                <button type="button" class="close move-element-down">
                                    <svg viewBox="0 0 64 80"><path d="M17.2,30.3c4.3,4.3,8.7,8.7,13,13c1,1,2.6,1,3.5,0c4.3-4.3,8.7-8.7,13-13c2.3-2.3-1.3-5.8-3.5-3.5c-4.3,4.3-8.7,8.7-13,13c1.2,0,2.4,0,3.5,0c-4.3-4.3-8.7-8.7-13-13C18.5,24.5,15,28,17.2,30.3L17.2,30.3z"/></svg>
                                </button>
                            </div>
                            ${fieldHtmls.join('')}
                        </div>
                    `;
                }

                async function createRepeatableFieldsAsync(fields, prefix) {
                    const promises = fields.map(field => createFieldHtmlAsync({ ...field }, prefix));
                    const results = await Promise.all(promises);
                    return results.join('');
                }

                // Async AJAX with caching
                async function makeAjaxAsync(fieldName, field) {
                    const cacheKey = `${field.type}_${JSON.stringify(field.options || {})}_${JSON.stringify(field.attributes || {})}_${JSON.stringify(field.wrapper || {})}`;

                    let template = fieldTemplateCache.get(cacheKey);

                    if (!template) {
                        try {
                            const response = await $.ajax({
                                url: `/management/field/${field.type}`,
                                method: 'GET',
                                data: {
                                    field: {
                                        name: '__FIELD_NAME__',
                                        label: '__FIELD_LABEL__',
                                        value: '',
                                        options: field.options || {},
                                        attributes: field.attributes || {},
                                        allows_null: field.allows_null || false,
                                        wrapper: field.wrapper || false,
                                        default: null,
                                    }
                                }
                            });
                            template = response.html;
                            fieldTemplateCache.set(cacheKey, template);
                        } catch (error) {
                            console.error('Error loading field HTML:', error);
                            return `<div class="form-group col-sm-12"><p class="text-danger">Error loading field</p></div>`;
                        }
                    }

                    // Replace all occurrences of placeholders (case-insensitive for label)
                    let result = template
                        .replace(/__FIELD_NAME__/g, fieldName)
                        .replace(/__FIELD_LABEL__/gi, field.label || '')
                        .replace(/__field_label__/g, field.label || '');

                    const value = field.value ?? field.default ?? '';
                    if (value !== '') {
                        const escapedValue = escapeHtml(String(value));

                        result = result.replace(/value=""/g, `value="${escapedValue}"`);
                        result = result.replace(/(<textarea[^>]*>)(<\/textarea>)/g, `$1${escapedValue}$2`);

                        if (field.type === 'select' || field.type === 'select2' || field.type === 'select_from_array' || field.type === 'select2_from_array') {
                            result = result.replace(/ selected="selected"/g, '');
                            result = result.replace(/ selected/g, '');
                            const valueRegex = new RegExp(`value="${escapedValue}"`, 'g');
                            result = result.replace(valueRegex, `value="${escapedValue}" selected`);
                        }

                        if (field.type === 'checkbox' && (value === true || value === 1 || value === '1' || value === 'on')) {
                            result = result.replace(/type="checkbox"/, 'type="checkbox" checked');
                        }
                    }

                    return result;
                }

                function escapeHtml(text) {
                    if (typeof text !== 'string') return String(text);
                    const div = document.createElement('div');
                    div.textContent = text;
                    return div.innerHTML;
                }

                // =====================================================
                // HELPER FUNCTIONS
                // =====================================================

                function getNextIndex(container) {
                    let lastIndex = -1;
                    const elements = container.querySelectorAll(':scope > .repeatable-element-gpt');

                    elements.forEach(function(element) {
                        const nameInput = element.querySelector('[name]');
                        if (!nameInput) return;

                        const nameAttr = nameInput.getAttribute('name');
                        const matches = nameAttr.match(/\[(\d+)\]/g);

                        if (matches) {
                            matches.forEach(function(match) {
                                const index = parseInt(match.match(/\d+/)[0]);
                                if (index > lastIndex) {
                                    lastIndex = index;
                                }
                            });
                        }
                    });

                    return lastIndex === -1 ? 0 : lastIndex + 1;
                }

                function getNextChildIndex(container) {
                    return container.querySelectorAll('.repeatable-element-gpt').length;
                }

                const afterScriptStart = debounce(function() {
                    const fieldsByTypes = @json(\App\Helpers\AdminHelper::getFieldsByType());
                    const selects = $('select[data-repeatable-input-name="type"]:not([data-type-handler])');

                    selects.each(function() {
                        const sel = $(this);
                        sel.attr('data-type-handler', 'true');

                        sel.on('change', function() {
                            const parentEl = $(this).parent().closest('.repeatable-element-gpt');
                            parentEl.find('.fields').hide();

                            const selectedType = this.value;
                            if (fieldsByTypes[selectedType]) {
                                $.each(fieldsByTypes[selectedType], function(index, value) {
                                    parentEl.find('.field-' + value).show();
                                });
                            }
                        });

                        const parentEl = sel.parent().closest('.repeatable-element-gpt');
                        parentEl.find('.fields').hide();

                        const selectedVal = sel.find(':selected').val();
                        if (fieldsByTypes[selectedVal]) {
                            $.each(fieldsByTypes[selectedVal], function(index, value) {
                                parentEl.find('.field-' + value).show();
                            });
                        }
                    });
                }, 100);

                // Synchronous versions for initial page load
                function createFieldHtml(field, baseName, container = false) {
                    const fieldName = baseName + '[' + field.name + ']';

                    if (field.type === 'repeatable') {
                        let lastIndex = 0;
                        if (container) {
                            const fieldContainer = container.querySelector('.field-' + field.name);
                            if (fieldContainer) {
                                lastIndex = fieldContainer.querySelectorAll('.repeatable-element-gpt').length;
                            }
                        }

                        return `
                            <div class="form-group col-sm-12 fields field-${field.name}">
                                <label>${field.label}</label>
                                <div class="container-repeatable-elements">
                                    <div class="repeatable-element-gpt col-md-12 well repeatable-element row m-1 p-2">
                                        <div class="controls">
                                            <button type="button" class="close delete-element-gpt">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                            <button type="button" class="close move-element-up">
                                                <svg viewBox="0 0 64 80"><path d="M46.8,36.7c-4.3-4.3-8.7-8.7-13-13c-1-1-2.6-1-3.5,0c-4.3,4.3-8.7,8.7-13,13c-2.3,2.3,1.3,5.8,3.5,3.5c4.3-4.3,8.7-8.7,13-13c-1.2,0-2.4,0-3.5,0c4.3,4.3,8.7,8.7,13,13C45.5,42.5,49,39,46.8,36.7L46.8,36.7z"/></svg>
                                            </button>
                                            <button type="button" class="close move-element-down">
                                                <svg viewBox="0 0 64 80"><path d="M17.2,30.3c4.3,4.3,8.7,8.7,13,13c1,1,2.6,1,3.5,0c4.3-4.3,8.7-8.7,13-13c2.3-2.3-1.3-5.8-3.5-3.5c-4.3,4.3-8.7,8.7-13,13c1.2,0,2.4,0,3.5,0c-4.3-4.3-8.7-8.7-13-13C18.5,24.5,15,28,17.2,30.3L17.2,30.3z"/></svg>
                                            </button>
                                        </div>
                                        ${createRepeatableFields(field.fields, fieldName + '[' + lastIndex + ']')}
                                    </div>
                                </div>
                                <button type="button" class="btn btn-sm btn-primary add-child-repeatable-element" data-repeatable-fields='${JSON.stringify(field.fields)}' data-field-name="${fieldName}" data-parent-name="${baseName}" data-parent-index="${field.index || 0}">Додати елемент</button>
                            </div>
                        `;
                    }

                    return makeAjaxSync(fieldName, field);
                }

                function makeAjaxSync(fieldName, field) {
                    let result = '';
                    $.ajax({
                        url: `/management/field/${field.type}`,
                        method: 'GET',
                        async: false,
                        data: {
                            field: {
                                name: fieldName,
                                label: field.label,
                                value: field.value || '',
                                options: field.options || {},
                                attributes: field.attributes || {},
                                allows_null: field.allows_null || false,
                                wrapper: field.wrapper || false,
                                default: field.default || null,
                            }
                        },
                        success: function(response) {
                            result = response.html;
                        },
                        error: function() {
                            console.error('Error loading field HTML');
                        }
                    });
                    return result;
                }

                function createRepeatableFields(fields, prefix) {
                    return fields.map(function(field) {
                        return createFieldHtml({ ...field }, prefix);
                    }).join('');
                }

                function createRepeatableFieldsByValues(fields, prefix) {
                    return fields.default.map((item, index) => {
                        const newElement = document.createElement('div');
                        newElement.classList.add('repeatable-element-gpt', 'col-md-12', 'well', 'repeatable-element', 'row', 'm-1', 'p-2');
                        newElement.innerHTML = `
                            <div class="controls">
                                <button type="button" class="close delete-element-gpt">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                                <button type="button" class="close move-element-up">
                                    <svg viewBox="0 0 64 80"><path d="M46.8,36.7c-4.3-4.3-8.7-8.7-13-13c-1-1-2.6-1-3.5,0c-4.3,4.3-8.7,8.7-13,13c-2.3,2.3,1.3,5.8,3.5,3.5c4.3-4.3,8.7-8.7,13-13c-1.2,0-2.4,0-3.5,0c4.3,4.3,8.7,8.7,13,13C45.5,42.5,49,39,46.8,36.7L46.8,36.7z"/></svg>
                                </button>
                                <button type="button" class="close move-element-down">
                                    <svg viewBox="0 0 64 80"><path d="M17.2,30.3c4.3,4.3,8.7,8.7,13,13c1,1,2.6,1,3.5,0c4.3-4.3,8.7-8.7,13-13c2.3-2.3-1.3-5.8-3.5-3.5c-4.3,4.3-8.7,8.7-13,13c1.2,0,2.4,0,3.5,0c-4.3-4.3-8.7-8.7-13-13C18.5,24.5,15,28,17.2,30.3L17.2,30.3z"/></svg>
                                </button>
                            </div>
                        `;

                        const fieldHtml = fields.clearfields.map(clearField => {
                            const fieldCopy = { ...clearField };
                            fieldCopy.default = item[fieldCopy.name] ?? '';
                            return createFieldHtml({
                                ...fieldCopy,
                                name: fieldCopy.name,
                            }, prefix + '[' + index + ']');
                        }).join('');

                        newElement.innerHTML += fieldHtml;
                        return newElement.outerHTML;
                    }).join('');
                }

                function initChildFields(field, baseName) {
                    const fieldName = baseName + '[' + field.name + ']';

                    return `
                        <div class="form-group col-sm-12 fields field-${field.name}">
                            <label>${field.label}</label>
                            <div class="container-repeatable-elements">
                                ${createRepeatableFieldsByValues(field, fieldName)}
                            </div>
                            <button type="button" class="btn btn-sm btn-primary add-child-repeatable-element" data-repeatable-fields='${JSON.stringify(field.clearfields)}' data-field-name="${field.name}" data-parent-name="${baseName}" data-parent-index="${field.index || 0}">Додати елемент</button>
                        </div>
                    `;
                }

                // Initialize on DOM ready
                document.addEventListener('DOMContentLoaded', function() {
                    initializeRepeatable(document);
                }, { once: true });

                document.addEventListener('click', function (e) {
                    const upBtn = e.target.closest('.move-element-up');
                    const downBtn = e.target.closest('.move-element-down');

                    if (!upBtn && !downBtn) return;

                    const element = e.target.closest('.repeatable-element-gpt');
                    if (!element) return;

                    const container = element.parentNode;
                    if (!container) return;

                    if (upBtn) {
                        const prev = element.previousElementSibling;

                        if (prev && prev.classList.contains('repeatable-element-gpt')) {
                            destroyEditors(element);
                            destroyEditors(prev);
                            container.insertBefore(element, prev);
                            reinitEditors(element);
                            reinitEditors(prev);
                        }
                    }

                    if (downBtn) {
                        const next = element.nextElementSibling;

                        if (next && next.classList.contains('repeatable-element-gpt')) {
                            destroyEditors(element);
                            destroyEditors(next);
                            container.insertBefore(next, element);
                            reinitEditors(element);
                            reinitEditors(next);
                        }
                    }

                    updateButtonsState(container);
                });

                function updateButtonsState(container) {
                    const elements = container.querySelectorAll('.repeatable-element-gpt');

                    elements.forEach((el, index) => {
                        const upBtn = el.querySelector('.move-element-up');
                        const downBtn = el.querySelector('.move-element-down');

                        if (upBtn) {
                            upBtn.disabled = index === 0;
                        }

                        if (downBtn) {
                            downBtn.disabled = index === elements.length - 1;
                        }
                    });
                }

                function destroyEditors(element) {
                    // TinyMCE
                    element.querySelectorAll('textarea.tinymce, textarea[data-init-function*="tinymce"]').forEach(el => {
                        const editor = tinymce?.get(el.id);
                        if (editor) {
                            el.value = editor.getContent(); // save content back
                            editor.remove();
                        }
                    });

                    // Summernote
                    $(element).find('.summernote, [data-init-function*="summernote"]').each(function() {
                        if ($(this).hasClass('summernote-initialized') || $(this).next('.note-editor').length) {
                            $(this).summernote('destroy');
                        }
                    });

                    // CKEditor (if used)
                    element.querySelectorAll('[data-init-function*="ckeditor"]').forEach(el => {
                        const instance = CKEDITOR?.instances[el.id];
                        if (instance) {
                            el.value = instance.getData();
                            instance.destroy();
                        }
                    });
                }

                function reinitEditors(element) {
                    // Re-trigger Backpack's init functions for editor fields
                    $(element).find('[data-init-function]').each(function() {
                        const $el = $(this);
                        const initFunction = $el.data('init-function');

                        // Only reinit editor-type fields
                        const editorInits = ['bpFieldInitTinymceElement', 'bpFieldInitSummernoteElement',
                                            'bpFieldInitCkeditorElement', 'bpFieldInitEasyMdeElement'];

                        if (editorInits.includes(initFunction) || initFunction?.toLowerCase().includes('editor')
                            || initFunction?.toLowerCase().includes('mce') || initFunction?.toLowerCase().includes('summernote')) {

                            // Remove initialized flag so it can reinit
                            $el.removeAttr('data-bp-field-initialized');

                            if (typeof window[initFunction] === 'function') {
                                try {
                                    window[initFunction]($el);
                                } catch (e) {
                                    console.warn('Error reinitializing ' + initFunction + ':', e);
                                }
                            }
                        }
                    });
                }

                document.querySelectorAll('.container-repeatable-elements-root')
                    .forEach(updateButtonsState);

            })();
        </script>
    @endpush
@endif
