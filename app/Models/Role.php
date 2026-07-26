<?php
namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{

  public $incrementing = false;

  protected $keyType = 'string';

  protected $primaryKey = 'id_role';

  protected $table = 'roles';

  protected $fillable = [
    'id_role',
    'name',
    'created_by',
    'created_at',
    'updated_by',
    'updated_at',
  ];

  public function users(): HasMany
  {
    return $this->hasMany(User::class, 'role_id');
  }
}
