<?php
App::uses('WebzashAppController', 'Webzash.Controller');

class WzrolesController extends WebzashAppController {

	public $uses = array('Webzash.Wzrole', 'Webzash.Wzuser', 'Webzash.Wzuseraccount');

	public $layout = 'admin';

	public function index() {
		$this->Wzrole->useDbConfig = 'wz';
		$this->set('title_for_layout', __d('webzash', 'Accounting roles'));
		$this->set('actionlinks', array(
			array('controller' => 'wzroles', 'action' => 'add', 'title' => __d('webzash', 'Add accounting role')),
			array('controller' => 'admin', 'action' => 'index', 'title' => __d('webzash', 'Back')),
		));
		$roles = $this->Wzrole->find('all', array(
			'order' => array('Wzrole.name' => 'ASC'),
			'recursive' => -1,
		));
		$roleRecords = array();
		foreach ($roles as $role) {
			$roleRecords[$role['Wzrole']['role_key']] = $role;
			$roleRecords[$role['Wzrole']['role_key']]['Wzrole']['permissions'] = json_encode(
				$this->Permission->normalize_permissions(
					json_decode($role['Wzrole']['permissions'], true)
				)
			);
		}
		$builtInRoles = $this->built_in_roles();
		$customRoles = array();
		foreach ($roles as $role) {
			if (!isset($builtInRoles[$role['Wzrole']['role_key']])) {
				$customRoles[] = $roleRecords[$role['Wzrole']['role_key']];
			}
		}
		$this->set('builtInRoles', $builtInRoles);
		$this->set('defaultRolePermissions', $this->Permission->default_role_permissions());
		$this->set('roleRecords', $roleRecords);
		$this->set('customRoles', $customRoles);
		$this->set('permissions', $this->Permission->available_permissions());
	}

	public function edit_builtin($roleKey = null) {
		$this->Wzrole->useDbConfig = 'wz';
		$builtInRoles = $this->built_in_roles();
		if (!isset($builtInRoles[$roleKey])) {
			$this->Session->setFlash(__d('webzash', 'Accounting role not found.'), 'danger');
			return $this->redirect(array('plugin' => 'webzash', 'controller' => 'wzroles', 'action' => 'index'));
		}

		$this->set('title_for_layout', __d('webzash', 'Edit %s role', $builtInRoles[$roleKey]));
		$this->set('roleName', $builtInRoles[$roleKey]);
		$this->set('permissionGroups', $this->Permission->permission_groups());
		$role = $this->Wzrole->find('first', array(
			'conditions' => array('Wzrole.role_key' => $roleKey),
			'recursive' => -1,
		));

		if ($this->request->is('post') || $this->request->is('put')) {
			$selected = isset($this->request->data['Wzrole']['permissions']) ?
				(array)$this->request->data['Wzrole']['permissions'] : array();
			$selected = $this->Permission->normalize_permissions($selected);
			$data = array('Wzrole' => array(
				'role_key' => $roleKey,
				'name' => 'builtin_role_' . $roleKey,
				'permissions' => json_encode($selected),
			));
			if ($role) {
				$data['Wzrole']['id'] = $role['Wzrole']['id'];
				$this->Wzrole->id = $role['Wzrole']['id'];
			} else {
				$this->Wzrole->create();
			}

			if ($this->Wzrole->save($data)) {
				$this->Session->setFlash(__d('webzash', 'Role permissions updated.'), 'success');
				return $this->redirect(array('plugin' => 'webzash', 'controller' => 'wzroles', 'action' => 'index'));
			}
			$this->Session->setFlash(__d('webzash', 'Failed to update role permissions. Please try again.'), 'danger');
			$this->request->data['Wzrole']['permissions'] = $selected;
		} else {
			$this->request->data['Wzrole']['permissions'] = $role ?
				$this->Permission->normalize_permissions(json_decode($role['Wzrole']['permissions'], true)) :
				$this->Permission->default_role_permissions()[$roleKey];
		}
		$this->set('selectedPermissions', isset($this->request->data['Wzrole']['permissions']) ?
			$this->request->data['Wzrole']['permissions'] : array());
	}

	public function add() {
		$this->Wzrole->useDbConfig = 'wz';
		$this->set('title_for_layout', __d('webzash', 'Add accounting role'));
		$this->set('permissionGroups', $this->Permission->permission_groups());
		$this->set('selectedPermissions', isset($this->request->data['Wzrole']['permissions']) ?
			$this->request->data['Wzrole']['permissions'] : array());

		if (!$this->request->is('post')) {
			return;
		}

		$name = isset($this->request->data['Wzrole']['name']) ?
			trim($this->request->data['Wzrole']['name']) : '';
		$slug = trim(preg_replace('/[^a-z0-9]+/', '_', strtolower($name)), '_');
		$slug = substr($slug, 0, 90);
		$selected = isset($this->request->data['Wzrole']['permissions']) ?
			(array)$this->request->data['Wzrole']['permissions'] : array();
		$selected = $this->Permission->normalize_permissions($selected);
		if ($this->is_builtin_name($name)) {
			$this->Session->setFlash(__d('webzash', 'That name is reserved for an existing role.'), 'danger');
			return;
		}

		$this->Wzrole->create();
		$data = array('Wzrole' => array(
			'role_key' => 'custom_' . $slug,
			'name' => $name,
			'permissions' => json_encode($selected),
		));
		if ($slug !== '' && $this->Wzrole->save($data)) {
			$this->Session->setFlash(__d('webzash', 'Accounting role created.'), 'success');
			return $this->redirect(array('plugin' => 'webzash', 'controller' => 'wzroles', 'action' => 'index'));
		}

		if ($slug === '') {
			$this->Session->setFlash(__d('webzash', 'Enter a role name containing letters or numbers.'), 'danger');
		} else {
			$this->Session->setFlash(__d('webzash', 'Failed to create role. Please check the role name and try again.'), 'danger');
		}
		$this->set('selectedPermissions', isset($this->request->data['Wzrole']['permissions']) ?
			$this->request->data['Wzrole']['permissions'] : array());
	}

