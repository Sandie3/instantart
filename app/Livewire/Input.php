<?php

namespace App\Livewire;

use Livewire\Component;

class Input extends Component
{
	public $class = '';
	public $label;
	public $type = 'text';
	public $placeholder;
	public $model;
	public $value = '';
	public $name;
	public bool $floating = false;
	public bool $required = false;

	public function mount($class = '', $label = null, $type = 'text', $placeholder = null, $model = 'value', $name = null, $floating = false, $required = false)
	{
		$this->class = $class;
		$this->label = $label;
		$this->type = $type;
		$this->placeholder = $placeholder;
		$this->model = $model;
		$this->name = $name;
		$this->floating = $floating;
		$this->required = $required;
	}

	public function render()
	{
		return view('livewire.input');
	}
}
