<?php
App::uses('WebzashAppModel', 'Webzash.Model');

class Wzrole extends WebzashAppModel {

	public $useTable = 'wzroles';

	public $validate = array(
		'role_key' => array(
			'notEmpty' => array('rule' => 'notEmpty', 'message' => 'Role key is required'),
			'unique' => array('rule' => 'isUnique', 'message' => 'Role key is already in use'),
			'maxLength' => array('rule' => array('maxLength', 100), 'message' => 'Role key cannot be more than 100 characters'),
		),
		'name' => array(
			'notEmpty' => array('rule' => 'notEmpty', 'message' => 'Role name is required'),
			'unique' => array('rule' => 'isUnique', 'message' => 'Role name is already in use'),
			'maxLength' => array('rule' => array('maxLength', 100), 'message' => 'Role name cannot be more than 100 characters'),
		),
	);
}
