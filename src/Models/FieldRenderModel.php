<?php

namespace Uiarts\BackpackRepeatable\Models;

use Backpack\CRUD\app\Models\Traits\CrudTrait;
use Illuminate\Database\Eloquent\Model;

/** Model context for standalone scalar field templates; never persisted. */
class FieldRenderModel extends Model
{
    use CrudTrait;
}
