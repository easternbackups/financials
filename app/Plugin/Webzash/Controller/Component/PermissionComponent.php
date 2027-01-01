<?php
/**
 * The MIT License (MIT)
 *
 * Webzash - Easy to use web based double entry accounting software
 *
 * Copyright (c) 2014 Prashant Shah <pshah.mumbai@gmail.com>
 *
 * Permission is hereby granted, free of charge, to any person obtaining a copy
 * of this software and associated documentation files (the "Software"), to deal
 * in the Software without restriction, including without limitation the rights
 * to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
 * copies of the Software, and to permit persons to whom the Software is
 * furnished to do so, subject to the following conditions:
 *
 * The above copyright notice and this permission notice shall be included in
 * all copies or substantial portions of the Software.
 *
 * THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
 * IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
 * FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
 * AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
 * LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
 * OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN
 * THE SOFTWARE.
 */

App::uses('Component', 'Controller');

/**
 * Webzash Plugin Permission Component
 *
 * @package Webzash
 * @subpackage Webzash.controllers
 */
class PermissionComponent extends Component {

	public $components = array('Session');

	public function available_permissions()
	{
		return array(
			'view accounts chart' => __d('webzash', 'View accounts chart'),
			'view entry' => __d('webzash', 'View entries'),
			'add entry' => __d('webzash', 'Add entries'),
			'edit entry' => __d('webzash', 'Edit entries'),
			'delete entry' => __d('webzash', 'Delete entries'),
			'print entry' => __d('webzash', 'Print entries'),
			'email entry' => __d('webzash', 'Email entries'),
			'download entry' => __d('webzash', 'Download entries'),
			'search' => __d('webzash', 'Search'),
			'view entrytype' => __d('webzash', 'View entry types'),
			'add entrytype' => __d('webzash', 'Add entry types'),
			'edit entrytype' => __d('webzash', 'Edit entry types'),
			'delete entrytype' => __d('webzash', 'Delete entry types'),
			'add ledger' => __d('webzash', 'Add ledgers'),
			'edit ledger' => __d('webzash', 'Edit ledgers'),
			'delete ledger' => __d('webzash', 'Delete ledgers'),
			'add group' => __d('webzash', 'Add groups'),
			'edit group' => __d('webzash', 'Edit groups'),
			'delete group' => __d('webzash', 'Delete groups'),
			'view tag' => __d('webzash', 'View tags'),
			'add tag' => __d('webzash', 'Add tags'),
			'edit tag' => __d('webzash', 'Edit tags'),
			'delete tag' => __d('webzash', 'Delete tags'),
			'access reports' => __d('webzash', 'Legacy: access all reports'),
			'view balance sheet' => __d('webzash', 'Balance sheet'),
			'view profit and loss' => __d('webzash', 'Profit and Loss statement'),
			'view trial balance' => __d('webzash', 'Trial balance'),
			'view ledger statement' => __d('webzash', 'Ledger statement'),
			'view ledger entries' => __d('webzash', 'Ledger entries report'),
			'view reconciliation' => __d('webzash', 'Reconciliation'),
			'view log' => __d('webzash', 'View logs'),
			'clear log' => __d('webzash', 'Clear logs'),
			'change account settings' => __d('webzash', 'Change account settings'),
			'cf account' => __d('webzash', 'Manage account financial year'),
			'backup account' => __d('webzash', 'Back up account'),
		);
	}

	public function permission_groups()
	{
		$available = $this->available_permissions();
		$groups = array(
			__d('webzash', 'Accounts') => array('view accounts chart'),
			__d('webzash', 'Entries') => array(
				'view entry', 'add entry', 'edit entry', 'delete entry',
				'print entry', 'email entry', 'download entry',
			),
			__d('webzash', 'Ledgers and groups') => array(
				'add ledger', 'edit ledger', 'delete ledger',
				'add group', 'edit group', 'delete group',
			),
			__d('webzash', 'Entry types and tags') => array(
				'view entrytype', 'add entrytype', 'edit entrytype', 'delete entrytype',
				'view tag', 'add tag', 'edit tag', 'delete tag',
			),
			__d('webzash', 'Reports') => array(
				'view balance sheet', 'view profit and loss',
				'view trial balance', 'view ledger statement', 'view ledger entries',
				'view reconciliation',
			),
			__d('webzash', 'Logs') => array('view log', 'clear log'),
			__d('webzash', 'Account settings') => array(
				'change account settings', 'cf account', 'backup account',
			),
			__d('webzash', 'Other') => array('search'),
		);
		$grouped = array();
		foreach ($groups as $label => $permissionKeys) {
			foreach ($permissionKeys as $permissionKey) {
				if (isset($available[$permissionKey])) {
					$grouped[$label][$permissionKey] = $available[$permissionKey];
				}
			}
		}
		return $grouped;
	}

