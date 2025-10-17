<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Glorand\Model\Settings\Traits\HasSettingsField;

class Setting extends Model
{
    use HasSettingsField;
    protected $guarded = [];
}