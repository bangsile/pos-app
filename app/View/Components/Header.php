<?php

namespace App\View\Components;

use App\Models\Subscription;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\Component;

class Header extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        $user = Auth::user();
        $subs = Subscription::where('tenant_id', $user->tenant_id)->first();
        $data = [
            "name" => $user->name,
            "email" => $user->email,
            "plan" => $subs->plan
        ];
        return view('components.header', $data);
    }
}
