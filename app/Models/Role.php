<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    protected $table = 'roles';
    protected $fillable = ['name_role'];
    protected $visible = ['id', 'name_role', 'created_at', 'updated_at'];
}
  
