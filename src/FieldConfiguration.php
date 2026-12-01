<?php
namespace Uiarts\BackpackRepeatable;

class FieldConfiguration
{
    public static function normalize(array $field): array
    {
        $field['label'] = $field['label'] ?? ucfirst(str_replace('_', ' ', $field['name']));
        if (($field['type'] ?? null) === 'tinymce') {
            $field['options'] = array_replace(config('backpack-repeatable.tinymce_options', []), $field['options'] ?? []);
        }
        if (isset($field['fields']) && is_array($field['fields'])) {
            $field['fields'] = array_map([self::class, 'normalize'], $field['fields']);
        }
        return $field;
    }
}
