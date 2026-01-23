<h1>Tasks</h1>

<?= $this->Html->link('Add Task', ['action' => 'add']) ?>

<table>
<tr>
    <th>Title</th>
    <th>Description</th>
    <th>Created</th>
    <th>Modified</th>
    <th>Actions</th>
</tr>

<?php foreach ($tasks as $task): ?>
<tr>
    <td><?= h($task->title) ?></td>
    <td><?= h($task->description) ?></td>
    <td>
    <?= $task->created
        ? $this->Time->timeAgoInWords($task->created)
        : '-' ?>
    </td>

    <td>
    <?= $task->modified
        ? $this->Time->timeAgoInWords($task->modified)
        : '-' ?>
    </td>

    <td>
        <?= $this->Html->link('Edit', ['action' => 'edit', $task->id]) ?>
        <?= $this->Form->postLink(
            'Delete',
            ['action' => 'delete', $task->id],
            ['confirm' => 'Are you sure?']
        ) ?>
    </td>
</tr>
<?php endforeach; ?>
</table>
