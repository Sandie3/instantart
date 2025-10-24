<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Posts extends Model
{
  protected $table = 'posts';

	protected $fillable = [
		'user_id',
		'b64image',
		'description',
		'tags',
		'likes_count',
		'comments_count',
		'shares_count',
		'views_count',
		'visibility',
		'user_subscription_level',
		'content_warning',
	];

	public function user()
	{
		return $this->hasOne(User::class, 'id', 'user_id');
	}
}
