<?php
namespace Uiarts\BackpackRepeatable;

class FieldConfiguration
{
    public static function normalize(array $field): array
    {
        $field['label'] = $field['label'] ?? ucfirst(str_replace('_', ' ', $field['name']));
        if (!empty($field['content_type_selector'])) {
            $field['options'] = $field['options'] ?? config('backpack-repeatable.content_types', []);
            if (!array_key_exists('default', $field)) {
                $preferred = config('backpack-repeatable.default_content_type');
                $field['default'] = array_key_exists($preferred ?? '', $field['options'])
                    ? $preferred : array_key_first($field['options']);
            }
        }
        if (($field['type'] ?? null) === 'tinymce') {
            $field['options'] = array_replace(config('backpack-repeatable.tinymce_options', []), $field['options'] ?? []);
        }
        if (($field['type'] ?? null) === 'repeatable_gpt' && !array_key_exists('fields_by_type', $field)) {
            $mapping = config('backpack-repeatable.fields_by_type', []);
            if (!$mapping) {
                $defaults = require __DIR__.'/../config/backpack-repeatable.php';
                $mapping = $defaults['fields_by_type'];
            }
            $field['fields_by_type'] = $mapping;
        }
        if (($field['type'] ?? null) === 'repeatable_gpt' && !array_key_exists('fields', $field)) {
            $field['fields'] = config('backpack-repeatable.fields', []);
        }
        if (isset($field['fields']) && is_array($field['fields'])) {
            $available = [];
            foreach ($field['fields'] as $subfield) {
                $type = $subfield['type'] ?? 'text';
                // Nested repeatables use this package's own renderer.
                if (!in_array($type, ['repeatable', 'repeatable_gpt'], true)
                    && !FieldView::resolve($type, $subfield['view_namespace'] ?? null)) {
                    // Keep the block type selector usable without Backpack PRO.
                    if ($type === 'select2_from_array'
                        && FieldView::resolve('select_from_array')) {
                        $subfield['type'] = 'select_from_array';
                    } else {
                        continue;
                    }
                }
                $available[] = self::normalize($subfield);
            }
            $field['fields'] = $available;
        }
        return $field;
    }
}
