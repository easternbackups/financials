<div class="row role-permission-groups">
	<?php $groupIndex = 0; ?>
	<?php foreach ($permissionGroups as $groupName => $groupPermissions) { ?>
	<div class="col-md-6">
		<div class="panel panel-default">
			<div class="panel-heading"><strong><?php echo h($groupName); ?></strong></div>
			<div class="panel-body">
				<?php echo $this->Form->select('Wzrole.permissions', $groupPermissions, array(
					'multiple' => 'checkbox',
					'hiddenField' => false,
					'value' => $selectedPermissions,
					'id' => 'role-permissions-' . $groupIndex++,
				)); ?>
			</div>
		</div>
	</div>
	<?php } ?>
</div>
