<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\UmkmFormField;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class UmkmFormFieldController extends Controller
{
    public function index(Request $request)
    {
        $fields = UmkmFormField::query()
            ->where('form_type', 'umkm')
            ->ordered()
            ->get();

        return view('admin.umkm-form-fields.index', compact('fields'));
    }

    public function updateAll(Request $request)
    {
        abort_unless($request->user()->support_admin || $request->user()->isAdmin(), 403);

        $incomingFields = $request->input('fields', []);

        DB::transaction(function () use ($incomingFields) {
            $submittedIds = [];

            foreach ($incomingFields as $index => $data) {
                if (empty(trim($data['label'] ?? ''))) {
                    continue;
                }

                $fieldId = $data['id'] ?? null;
                $label = mb_substr(trim((string) $data['label']), 0, 255);

                $fieldType = $data['field_type'] ?? 'text';
                if (! in_array($fieldType, ['text', 'textarea', 'select', 'radio', 'number', 'date', 'file'], true)) {
                    $fieldType = 'text';
                }
                
                // Parse options cleanly without double-encoding
                $options = null;
                if (in_array($fieldType, ['select', 'radio'])) {
                    $rawOpt = $data['options'] ?? '';
                    if (is_array($rawOpt)) {
                        $options = array_values(array_filter(array_map('trim', $rawOpt)));
                    } else {
                        $decoded = json_decode($rawOpt, true);
                        if (is_array($decoded)) {
                            $options = array_values(array_filter(array_map('trim', $decoded)));
                        } else {
                            $options = array_values(array_filter(array_map('trim', preg_split('/[\r\n,]+/', $rawOpt))));
                        }
                    }
                    while (isset($options[0]) && is_string($options[0]) && str_starts_with($options[0], '[')) {
                        $nested = json_decode($options[0], true);
                        if (is_array($nested)) {
                            $options = array_values(array_filter(array_map('trim', $nested)));
                        } else {
                            break;
                        }
                    }
                }

                // If existing record found by ID, update its label, type, options, required, sort_order (KEEP NAME UNCHANGED)
                if ($fieldId) {
                    $existing = UmkmFormField::where('form_type', 'umkm')->find($fieldId);
                    if ($existing) {
                        $existing->update([
                            'label' => $label,
                            'field_type' => $fieldType,
                            'options' => $options,
                            'is_required' => !empty($data['is_required']),
                            'sort_order' => $index + 1,
                            'is_active' => true,
                        ]);
                        $submittedIds[] = $existing->id;
                        continue;
                    }
                }

                // For newly added fields, generate unique name/slug
                $name = Str::slug($label, '_');
                $counter = 1;
                $orig = $name;
                while (UmkmFormField::where('name', $name)->where('form_type', 'umkm')->exists()) {
                    $name = $orig . '_' . $counter++;
                }

                $created = UmkmFormField::create([
                    'form_type' => 'umkm',
                    'label' => $label,
                    'name' => $name,
                    'field_type' => $fieldType,
                    'options' => $options,
                    'is_required' => !empty($data['is_required']),
                    'sort_order' => $index + 1,
                    'is_active' => true,
                ]);
                $submittedIds[] = $created->id;
            }

            // Hapus field yang tidak dikirim di form builder
            UmkmFormField::where('form_type', 'umkm')
                ->whereNotIn('id', $submittedIds)
                ->delete();
        });

        return redirect()->route('admin.umkm-form-fields.index')
            ->with('ok', 'Formulir Data UMKM berhasil diperbarui.');
    }
}
