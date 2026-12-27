<?php

namespace App\Livewire\Account;

use Livewire\Component;

class Courses extends Component
{
    public $filter = 'all';

    public function setFilter($filter)
    {
        $this->filter = $filter;
    }

    public function getCoursesProperty()
    {
        $query = auth()->user()->enrolledCourses();

        if ($this->filter === 'in_progress') {
            $query->wherePivot('progress', '<', 100);
        } elseif ($this->filter === 'completed') {
            $query->wherePivot('progress', '=', 100);
        }

        return $query->orderByPivot('last_accessed_at', 'desc')->get();
    }

    public function getInProgressCountProperty()
    {
        return auth()->user()->enrolledCourses()->wherePivot('progress', '<', 100)->count();
    }

    public function getCompletedCountProperty()
    {
        return auth()->user()->enrolledCourses()->wherePivot('progress', 100)->count();
    }

    public function getCertificatesCountProperty()
    {
        // Assuming certificates are tied to completed courses or achievements
        return auth()->user()->achievements()->count();
    }

    public function render()
    {
        return view('livewire.account.courses')
            ->layout('layouts.account');
    }
}
