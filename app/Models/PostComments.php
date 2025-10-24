<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PostComments extends Model
{
	protected $table = 'post_comments';

	protected $fillable = [
		'post_id',
		'commenter_id',
		'comment_text',
	];

	public function user()
	{
		return $this->hasOne(User::class, 'id', 'commenter_id');
	}
}
