<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

class ClearCache extends Command
{
	/**
	 * The name and signature of the console command.
	 *
	 * @var string
	 */
	protected $signature = 'cache {--clear}';

	/**
	 * The console command description.
	 *
	 * @var string
	 */
	protected $description = 'Clear the application cache';

	/**
	 * Execute the console command.
	 */
	public function handle()
	{
		if ($this->option('clear')) {
			$this->info('Clearing application cache...');

			Artisan::call('cache:clear');
			$this->info('Application cache cleared successfully!');

			Artisan::call('config:cache');
			$this->info('Configuration cache cleared successfully!');

			Artisan::call('route:cache');
			$this->info('Route cache cleared successfully!');

			Artisan::call('view:clear');
			$this->info('View cache cleared successfully!');
		} else {
			$this->error('Invalid command. Use --clear to clear the cache.');
		}
	}
}
