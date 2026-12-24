<?php

namespace App\View\Components\front;

use Illuminate\View\Component;

class CustomSpinner extends Component
{
    public $key;

    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct(string $key)
    {
        $this->key = $key;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.front.custom-spinner');
    }
}
