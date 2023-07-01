<?php

namespace App\View\Components\front;

use Illuminate\View\Component;

class FileIcon extends Component
{
    public $fileName;

    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct(string $fileName)
    {
        $this->fileName = $fileName;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.front.file-icon');
    }
}
