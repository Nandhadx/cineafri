<?php

namespace App\View\Components\front;

use Illuminate\View\Component;

class PostVideoThumbnail extends Component
{
    public $url;

    public $slug;

    public $title;

    public $credit;

    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($url, $slug, $title, $credit)
    {
        $this->url = $url;
        $this->slug = $slug;
        $this->title = $title;
        $this->credit = $credit;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.front.post-video-thumbnail');
    }
}
