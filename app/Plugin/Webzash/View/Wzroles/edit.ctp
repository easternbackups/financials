<div class="wzrole edit form">
	<?php
		echo $this->Form->create('Wzrole');
		echo $this->Form->input('name', array('label' => __d('webzash', 'Role name')));
		echo '<h4>' . __d('webzash', 'Accounting permissions') . '</h4>';
		echo $this->element('Wzroles/permission_groups', compact('permissionGroups', 'selectedPermissions'));
		echo $this->Form->submit(__d('webzash', 'Save role'), array('class' => 'btn btn-primary'));
		echo $this->Form->end();
	?>
</div>
