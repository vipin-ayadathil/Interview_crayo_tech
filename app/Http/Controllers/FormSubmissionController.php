<?php

namespace App\Http\Controllers;

use App\Models\Form;
use Illuminate\Http\Request;

class FormSubmissionController extends Controller
{
    public function store(Request $request, Form $form)
    {
        if ($form->status !== 'active') {
            return response()->json(['error' => 'Form is not available'], 403);
        }

        $rules = [];
        foreach ($form->fields as $field) {
            if ($field->type === 'email') {
                $rules[$field->label] = 'required|email';
            } elseif ($field->type === 'number') {
                $rules[$field->label] = 'required|numeric';
            } elseif ($field->required) {
                $rules[$field->label] = 'required';
            } else {
                $rules[$field->label] = 'nullable';
            }
        }

        $validated = $request->validate($rules);
        $form->submissions()->create(['data' => $validated]);

        return response()->json(['status' => 'success', 'message' => 'Submission recorded'], 201);
    }
}
