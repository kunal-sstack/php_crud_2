<?php
namespace App\Controller;

class TasksController extends AppController
{
    public function index()
    {
        $this->set('tasks', $this->Tasks->find());
    }

    public function add()
    {
        $task = $this->Tasks->newEmptyEntity();

        if ($this->request->is('post')) {
            $task = $this->Tasks->patchEntity($task, $this->request->getData());

            if ($this->Tasks->save($task)) {
                return $this->redirect(['action' => 'index']);
            }
        }

        $this->set('task', $task);
    }

    public function edit($id)
    {
        $task = $this->Tasks->get($id);

        if ($this->request->is(['post', 'put'])) {
            $this->Tasks->patchEntity($task, $this->request->getData());

            if ($this->Tasks->save($task)) {
                return $this->redirect(['action' => 'index']);
            }
        }

        $this->set('task', $task);
    }

    public function delete($id)
    {
        $this->request->allowMethod(['post', 'delete']);

        $task = $this->Tasks->get($id);
        $this->Tasks->delete($task);

        return $this->redirect(['action' => 'index']);
    }
}
