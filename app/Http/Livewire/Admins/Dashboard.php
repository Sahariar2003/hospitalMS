<?php

namespace App\Http\Livewire\Admins;

use Livewire\Component;

class Dashboard extends Component
{
    protected $layout = 'admins.layouts.app';

    public function render()
    {
        return view('livewire.admins.dashboard',[
            'employees'=>\App\Models\Employee::count(),
            'appointments'=>\App\Models\Appointment::count(),
            'birthreports'=>\App\Models\BirthReport::count(),
            'operationreports'=>\App\Models\OperationReport::count(),
            'patients'=>\App\Models\Patient::count(),
            'hods'=>\App\Models\Hod::count(),
            'blocks'=>\App\Models\Block::count(),
            'departments'=>\App\Models\Department::count(),
            'rooms'=>\App\Models\Room::count(),
            'beds'=>\App\Models\Bed::count(),
            'subscribers'=>\App\Models\Subscriber::count(),
            'requestedAppointment'=>\App\Models\RequestedAppointment::count(),
        ]);
    }
}
