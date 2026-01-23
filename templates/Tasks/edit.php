<h1>Edit Task</h1>

<?= $this->Form->create($task) ?>
<?= $this->Form->control('title') ?>
<?= $this->Form->control('description') ?>
<?= $this->Form->button('Update') ?>
<?= $this->Form->end() ?>
