<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RelationFollowing extends Model
{
	protected $table = 'relation_followings';

	protected $fillable = [
		'follower_id',
		'following_id',
	];
}
