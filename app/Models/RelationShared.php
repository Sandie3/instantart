<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RelationShared extends Model
{
  protected $table = 'relation_shareds';

	protected $fillable = [
		'sharer_id',
		'post_id',
	];
}
