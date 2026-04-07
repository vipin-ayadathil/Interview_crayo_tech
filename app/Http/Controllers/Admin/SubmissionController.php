<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Form;
use App\Models\FormSubmission;
use Illuminate\Http\Request;

class SubmissionController extends Controller
{
    public function index(Form $form = null)
    {
        $query = FormSubmission::query();
        if ($form) {
            $query->where('form_id', $form->id);
        }
        $submissions = $query->paginate(15);
        $forms = Form::all();
        return view('admin.submissions.index', ['submissions' => $submissions, 'forms' => $forms, 'selectedForm' => $form]);
    }

    public function delete(FormSubmission $submission)
    {
        $submission->delete();
        return redirect()->back()->with('success', 'Submission deleted.');
    }
}
