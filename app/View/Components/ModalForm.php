<?php

namespace App\View\Components;

use Illuminate\View\Component;

class ModalForm extends Component
{
    public $id;
    public $title;
    public $action;
    public $method;
    public $submitLabel;

    public function __construct($id, $title, $action, $method = 'POST', $submitLabel = 'Save')
    {
        $this->id = $id;
        $this->title = $title;
        $this->action = $action;
        $this->method = strtoupper($method);
        $this->submitLabel = $submitLabel;
    }

    public function render()
    {
        return view('components.modal-form');
    }
}
