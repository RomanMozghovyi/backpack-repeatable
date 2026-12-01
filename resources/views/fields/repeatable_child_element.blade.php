<!-- repeatable_element.blade.php -->
<div class="repeatable-child-group {{$field['wrapper']['class'] ?? 'form-group col-md-12 fields field-'.$field['name']}}">
    <label> {{ $field['label'] }}</label>
        @php
            $repeatable_index = 0;
            $result = [];
            $fields = $field['fields'] ?? [];
            $values = $field['value'] ?? null;
        @endphp

        @if(is_null($field['value']))
            @php
                $group = [];
                foreach ($field['fields'] as $f) {
                    $fieldCopy = $f;
                    $fieldCopy['default'] = $f['default'] ?? null;
                    $group[] = $fieldCopy;
                }
                $result[] = $group;
            @endphp
        @else
            @php
                if(!is_array($values)){
                    $values = json_decode($values,true);
                }
                foreach ($values as $index => $itemValues) {
                    foreach ($fields as $f) {
                        $fieldCopy = $f;
                        $fieldCopy['default'] = $itemValues[$f['name']] ?? ($f['default'] ?? null);
                        $group[] = $fieldCopy;
                    }
                    $result[] = $group;
                    unset($group);
                }
            @endphp
        @endif

    @foreach ($result as $key => $value)
        <div class="repeatable-element-gpt col-md-12 well repeatable-element row m-1 p-2">
            <div class="controls">
                <button type="button" class="close delete-element-gpt"><span aria-hidden="true">×</span></button>
                <button type="button" class="close move-element-up">
                    <svg viewBox="0 0 64 80"><path d="M46.8,36.7c-4.3-4.3-8.7-8.7-13-13c-1-1-2.6-1-3.5,0c-4.3,4.3-8.7,8.7-13,13c-2.3,2.3,1.3,5.8,3.5,3.5c4.3-4.3,8.7-8.7,13-13c-1.2,0-2.4,0-3.5,0c4.3,4.3,8.7,8.7,13,13C45.5,42.5,49,39,46.8,36.7L46.8,36.7z"/></svg>
                </button>
                <button type="button" class="close move-element-down">
                    <svg viewBox="0 0 64 80"><path d="M17.2,30.3c4.3,4.3,8.7,8.7,13,13c1,1,2.6,1,3.5,0c4.3-4.3,8.7-8.7,13-13c2.3-2.3-1.3-5.8-3.5-3.5c-4.3,4.3-8.7,8.7-13,13c1.2,0,2.4,0,3.5,0c-4.3-4.3-8.7-8.7-13-13C18.5,24.5,15,28,17.2,30.3L17.2,30.3z"/></svg>
                </button>
            </div>
            @foreach ($value as $subfield)
                @php
                    $realname = $subfield['name'];
                    $subfield['label'] = $subfield['label'] ?? ucfirst(str_replace('_', ' ', $realname));
                    $subfield['name'] = $field['name'] . '['. $key .'][' . $realname . ']';
                    $subfield['value'] = $subfield['default'] ?? null;
                @endphp

                <div class="repeatable-subfield" data-repeatable-field="{{ $realname }}" style="display:contents">
        @if ($subfield['type'] === 'repeatable')
                    @php
                        $subfield['child'] = true;
                    @endphp
                    @include('uiarts.backpack-repeatable::fields.repeatable_child_element', [
                        'field' => $subfield,
                        'field_value' => $subfield['value'],
                    ])
                @else
                    @include(\Uiarts\BackpackRepeatable\FieldView::resolve($subfield['type'], $subfield['view_namespace'] ?? null), [
                        'field' => $subfield,
                        'field_value' => $subfield['value']
                    ])
                @endif
                </div>

            @endforeach
        </div>
    @endforeach
    <button type="button" class="btn btn-sm btn-primary add-child-repeatable-element" data-repeatable-fields="{{ json_encode($field['fields']) }}" data-field-name="{{ $field['name'] }}">Додати елемент</button>
    @php
        $childPlaceholder = '__REPEATABLE_CHILD_' . md5($field['name']) . '__';
    @endphp
    <template data-repeatable-child-row data-index-placeholder="{{ $childPlaceholder }}">
        @include('uiarts.backpack-repeatable::fields.repeatable_element', [
            'repeatable_fields' => $field['fields'],
            'prefix' => $field['name'] . '[' . $childPlaceholder . ']',
            'field_value' => null,
        ])
    </template>
</div>

