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
		$this->set('roles', $this->Wzrole->find('all', array(
			'order' => array('Wzrole.name' => 'ASC'),
			'recursive' => -1,
		)));
		$this->set('permissions', $this->Permission->available_permissions());
	}

	public function add() {
		$this->Wzrole->useDbConfig = 'wz';
		$this->set('title_for_layout', __d('webzash', 'Add accounting role'));
		$this->set('permissions', $this->Permission->available_permissions());

		if (!$this->request->is('post')) {
			return;
		}

		$name = isset($this->request->data['Wzrole']['name']) ?
			trim($this->request->data['Wzrole']['name']) : '';
		$slug = trim(preg_replace('/[^a-z0-9]+/', '_', strtolower($name)), '_');
		$slug = substr($slug, 0, 90);
		$available = $this->Permission->available_permissions();
		$selected = isset($this->request->data['Wzrole']['permissions']) ?
			(array)$this->request->data['Wzrole']['permissions'] : array();
		$selected = array_filter($selected, 'is_string');
		$selected = array_values(array_intersect($selected, array_keys($available)));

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
	}

	public function edit($id = null) {
		$this->Wzrole->useDbConfig = 'wz';
		$this->set('title_for_layout', __d('webzash', 'Edit accounting role'));
		$this->set('permissions', $this->Permission->available_permissions());

		$role = $this->Wzrole->find('first', array(
			'conditions' => array('Wzrole.id' => $id),
			'recursive' => -1,
		));
		if (!$role) {
			$this->Session->setFlash(__d('webzash', 'Accounting role not found.'), 'danger');
			return $this->redirect(array('plugin' => 'webzash', 'controller' => 'wzroles', 'action' => 'index'));
		}

		if ($this->request->is('post') || $this->request->is('put')) {
			$available = $this->Permission->available_permissions();
			$selected = isset($this->request->data['Wzrole']['permissions']) ?
				(array)$this->request->data['Wzrole']['permissions'] : array();
			$selected = array_filter($selected, 'is_string');
			$selected = array_values(array_intersect($selected, array_keys($available)));
			$this->Wzrole->id = $id;
			$data = array('Wzrole' => array(
				'id' => $id,
				'name' => isset($this->request->data['Wzrole']['name']) ?
					trim($this->request->data['Wzrole']['name']) : '',
				'permissions' => json_encode($selected),
			));
			if ($this->Wzrole->save($data)) {
				$this->Session->setFlash(__d('webzash', 'Accounting role updated.'), 'success');
				return $this->redirect(array('plugin' => 'webzash', 'controller' => 'wzroles', 'action' => 'index'));
			}
			$this->Session->setFlash(__d('webzash', 'Failed to update role. Please check the role name and try again.'), 'danger');
		} else {
			$this->request->data = $role;
			$this->request->data['Wzrole']['permissions'] = json_decode($role['Wzrole']['permissions'], true);
		}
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
}
