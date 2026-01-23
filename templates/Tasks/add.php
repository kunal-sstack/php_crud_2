<h1>Add Task</h1>

<?= $this->Form->create($task) ?>
<?= $this->Form->control('title') ?>
<?= $this->Form->control('description') ?>
<?= $this->Form->button('Save') ?>
<?= $this->Form->end() ?>
