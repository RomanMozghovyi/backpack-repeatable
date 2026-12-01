<?php
namespace Uiarts\BackpackRepeatable;

use Illuminate\Support\Facades\View;

class FieldView
{
    public static function resolve(string $type, ?string $namespace = null): ?string
    {
        if (!preg_match('/^[a-zA-Z0-9_]+$/', $type)) {
            return null;
        }
        $candidates = ['vendor.backpack.crud.fields.'.$type, 'fields.'.$type];
        if ($namespace) {
            array_unshift($candidates, rtrim($namespace, '.').'.'.$type);
        }
        $registry = 'Backpack\\CRUD\\ViewNamespaces';
        if (class_exists($registry) && method_exists($registry, 'getFor')) {
            foreach ((array) $registry::getFor('fields') as $prefix) {
                if (is_string($prefix)) $candidates[] = rtrim($prefix, '.').'.'.$type;
            }
        }
        $candidates[] = 'crud::fields.'.$type;
        foreach (array_keys(View::getFinder()->getHints()) as $hint) {
            $candidates[] = $hint.'::fields.'.$type;
        }
        $candidates[] = 'uiarts.backpack-repeatable::fields.'.$type;
        foreach (array_unique($candidates) as $view) {
            if (View::exists($view)) return $view;
        }
        return null;
    }
}