	public function normalize_permissions($rolePermissions)
	{
		$available = $this->available_permissions();
		$rolePermissions = array_filter(
			is_array($rolePermissions) ? $rolePermissions : array(),
			'is_string'
		);
		$rolePermissions = array_values(array_intersect(
			$rolePermissions,
			array_keys($available)
		));
		$reportPermissions = array(
			'view balance sheet', 'view profit and loss', 'view trial balance',
			'view ledger statement', 'view ledger entries', 'view reconciliation',
		);
		if (in_array('access reports', $rolePermissions, true) &&
			!array_intersect($reportPermissions, $rolePermissions)) {
			$rolePermissions = array_merge($rolePermissions, $reportPermissions);
		}
		$rolePermissions = array_diff($rolePermissions, array('access reports'));
		return array_values(array_unique($rolePermissions));
	}

	public function default_role_permissions()
	{
		return array(
			'admin' => array_keys($this->available_permissions()),
			'manager' => array(
				'view accounts chart', 'view entry', 'add entry', 'edit entry', 'delete entry',
				'print entry', 'email entry', 'download entry', 'search', 'view entrytype',
				'add entrytype', 'edit entrytype', 'delete entrytype', 'add ledger', 'edit ledger',
				'delete ledger', 'add group', 'edit group', 'delete group', 'view tag', 'add tag',
				'edit tag', 'delete tag', 'view balance sheet',
				'view profit and loss', 'view trial balance', 'view ledger statement',
				'view ledger entries', 'view reconciliation', 'view log', 'clear log',
				'change account settings', 'cf account', 'backup account',
			),
			'accountant' => array(
				'view accounts chart', 'view entry', 'add entry', 'edit entry', 'delete entry',
				'print entry', 'email entry', 'download entry', 'search', 'add ledger', 'edit ledger',
				'delete ledger', 'add group', 'edit group', 'delete group', 'view tag', 'add tag',
				'edit tag', 'delete tag', 'view balance sheet',
				'view profit and loss', 'view trial balance', 'view ledger statement',
				'view ledger entries', 'view reconciliation',
			),
			'dataentry' => array(
				'view accounts chart', 'view entry', 'add entry', 'edit entry', 'print entry',
				'email entry', 'download entry', 'search', 'add ledger', 'edit ledger',
			),
			'guest' => array(
				'view accounts chart', 'view entry', 'print entry', 'email entry', 'download entry',
			),
		);
	}

/**
 * Check if a role is allow a particular action
 *
 * @return boolean return true is access is allow, false otherwise
 */
	public function is_allowed($action_name)
	{
		$account_role = $this->Session->read('ActiveAccount.account_role');

		if (!isset($account_role)) {
			$this->Session->setFlash(__d('webzash', 'Access denied.'), 'danger');
			return false;
		}

		$permissions = $this->permissions_for_role($account_role);
		if (!isset($permissions[$account_role])) {
			$this->Session->setFlash(__d('webzash', 'Access denied.'), 'danger');
			return false;
		}

		if (in_array($action_name, $permissions[$account_role], true)) {
			return true;
		}

		$this->Session->setFlash(__d('webzash', 'Access denied.'), 'danger');
		return false;
	}

	public function has_any_allowed($action_names)
	{
		$account_role = $this->Session->read('ActiveAccount.account_role');
		if (!isset($account_role)) {
			return false;
		}
		$permissions = $this->permissions_for_role($account_role);
		return isset($permissions[$account_role]) &&
			(bool)array_intersect($action_names, $permissions[$account_role]);
	}

	public function allowed_actions($action_names)
	{
		$account_role = $this->Session->read('ActiveAccount.account_role');
		if (!isset($account_role)) {
			return array();
		}
		$permissions = $this->permissions_for_role($account_role);
		return isset($permissions[$account_role]) ?
			array_values(array_intersect($action_names, $permissions[$account_role])) : array();
	}

	private function permissions_for_role($account_role)
	{
		$permissions = $this->default_role_permissions();
		App::uses('ClassRegistry', 'Utility');
		$roleModel = ClassRegistry::init('Webzash.Wzrole');
		$roleModel->useDbConfig = 'wz';
		$roleRecord = $roleModel->find('first', array(
			'fields' => array('Wzrole.permissions'),
			'conditions' => array('Wzrole.role_key' => $account_role),
			'recursive' => -1,
		));

		if ($roleRecord) {
			$permissions[$account_role] = $this->normalize_permissions(
				json_decode($roleRecord['Wzrole']['permissions'], true)
			);
		} elseif ($account_role == 'admin') {
			$permissions['admin'] = array_keys($this->available_permissions());
		}
		return $permissions;
	}

/**
 * Allow access for all registered user that are logged in
 *
 * @return boolean return true is access is allow, false otherwise
 */
	public function is_registered_allowed()
	{
		$user_id = $this->Session->read('Auth.User.id');

		if (empty($user_id)) {
			$this->Session->setFlash(__d('webzash', 'Access denied.'), 'danger');
			return false;
		}

		return true;
	}

/**
 * Check if a role is allow a admin action
 *
 * @return boolean return true is access is allow, false otherwise
 */
	public function is_admin_allowed()
	{
		$role = $this->Session->read('Auth.User.role');

		if (empty($role)) {
			$this->Session->setFlash(__d('webzash', 'Access denied.'), 'danger');
			return false;
		}

		/* If user is admin then always allow full access */
		if ($role == 'admin') {
			return true;
		}

		$this->Session->setFlash(__d('webzash', 'Access denied.'), 'danger');
		return false;
	}
}
