<?php

namespace App\Http\Controllers;

use App\Models\FormField;
use App\Models\Program;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminFormFieldController extends Controller
{
    /**
     * Display a listing of custom form fields for a program.
     */
    public function index(Program $program): View
    {
        $fields = $program->formFields()->get();

        return view('admin.programs.fields.index', compact('program', 'fields'));
    }

    /**
     * Store a newly created form field in storage.
     */
    public function store(Request $request, Program $program): RedirectResponse
    {
        $validated = $request->validate([
            'nama_field' => [
                'required',
                'string',
                'max:60',
                'regex:/^[a-zA-Z0-9_]+$/',
                Rule::unique('form_fields', 'nama_field')->where('program_id', $program->id),
            ],
            'label' => ['required', 'string', 'max:150'],
            'tipe' => ['required', Rule::in(['text', 'textarea', 'number', 'date', 'select', 'radio', 'checkbox'])],
            'opsi' => ['nullable', 'string'],
            'wajib' => ['nullable', 'boolean'],
            'bantuan_teks' => ['nullable', 'string', 'max:255'],
            'urutan' => ['nullable', 'integer', 'min:0'],
        ], [
            'nama_field.required' => 'Nama identifier field wajib diisi.',
            'nama_field.regex' => 'Nama identifier hanya boleh berisi huruf, angka, dan garis bawah (underscore).',
            'nama_field.unique' => 'Nama field ini sudah ada pada program ini.',
            'label.required' => 'Label tampilan field wajib diisi.',
            'tipe.required' => 'Tipe input wajib dipilih.',
        ]);

        $opsiArray = $this->parseOptions($validated['tipe'], $request->input('opsi'));

        $maxUrutan = (int) $program->formFields()->max('urutan');

        $field = $program->formFields()->create([
            'nama_field' => Str::snake(trim($validated['nama_field'])),
            'label' => trim($validated['label']),
            'tipe' => $validated['tipe'],
            'opsi' => $opsiArray,
            'wajib' => $request->boolean('wajib', false),
            'bantuan_teks' => $validated['bantuan_teks'] ?? null,
            'urutan' => isset($validated['urutan']) && $validated['urutan'] !== '' ? (int)$validated['urutan'] : ($maxUrutan + 1),
        ]);

        ActivityLogger::log(
            aksi: 'tambah_field_form',
            subject: $program,
            deskripsi: "Menambahkan kolom formulir '{$field->label}' ({$field->nama_field}) pada program '{$program->nama}'",
            dataLama: null,
            dataBaru: $field->toArray()
        );

        return back()->with('success', "Kolom formulir '{$field->label}' berhasil ditambahkan.");
    }

    /**
     * Reorder form fields via drag and drop.
     */
    public function reorder(Request $request, Program $program): \Illuminate\Http\JsonResponse
    {
        $validated = $request->validate([
            'order' => 'required|array',
            'order.*' => 'integer|exists:form_fields,id',
        ]);

        $orderIds = $validated['order'];

        foreach ($orderIds as $index => $fieldId) {
            $program->formFields()
                ->where('id', $fieldId)
                ->update(['urutan' => $index + 1]);
        }

        ActivityLogger::log(
            aksi: 'ubah_urutan_field_form',
            subject: $program,
            deskripsi: "Mengubah susunan urutan kolom formulir pada program '{$program->nama}'"
        );

        return response()->json([
            'status' => 'success',
            'message' => 'Urutan kolom formulir berhasil diperbarui.',
        ]);
    }

    /**
     * Update the specified form field in storage.
     */
    public function update(Request $request, Program $program, FormField $field): RedirectResponse
    {
        abort_if($field->program_id !== $program->id, 404);

        $oldData = $field->toArray();

        $validated = $request->validate([
            'nama_field' => [
                'required',
                'string',
                'max:60',
                'regex:/^[a-zA-Z0-9_]+$/',
                Rule::unique('form_fields', 'nama_field')->where('program_id', $program->id)->ignore($field->id),
            ],
            'label' => ['required', 'string', 'max:150'],
            'tipe' => ['required', Rule::in(['text', 'textarea', 'number', 'date', 'select', 'radio', 'checkbox'])],
            'opsi' => ['nullable', 'string'],
            'wajib' => ['nullable', 'boolean'],
            'bantuan_teks' => ['nullable', 'string', 'max:255'],
            'urutan' => ['nullable', 'integer', 'min:0'],
        ], [
            'nama_field.required' => 'Nama identifier field wajib diisi.',
            'nama_field.regex' => 'Nama identifier hanya boleh berisi huruf, angka, dan garis bawah (underscore).',
            'nama_field.unique' => 'Nama field ini sudah ada pada program ini.',
            'label.required' => 'Label tampilan field wajib diisi.',
            'tipe.required' => 'Tipe input wajib dipilih.',
        ]);

        $opsiArray = $this->parseOptions($validated['tipe'], $request->input('opsi'));

        $field->update([
            'nama_field' => Str::snake(trim($validated['nama_field'])),
            'label' => trim($validated['label']),
            'tipe' => $validated['tipe'],
            'opsi' => $opsiArray,
            'wajib' => $request->boolean('wajib', false),
            'bantuan_teks' => $validated['bantuan_teks'] ?? null,
            'urutan' => (int) ($validated['urutan'] ?? $field->urutan),
        ]);

        ActivityLogger::log(
            aksi: 'ubah_field_form',
            subject: $program,
            deskripsi: "Memperbarui kolom formulir '{$field->label}' pada program '{$program->nama}'",
            dataLama: $oldData,
            dataBaru: $field->fresh()->toArray()
        );

        return back()->with('success', "Perubahan kolom formulir '{$field->label}' berhasil disimpan.");
    }

    /**
     * Remove the specified form field from storage.
     */
    public function destroy(Program $program, FormField $field): RedirectResponse
    {
        abort_if($field->program_id !== $program->id, 404);

        $oldData = $field->toArray();
        $label = $field->label;

        $field->delete();

        ActivityLogger::log(
            aksi: 'hapus_field_form',
            subject: $program,
            deskripsi: "Menghapus kolom formulir '{$label}' dari program '{$program->nama}'",
            dataLama: $oldData,
            dataBaru: null
        );

        return back()->with('success', "Kolom formulir '{$label}' berhasil dihapus.");
    }

    /**
     * Preview how the application form will look for public applicants.
     */
    public function preview(Program $program): View
    {
        $program->load(['requirements', 'formFields']);

        return view('admin.programs.fields.preview', compact('program'));
    }

    /**
     * Parse multiline or comma-separated options string into clean array.
     */
    protected function parseOptions(string $tipe, ?string $rawOptions): ?array
    {
        if (! in_array($tipe, ['select', 'radio', 'checkbox']) || empty($rawOptions)) {
            return null;
        }

        // Split by newline or comma
        $lines = preg_split('/[\r\n,]+/', $rawOptions);
        $options = [];

        foreach ($lines as $item) {
            $trimmed = trim($item);
            if ($trimmed !== '' && ! in_array($trimmed, $options)) {
                $options[] = $trimmed;
            }
        }

        return ! empty($options) ? $options : null;
    }
}
