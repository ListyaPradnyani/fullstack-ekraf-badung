<?php

namespace App\Http\Requests;

use App\Models\Umkm;
use App\Models\UmkmFormField;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UmkmRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /** Apakah pengirim form berperan sebagai admin (PublicUmkmRequest menimpa: selalu false). */
    protected function actorIsAdmin(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    protected function validasiExtraDinamis(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $noWa = preg_replace('/[^0-9+]/', '', trim((string) $this->input('no_wa')));
        if (str_starts_with($noWa, '0')) {
            $noWa = '+62' . substr($noWa, 1);
        } elseif (str_starts_with($noWa, '8')) {
            $noWa = '+628' . substr($noWa, 1);
        }

        $this->merge([
            'tampilkan_kontak' => $this->boolean('tampilkan_kontak'),
            'no_wa' => $noWa !== '' ? $noWa : $this->input('no_wa'),
        ]);
    }

    public function rules(): array
    {
        $admin = $this->actorIsAdmin();
        $wajibFile = $this->isMethod('post') && ! $admin ? 'required' : 'nullable';
        $kategori = array_column(config('ekraf.subsektor'), 'name');

        $rules = [
            'nama_pelaku' => ['required', 'string', 'max:150'],
            'nama_brand' => ['required', 'string', 'max:150'],
            'kategori' => ['nullable', Rule::in($kategori)],
            'kecamatan' => ['required', Rule::in(config('ekraf.kecamatan'))],
            'no_wa' => ['required', 'regex:/^[0-9+\-\s]{9,20}$/'],
            'alamat' => ['required', 'string', 'max:500'],
            'media_sosial' => ['nullable', 'string', 'max:500'],
            'produk' => ['required', 'string', 'max:3000'],
            'cerita_usaha' => ['nullable', 'string', 'max:5000'],
            'jam_buka' => ['nullable', 'string', 'max:100'],
            'legalitas' => ['nullable', 'array'],
            'legalitas.*' => [Rule::in(config('ekraf.legalitas'))],
            'kesiapan' => ['nullable', 'array'],
            'kesiapan.*' => [Rule::in(config('ekraf.kesiapan'))],
            'tampilkan_kontak' => ['boolean'],
            'setuju_data' => ['accepted'],
            'foto_ktp' => [$wajibFile, 'file', 'mimes:jpg,jpeg,png,pdf', 'max:4096'],
            'foto_nib' => [$wajibFile, 'file', 'mimes:jpg,jpeg,png,pdf', 'max:4096'],
            'foto_produk' => [$wajibFile, 'array', 'max:5'],
            'foto_produk.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'foto_legalitas' => ['nullable', 'array'],
            'foto_legalitas.*' => ['file', 'mimes:jpg,jpeg,png,pdf', 'max:4096'],
            'hapus_file' => ['nullable', 'array'],
            'hapus_file.*' => ['integer'],
            'extra' => ['nullable', 'array'],
        ];

        if ($admin) {
            $rules['status'] = ['required', Rule::in(['pending', 'approved', 'rejected'])];
            $rules['catatan_admin'] = ['nullable', 'string', 'max:1000'];
        }

        if ($this->validasiExtraDinamis()) {
            $edit = $this->isMethod('put') || $this->isMethod('patch');
            foreach (UmkmFormField::where('form_type', 'umkm')->active()->get() as $field) {
                $key = 'extra.'.$field->name;
                $wajib = $field->is_required && ! $edit ? 'required' : 'nullable';

                if ($field->field_type === 'file') {
                    $rules[$key] = [$wajib, 'file', 'mimes:jpg,jpeg,png,pdf', 'max:4096'];
                    continue;
                }

                $rule = match ($field->field_type) {
                    'number' => [$wajib, 'numeric'],
                    'date' => [$wajib, 'date'],
                    default => [$wajib, 'string', 'max:2000'],
                };

                if (in_array($field->field_type, ['select', 'radio'], true) && is_array($field->options) && filled($field->options)) {
                    $rule[] = Rule::in($field->options);
                }

                $rules[$key] = $rule;
            }
        }

        return $rules;
    }

    public function attributes(): array
    {
        return [
            'nama_pelaku' => 'nama pelaku usaha',
            'nama_brand' => 'nama brand',
            'no_wa' => 'no. WA',
            'alamat' => 'alamat usaha',
            'media_sosial' => 'media sosial',
            'produk' => 'produk yang diajukan',
            'cerita_usaha' => 'cerita usaha',
            'setuju_data' => 'persetujuan data',
            'foto_ktp' => 'foto KTP',
            'foto_nib' => 'foto NIB',
            'foto_produk' => 'foto produk',
            'foto_produk.*' => 'foto produk',
            'foto_legalitas.*' => 'foto legalitas',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'accepted' => 'Kamu harus menyetujui pengolahan data.',
            'max.string' => ':attribute terlalu panjang (maks :max karakter).',
            'max.file' => 'Ukuran :attribute maksimal :max KB.',
            'max.array' => 'Maksimal :max berkas untuk :attribute.',
            'mimes' => ':attribute harus berformat :values.',
            'image' => ':attribute harus berupa gambar.',
            'regex' => 'Format :attribute tidak valid.',
            'in' => ':attribute tidak valid.',
            'uploaded' => ':attribute gagal diunggah (cek batas upload_max_filesize di php.ini).',
        ];
    }

    /** Kolom tabel umkms yang boleh diisi dari form. */
    public function dataUmkm(): array
    {
        $d = $this->validated();
        
        $extraInput = is_array($d['extra'] ?? null) ? $d['extra'] : [];
        $extraAnswers = [];
        $extraFields = UmkmFormField::where('form_type', 'umkm')->active()->get();
        $umkm = $this->route('umkm');
        $existing = $umkm instanceof Umkm && is_array($umkm->extra_answers) ? $umkm->extra_answers : [];

        foreach ($extraFields as $field) {
            if ($field->field_type === 'file') {
                if ($this->hasFile("extra.{$field->name}")) {
                    $extraAnswers[$field->name] = $this->file("extra.{$field->name}")->store('umkm/extra', 'public');
                } else {
                    $lama = $existing[$field->name] ?? null;
                    $extraAnswers[$field->name] = is_string($lama)
                        && str_starts_with($lama, 'umkm/extra/')
                        && ! str_contains($lama, '..') ? $lama : null;
                }
            } else {
                $nilai = $extraInput[$field->name] ?? null;
                $extraAnswers[$field->name] = is_scalar($nilai) ? (string) $nilai : null;
            }
        }
        $d['extra_answers'] = $extraAnswers;

        $d = array_intersect_key($d, array_flip([
            'nama_pelaku', 'nama_brand', 'kategori', 'kecamatan', 'no_wa', 'alamat', 'media_sosial',
            'produk', 'cerita_usaha', 'jam_buka', 'legalitas', 'kesiapan', 'tampilkan_kontak',
            'status', 'catatan_admin', 'extra_answers',
        ]));
        $d['legalitas'] = array_values($d['legalitas'] ?? []);
        $d['kesiapan'] = array_values($d['kesiapan'] ?? []);
        $d['setuju_data'] = true;

        return $d;
    }
}
