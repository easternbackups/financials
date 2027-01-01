<?php
class DATABASE_CONFIG {
	public $default = array(
		'datasource' => 'Database/Sqlite',
		'persistent' => false,
		'database' => __DIR__ . '/../Plugin/Webzash/Database/webzash.sqlite',
		'prefix' => '',
		'encoding' => 'utf8',
	);

	public $test = array(
		'datasource' => 'Database/Sqlite',
		'persistent' => false,
		'database' => ':memory:',
		'prefix' => '',
		'encoding' => 'utf8',
	);
}
