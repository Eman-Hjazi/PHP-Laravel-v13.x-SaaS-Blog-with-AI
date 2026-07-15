<?php

namespace App\View\Components;

use App\Models\User;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\Component;

class RecommendedAuthors extends Component
{
    public $authors;


    /**
     * Create a new component instance.
     */
    public function __construct(public $title = "Follow our Authors", public $count = 3)
    {
        $this->authors=User::query()
            ->where('id', '!=', auth()->id()) // استثناء المستخدم الحالي [2]
            // إضافة استعلام فرعي: هل المستخدم الحالي يتابع هذا المؤلف؟
            ->withExists(['followers' => function ($query) {
                $query->where('follower_id', auth()->id()); // شرط الربط مع المستخدم الحالي [3]
            }])
            ->limit(5)
            ->get();
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.recommended-authors');
    }
}
