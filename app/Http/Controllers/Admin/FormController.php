<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Form;
use App\Models\FormField;
use Illuminate\Http\Request;

class FormController extends Controller
{
    public function index()
    {
        $forms = Form::paginate(10);
        return view('admin.forms.index', ['forms' => $forms]);
    }

    public function create()
    {
        return view('admin.forms.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|unique:forms',
            'status' => 'required|in:active,inactive',
        ]);

        $form = Form::create([
            'title' => $validated['title'],
            'status' => $validated['status'],
            'user_id' => auth()->id(),
        ]);

        // Add default fields
        $defaultFields = [
            ['label' => 'Name', 'type' => 'text', 'required' => true, 'order' => 1],
            ['label' => 'Email', 'type' => 'email', 'required' => true, 'order' => 2],
            ['label' => 'Phone', 'type' => 'text', 'required' => false, 'order' => 3],
        ];

        foreach ($defaultFields as $field) {
            FormField::create(array_merge($field, ['form_id' => $form->id]));
        }

        return redirect()->route('admin.forms.edit', $form)->with('success', 'Form created.');
    }

    public function edit(Form $form)
    {
        return view('admin.forms.edit', ['form' => $form, 'fields' => $form->fields]);
    }

    public function update(Request $request, Form $form)
    {
        $validated = $request->validate([
            'title' => 'required|string|unique:forms,title,' . $form->id,
            'status' => 'required|in:active,inactive',
        ]);

        $form->update($validated);
        return redirect()->route('admin.forms.index')->with('success', 'Form updated.');
    }

    public function delete(Form $form)
    {
        $form->delete();
        return redirect()->route('admin.forms.index')->with('success', 'Form deleted.');
    }

    public function addField(Request $request, Form $form)
    {
        $validated = $request->validate([
            'label' => 'required|string',
            'type' => 'required|in:text,number,email,date,dropdown,checkbox',
            'required' => 'boolean',
            'options' => 'nullable|array',
        ]);

        $order = $form->fields()->max('order') + 1;
        FormField::create([
            'form_id' => $form->id,
            'label' => $validated['label'],
            'type' => $validated['type'],
            'required' => $validated['required'] ?? false,
            'options' => $validated['options'] ?? null,
            'order' => $order,
        ]);

        return redirect()->route('admin.forms.edit', $form)->with('success', 'Field added.');
    }
}
