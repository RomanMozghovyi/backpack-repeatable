<?php
namespace Uiarts\BackpackRepeatable\Http\Controllers;

use Backpack\CRUD\app\Library\CrudPanel\CrudPanel;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\View;
use Uiarts\BackpackRepeatable\Models\FieldRenderModel;

class FieldController extends Controller
{
    public function __invoke(Request $request, string $type)
    {
        if (!in_array($type, config('backpack-repeatable.allowed_fields', []), true)) {
            return response()->json(['html' => '', 'unavailable' => true, 'type' => $type], 404);
        }
        $template = \Uiarts\BackpackRepeatable\FieldView::resolve($type);
        if (!$template) {
            return response()->json(['html' => '', 'unavailable' => true, 'type' => $type], 404);
        }
        $validated = $request->validate(['field' => ['required', 'array'], 'field.name' => ['required', 'string', 'max:1000']]);
        $field = $validated['field'];
        $field['type'] = $type;
        $field = \Uiarts\BackpackRepeatable\FieldConfiguration::normalize($field);
        $field['allows_null'] = filter_var($field['allows_null'] ?? false, FILTER_VALIDATE_BOOLEAN);
        $field['wrapper'] = is_array($field['wrapper'] ?? null) ? $field['wrapper'] : [];
        $crud = new CrudPanel();
        $crud->setModel(FieldRenderModel::class);

        return response()->json(['html' => view($template, ['field' => $field, 'crud' => $crud])->render()]);
    }
}
