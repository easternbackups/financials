<?php
echo '<div><div role="alert" class="alert alert-info">' .
	__d('webzash', 'Configure permissions for existing roles or create custom roles. Role permissions control accounting actions; administrator access to site settings remains separate.') .
	'</div></div>';
?>
<table class="stripped">
	<tr>
		<th><?php echo __d('webzash', 'Role'); ?></th>
		<th><?php echo __d('webzash', 'Permissions'); ?></th>
		<th><?php echo __d('webzash', 'Actions'); ?></th>
	</tr>
	<?php foreach ($builtInRoles as $roleKey => $roleName) {
		$role = isset($roleRecords[$roleKey]) ? $roleRecords[$roleKey] : null;
		$selected = $role ?
			json_decode($role['Wzrole']['permissions'], true) :
			$defaultRolePermissions[$roleKey];
		$labels = array();
		foreach ((array)$selected as $permission) {
			if (isset($permissions[$permission])) {
				$labels[] = $permissions[$permission];
			}
		}
	?>
	<tr>
		<td><?php echo h($roleName); ?></td>
		<td><?php echo h(implode(', ', $labels)); ?></td>
		<td>
			<?php
				echo $this->Html->link(__d('webzash', 'Edit permissions'), array('plugin' => 'webzash', 'controller' => 'wzroles', 'action' => 'edit_builtin', $roleKey));
			?>
		</td>
	</tr>
	<?php } ?>
	<?php foreach ($customRoles as $role) {
		$selected = json_decode($role['Wzrole']['permissions'], true);
		$labels = array();
		foreach ((array)$selected as $permission) {
			if (isset($permissions[$permission])) {
				$labels[] = $permissions[$permission];
			}
		}
	?>
	<tr>
		<td><?php echo h($role['Wzrole']['name']); ?></td>
		<td><?php echo h(implode(', ', $labels)); ?></td>
		<td>
			<?php
				echo $this->Html->link(__d('webzash', 'Edit'), array('plugin' => 'webzash', 'controller' => 'wzroles', 'action' => 'edit', $role['Wzrole']['id']));
				echo ' | ';
				echo $this->Form->postLink(__d('webzash', 'Delete'), array('plugin' => 'webzash', 'controller' => 'wzroles', 'action' => 'delete', $role['Wzrole']['id']), array(), __d('webzash', 'Delete this role?'));
			?>
		</td>
	</tr>
	<?php } ?>
</table>
