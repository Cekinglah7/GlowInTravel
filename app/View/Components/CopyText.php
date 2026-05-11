<?php

namespace App\View\Components;

use Illuminate\View\Component;

class CopyText extends Component
{
    public $text;
    public $id;

    public function __construct($text, $id = 'copyText')
    {
        $this->text = $text;
        $this->id = $id;
    }

    public function render()
    {
        return view('components.copy-text');
    }
}