	public function edit($id = null) {
		$this->Wzrole->useDbConfig = 'wz';
		$this->set('title_for_layout', __d('webzash', 'Edit accounting role'));
		$this->set('permissionGroups', $this->Permission->permission_groups());

		$role = $this->Wzrole->find('first', array(
			'conditions' => array('Wzrole.id' => $id),
			'recursive' => -1,
		));
		if (!$role) {
			$this->Session->setFlash(__d('webzash', 'Accounting role not found.'), 'danger');
			return $this->redirect(array('plugin' => 'webzash', 'controller' => 'wzroles', 'action' => 'index'));
		}

		if ($this->request->is('post') || $this->request->is('put')) {
			$selected = isset($this->request->data['Wzrole']['permissions']) ?
				(array)$this->request->data['Wzrole']['permissions'] : array();
			$selected = $this->Permission->normalize_permissions($selected);
			$this->Wzrole->id = $id;
			$data = array('Wzrole' => array(
				'id' => $id,
				'name' => isset($this->request->data['Wzrole']['name']) ?
					trim($this->request->data['Wzrole']['name']) : '',
				'permissions' => json_encode($selected),
			));
			if ($this->is_builtin_name($data['Wzrole']['name'])) {
				$this->Session->setFlash(__d('webzash', 'That name is reserved for an existing role.'), 'danger');
				return;
			}
			if ($this->Wzrole->save($data)) {
				$this->Session->setFlash(__d('webzash', 'Accounting role updated.'), 'success');
				return $this->redirect(array('plugin' => 'webzash', 'controller' => 'wzroles', 'action' => 'index'));
			}
			$this->Session->setFlash(__d('webzash', 'Failed to update role. Please check the role name and try again.'), 'danger');
		} else {
			$this->request->data = $role;
			$this->request->data['Wzrole']['permissions'] = $this->Permission->normalize_permissions(
				json_decode($role['Wzrole']['permissions'], true)
			);
		}
		$this->set('selectedPermissions', isset($this->request->data['Wzrole']['permissions']) ?
			$this->request->data['Wzrole']['permissions'] : array());
	}

	public function delete($id = null) {
		if (!$this->request->is('post')) {
			throw new MethodNotAllowedException();
		}

		$this->Wzrole->useDbConfig = 'wz';
		$this->Wzuser->useDbConfig = 'wz';
		$this->Wzuseraccount->useDbConfig = 'wz';
		$role = $this->Wzrole->find('first', array(
			'conditions' => array('Wzrole.id' => $id),
			'recursive' => -1,
		));
		if (!$role) {
			$this->Session->setFlash(__d('webzash', 'Accounting role not found.'), 'danger');
			return $this->redirect(array('plugin' => 'webzash', 'controller' => 'wzroles', 'action' => 'index'));
		}

		$key = $role['Wzrole']['role_key'];
		if (isset($this->built_in_roles()[$key])) {
			$this->Session->setFlash(__d('webzash', 'Existing roles cannot be deleted.'), 'danger');
			return $this->redirect(array('plugin' => 'webzash', 'controller' => 'wzroles', 'action' => 'index'));
		}

		$assignedUsers = $this->Wzuser->find('count', array(
			'conditions' => array('Wzuser.role' => $key),
			'recursive' => -1,
		));
		$assignedAccounts = $this->Wzuseraccount->find('count', array(
			'conditions' => array('Wzuseraccount.role' => $key),
			'recursive' => -1,
		));
		if ($assignedUsers || $assignedAccounts) {
			$this->Session->setFlash(__d('webzash', 'This role is assigned to users or accounts and cannot be deleted.'), 'danger');
			return $this->redirect(array('plugin' => 'webzash', 'controller' => 'wzroles', 'action' => 'index'));
		}

		if ($this->Wzrole->delete($id)) {
			$this->Session->setFlash(__d('webzash', 'Accounting role deleted.'), 'success');
		} else {
			$this->Session->setFlash(__d('webzash', 'Failed to delete accounting role.'), 'danger');
		}
		return $this->redirect(array('plugin' => 'webzash', 'controller' => 'wzroles', 'action' => 'index'));
	}

	public function isAuthorized($user) {
		return $this->Permission->is_admin_allowed();
	}

	private function built_in_roles() {
		return array(
			'admin' => __d('webzash', 'Administrator'),
			'manager' => __d('webzash', 'Manager'),
			'accountant' => __d('webzash', 'Accountant'),
			'dataentry' => __d('webzash', 'Data entry'),
			'guest' => __d('webzash', 'Guest'),
		);
	}

	private function is_builtin_name($name) {
		$names = array_merge(
			array_map('strtolower', array_values($this->built_in_roles())),
			array_map('strtolower', array_map(function ($roleKey) {
				return 'builtin_role_' . $roleKey;
			}, array_keys($this->built_in_roles())))
		);
		return in_array(strtolower(trim($name)), $names, true);
	}

}
