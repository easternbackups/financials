<div class="wzrole edit form">
	<p><?php echo h($roleName); ?> permissions apply to accounting actions only. The Administrator role retains access to site administration.</p>
	<?php
		echo $this->Form->create('Wzrole');
		echo $this->Form->input('permissions', array(
			'type' => 'select',
			'multiple' => 'checkbox',
			'options' => $permissions,
			'label' => __d('webzash', 'Accounting permissions'),
		));
		echo $this->Form->submit(__d('webzash', 'Save permissions'), array('class' => 'btn btn-primary'));
		echo $this->Form->end();
	?>
</div>
