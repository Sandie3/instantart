<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
	/**
	 * Run the migrations.
	 */
	public function up(): void
	{
		Schema::create('posts', function (Blueprint $table) {
			$table->id();
			$table->bigInteger('user_id')->unsigned();
			$table->string('b64image');
			$table->string('description')->nullable();
			$table->string('tags')->nullable();
			$table->integer('likes_count')->default(0);
			$table->integer('comments_count')->default(0);
			$table->integer('shares_count')->default(0);
			$table->integer('views_count')->default(0);
			$table->enum('visibility', ['public', 'subscribers', 'private'])->default('public');
			$table->string('user_subscription_level')->nullable();
			$table->boolean('content_warning')->default(false);
			$table->timestamps();
		});
	}

	/**
	 * Reverse the migrations.
	 */
	public function down(): void
	{
		Schema::dropIfExists('posts');
	}
};
