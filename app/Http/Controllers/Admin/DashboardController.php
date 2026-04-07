<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Form;
use App\Models\FormSubmission;
use App\Models\User;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $totalUsers = User::where('role', 'user')->count();
        $totalForms = Form::count();
        $totalSubmissions = FormSubmission::count();

        return view('admin.dashboard', [
            'totalUsers' => $totalUsers,
            'totalForms' => $totalForms,
            'totalSubmissions' => $totalSubmissions,
        ]);
    }
}
