<div class="wzrole edit form">
	<?php
		echo $this->Form->create('Wzrole');
		echo $this->Form->input('name', array('label' => __d('webzash', 'Role name')));
		echo $this->Form->input('permissions', array(
			'type' => 'select',
			'multiple' => 'checkbox',
			'options' => $permissions,
			'label' => __d('webzash', 'Accounting permissions'),
		));
		echo $this->Form->submit(__d('webzash', 'Save role'), array('class' => 'btn btn-primary'));
		echo $this->Form->end();
	?>
</div>
