<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Form;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportController extends Controller
{
    public function index()
    {
        $forms = Form::all();
        return view('admin.export.index', ['forms' => $forms]);
    }

    public function download(Request $request)
    {
        $request->validate(['form_id' => 'required|exists:forms,id']);
        $form = Form::findOrFail($request->form_id);
        $submissions = $form->submissions()->get();

        return new StreamedResponse(function () use ($form, $submissions) {
            $stream = fopen('php://output', 'w');
            $headers = $form->fields()->pluck('label')->toArray();
            fputcsv($stream, $headers);

            foreach ($submissions as $submission) {
                $row = [];
                foreach ($headers as $header) {
                    $row[] = $submission->data[$header] ?? '';
                }
                fputcsv($stream, $row);
            }
            fclose($stream);
        }, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $form->title . '_submissions.csv"',
        ]);
    }
}
