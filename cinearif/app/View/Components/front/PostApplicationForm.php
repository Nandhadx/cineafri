<?php

namespace App\View\Components\front;

use Illuminate\View\Component;

class PostApplicationForm extends Component
{
    public $formAction;

    public $bgColor;

    public $for;

    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct(string $formAction, string $bgColor, string $for = '')
    {
        $this->formAction = $formAction;
        $this->bgColor = $bgColor;
        $this->for = $for;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.front.post-application-form');
    }
}
