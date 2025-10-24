<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RelationLiked extends Model
{
	protected $table = 'relation_likeds';

	protected $fillable = [
		'liker_id',
		'post_id',
	];
}
