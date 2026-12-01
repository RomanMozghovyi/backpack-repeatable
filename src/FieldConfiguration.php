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
        if (($field['type'] ?? null) === 'repeatable_gpt' && isset($field['fields'])) {
            $names = array_column($field['fields'], 'name');
            $mapping = $field['fields_by_type'] ?? config('backpack-repeatable.fields_by_type', []);
            if (!in_array('type', $names, true) && $mapping) {
                $options = [];
                foreach ($mapping as $type => $members) {
                    if (count(array_diff($members, $names)) === 0) {
                        $options[$type] = ucfirst(str_replace('_', ' ', $type));
                    }
                }
                if ($options) {
                    array_unshift($field['fields'], [
                        'name' => 'type',
                        'type' => 'select_from_array',
                        'label' => 'Type',
                        'options' => $options,
                        'default' => array_key_first($options),
                        'allows_null' => false,
                    ]);
                }
            }
        }
        if (isset($field['fields']) && is_array($field['fields'])) {
            $field['fields'] = array_map([self::class, 'normalize'], $field['fields']);
        }
        return $field;
    }
}
