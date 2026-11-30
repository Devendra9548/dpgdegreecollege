<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class mainbanner extends Component
{
    /**
     * Create a new component instance.
     */
    public $pagename;
    public $pagedesc;
    public $pointOneText;
    public $pointOneHighlightText;
    public $pointTwoText;
    public $pointTwoHighlightText;
    public $pointThreeText;
    public $pointThreeHighlightText;
    public $imgurl;
    public $imgpoints;
    public $imgheading;
    public function __construct($pagename, $pagedesc, $pointOneText, $pointOneHighlightText, $pointTwoText, $pointTwoHighlightText, $pointThreeText, $pointThreeHighlightText, $imgurl, $imgpoints, $imgheading)
    {
        $this->pagename=$pagename;
        $this->pagedesc=$pagedesc;
        $this->pointOneText=$pointOneText;
        $this->pointOneHighlightText=$pointOneHighlightText;
        $this->pointTwoText=$pointTwoText;
        $this->pointTwoHighlightText=$pointTwoHighlightText;
        $this->pointThreeText=$pointThreeText;
        $this->pointThreeHighlightText=$pointThreeHighlightText;
        $this->imgurl=$imgurl;
        $this->imgpoints=$imgpoints;
        $this->imgheading=$imgheading;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.mainbanner');
    }
}