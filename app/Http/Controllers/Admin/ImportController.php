<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Form;
use App\Models\FormSubmission;
use Illuminate\Http\Request;

class ImportController extends Controller
{
    public function index()
    {
        $forms = Form::all();
        return view('admin.import.index', ['forms' => $forms]);
    }

    public function preview(Request $request)
    {
        $request->validate(['csv' => 'required|file|mimes:csv', 'form_id' => 'required|exists:forms,id']);

        $form = Form::findOrFail($request->form_id);
        $file = $request->file('csv');
        $rows = array_map('str_getcsv', file($file->path()));
        array_shift($rows); // remove header

        $valid = [];
        $invalid = [];
        $fieldLabels = $form->fields()->pluck('label')->toArray();

        foreach ($rows as $idx => $row) {
            $data = array_combine($fieldLabels, $row);
            $errors = $this->validateRow($data, $form);
            if (empty($errors)) {
                $valid[] = ['data' => $data, 'rowNum' => $idx + 2];
            } else {
                $invalid[] = ['data' => $data, 'errors' => $errors, 'rowNum' => $idx + 2];
            }
        }

        return view('admin.import.preview', [
            'form' => $form,
            'valid' => $valid,
            'invalid' => $invalid,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate(['form_id' => 'required|exists:forms,id', 'rows' => 'required|array']);
        $form = Form::findOrFail($request->form_id);
        foreach ($request->rows as $row) {
            FormSubmission::create(['form_id' => $form->id, 'data' => json_decode($row, true)]);
        }
        return redirect()->route('admin.submissions.index')->with('success', 'Submissions imported.');
    }

    private function validateRow($data, Form $form): array
    {
        $errors = [];
        foreach ($form->fields as $field) {
            $value = $data[$field->label] ?? '';
            if ($field->required && empty($value)) {
                $errors[$field->label] = 'Required';
            } else if ($value) {
                if ($field->type === 'email' && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    $errors[$field->label] = 'Invalid email';
                } elseif ($field->type === 'number' && !is_numeric($value)) {
                    $errors[$field->label] = 'Invalid number';
                }
            }
        }
        return $errors;
    }
}
