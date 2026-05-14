<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class RecommendedAuthors extends Component
{
    public array $authors=[];
    public array $data=[
        [
            'name' => 'John Doe',
            'avatar' => 'https://randomuser.me/api/portraits/men/4.jpg',
            'username' => '@johndoe'
        ],
        [
            'name' => 'Jane Smith',
            'avatar' => 'https://randomuser.me/api/portraits/women/5.jpg',
            'username' => '@janesmith'
        ],
        [
            'name' => 'Alice Johnson',
            'avatar' => 'https://randomuser.me/api/portraits/women/1.jpg',
            'username' => '@alicejohnson'
        ],
        [
            'name' => 'Bob Brown',
            'avatar' => 'https://randomuser.me/api/portraits/men/2.jpg',
            'username' => '@bobbrown'
        ],
        [
            'name' => 'Charlie Davis',
            'avatar' => 'https://randomuser.me/api/portraits/men/3.jpg',
            'username' => '@charliedavis'
        ]
    ];

    /**
     * Create a new component instance.
     */
    public function __construct(public $title="Follow our Authors", public $count=3)
    {
        $this->authors = array_slice($this->data, 0, $count);
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.recommended-authors');
    }
}
