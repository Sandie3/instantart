<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
	/**
	 * Run the migrations.
	 */
	public function up(): void
	{
		Schema::table('users', function (Blueprint $table) {
			$table->tinyText('username')->unique()->after('name');
			$table->date('date_of_birth')->nullable()->after('email');
			$table->string('gender')->nullable()->after('date_of_birth');
			$table->string('country')->nullable()->after('gender');
			$table->string('city')->nullable()->after('country');
			$table->string('address')->nullable()->after('city');
			$table->string('website')->nullable()->after('address');
			$table->string('bio')->nullable()->after('website');
			$table->string('occupation')->nullable()->after('bio');
			$table->string('company')->nullable()->after('occupation');
			$table->string('education')->nullable()->after('company');
			$table->string('interests')->nullable()->after('education');
			$table->string('skills')->nullable()->after('interests');
			$table->string('social_links')->nullable()->after('skills');

			$table->bigInteger('followers_count')->default(0);
			$table->bigInteger('following_count')->default(0);
			$table->bigInteger('posts_count')->default(0);
			$table->bigInteger('likes_received')->default(0);
			$table->bigInteger('comments_received')->default(0);
			$table->bigInteger('shares_received')->default(0);
			$table->bigInteger('profile_views')->default(0);

			$table->string('theme')->default('light');
			$table->string('language')->default('en');
			$table->string('timezone')->default('UTC');
			$table->string('avatar_path')->nullable();
			$table->string('cover_photo_path')->nullable();
			$table->string('profile_visibility')->default('public');
			$table->string('preferred_currency')->default('USD');
			$table->string('last_login_ip')->nullable();
			$table->dateTime('last_login_at')->nullable();
			
			$table->boolean('two_factor_enabled')->default(false);
			$table->boolean('banned')->default(false);
			$table->boolean('notifications_enabled')->default(true);
			$table->boolean('premium_member')->default(false);
			$table->boolean('marketing_emails')->default(true);
			$table->boolean('product_updates')->default(true);
			$table->boolean('security_alerts')->default(true);
			$table->boolean('newsletter_subscription')->default(false);
			
			$table->string('custom_css')->default('');
		});
	}

	/**
	 * Reverse the migrations.
	 */
	public function down(): void
	{
		Schema::table('users', function (Blueprint $table) {
			$table->dropColumn([
				'username', 'date_of_birth', 'gender', 'country', 'city', 'address', 'website', 'bio', 'occupation', 'company', 'education', 'interests', 'skills', 'social_links',
				'followers_count', 'following_count', 'posts_count', 'likes_received', 'comments_received', 'shares_received', 'profile_views',
				'theme', 'language', 'timezone', 'avatar_path', 'cover_photo_path', 'profile_visibility', 'preferred_currency', 'last_login_ip', 'last_login_at',
				'two_factor_enabled', 'banned', 'notifications_enabled', 'premium_member', 'marketing_emails', 'product_updates', 'security_alerts', 'newsletter_subscription', 'custom_css'
			]);
		});
	}
};
