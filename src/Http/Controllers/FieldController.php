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
        abort_unless(in_array($type, config('backpack-repeatable.allowed_fields', []), true), 404);
        if (!View::exists("crud::fields.{$type}")) {
            return response()->json(['html' => '', 'skipped' => true]);
        }
        $validated = $request->validate(['field' => ['required', 'array'], 'field.name' => ['required', 'string', 'max:1000']]);
        $field = $validated['field'];
        $field['type'] = $type;
        $field = \Uiarts\BackpackRepeatable\FieldConfiguration::normalize($field);
        $field['allows_null'] = filter_var($field['allows_null'] ?? false, FILTER_VALIDATE_BOOLEAN);
        $field['wrapper'] = is_array($field['wrapper'] ?? null) ? $field['wrapper'] : [];
        $crud = new CrudPanel();
        $crud->setModel(FieldRenderModel::class);

        return response()->json(['html' => view("crud::fields.{$type}", ['field' => $field, 'crud' => $crud])->render()]);
    }
}
