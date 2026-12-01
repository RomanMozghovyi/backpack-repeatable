# Backpack Repeatable

Nested repeatable fields for Backpack 4, 5 and 6. The package requires PHP 7.4+; the installed Laravel and Backpack versions determine their own additional requirements.

## Local installation

Add a Composer path repository pointing to this package, with `options.versions` set to `{"uiarts/backpack-repeatable":"0.1.0"}`, then require `uiarts/backpack-repeatable:^0.1`.
Laravel and Backpack versions must also be compatible with each other; Composer enforces their upstream requirements.

Publish assets after installation and each package update:

```sh
php artisan vendor:publish --tag=backpack-repeatable-assets --force
php artisan vendor:publish --tag=backpack-repeatable-config
```

For all default UI Arts fields and the 26 active block types, omit `fields`:

```php
CRUD::addField([
    'name' => 'content',
    'type' => 'repeatable_gpt',
    'label' => 'Content',
]);
```

An explicit `fields` array replaces the defaults completely, including `fields => []`. Custom fields must declare their own type selector when needed. Default definitions live in `config/content-fields.php` and are published with the config tag.

```php
CRUD::addField([
    'name' => 'blocks',
    'type' => 'repeatable_gpt',
    'label' => 'Blocks',
    'fields_by_type' => [
        'text' => ['title'],
        'list' => ['title', 'items'],
    ],
    'fields' => [
        [
            'name' => 'type',
            'type' => 'select_from_array',
            'label' => 'Block type',
            'options' => ['text' => 'Text', 'list' => 'List'],
            'default' => 'text',
            'allows_null' => false,
        ],
        ['name' => 'title', 'type' => 'text'],
        ['name' => 'items', 'type' => 'repeatable', 'fields' => [
            ['name' => 'text', 'type' => 'textarea'],
        ]],
    ],
    'max_rows' => 20,
]);
```

Use an array cast for the model attribute. Stored row order is preserved; input names are normalized before submit. More than five rows load asynchronously. Saving is blocked while lazy loading is incomplete. Failed field requests retain the current value in a hidden input.

`config/backpack-repeatable.php` controls `lazy_threshold`, `allowed_fields`, and optional `fields_by_type` (a map of block type to visible subfield names for a `type` selector). The default map includes the 31 UI Arts block mappings (26 active types and five legacy types). Override it per field with `fields_by_type`. The application supplies a `select_from_array` or `select2_from_array` subfield named `type` (see above); the package does not generate the selector automatically. The type selector always remains visible. Unknown types show all subfields so existing content stays editable. The package does not depend on application helpers.

AJAX rendering uses the configured Backpack route prefix and admin middleware. Only allowlisted field types are rendered. `select2_from_array`, `browse`, `browse_multiple`, and `tinymce` are included. Their Backpack assets and any file manager integration must be available in the host application. `tinymce_options` supplies editor defaults recursively, including nested repeatables; explicit field options override these defaults. The inherited `/json/links` link-list endpoint must be provided by the host or overridden. Add other custom types explicitly after verifying their assets and initialization. Relationship fields requiring a model or CRUD entity are not supported by the standalone renderer.

## Validation

Run `composer install` and `composer test` inside this package. Integration tests use Orchestra Testbench; verify nested editing, reordering, validation errors, multiple repeatables, and editor lifecycle in Backpack 4, 5 and 6 browser hosts before release. This is an initial extraction, not a verified production release.

Unavailable field templates are skipped recursively, including asset preloading and AJAX rendering. `select2_from_array` falls back to `select_from_array` when available, so the block type selector works without PRO. Skipped fields are not editable or submitted; use a host with the required fields when editing existing content that uses them.

Field visibility uses package-owned `data-repeatable-field` wrappers: the selected block type is the mapping key and its array lists visible field names. The type selector stays visible; unknown types show all fields. This applies to initial, added and lazy-loaded rows. Package fallback templates include `browse`, `browse_multiple`, TinyMCE and a plain select for `select2_from_array`; host Backpack templates take precedence. The copied browse/editor integrations require the host's elFinder, Colorbox, jQuery UI and TinyMCE assets.

Third-party libraries load from pinned jsDelivr URLs instead of being bundled. Override `backpack-repeatable.assets` to use your own hosting. TinyMCE loads its plugins, skin and theme relative to its CDN script URL. elFinder routes still belong to the host application.

Content selector labels and enabled types are configured in `backpack-repeatable.content_types` (`type => label`). `default_content_type` selects the initial type; if it is absent from the options, the first type is used. Visibility remains in `fields_by_type`. Default selector fields use `content_type_selector => true` to read these settings at render time, including after config caching. Explicit selector `options` and `default` take precedence.
