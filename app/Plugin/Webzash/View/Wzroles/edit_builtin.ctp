<div class="wzrole edit form">
	<p><?php echo h($roleName); ?> permissions apply to accounting actions only. The Administrator role retains access to site administration.</p>
	<?php
		echo $this->Form->create('Wzrole');
		echo $this->element('Wzroles/permission_groups', compact('permissionGroups', 'selectedPermissions'));
		echo $this->Form->submit(__d('webzash', 'Save permissions'), array('class' => 'btn btn-primary'));
		echo $this->Form->end();
	?>
</div>
