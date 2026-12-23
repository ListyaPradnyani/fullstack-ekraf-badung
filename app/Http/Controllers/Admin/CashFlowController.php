<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CashFlow;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CashFlowController extends Controller
{
    private function authorizeSupportAdmin(Request $request): void
    {
        abort_unless($request->user()->support_admin || $request->user()->isAdmin(), 403);
    }

    public function index(Request $request)
    {
        $query = CashFlow::query()->with('creator');

        if ($bulan = $request->query('bulan')) {
            $query->whereMonth('tanggal', $bulan);
        }
        if ($tahun = $request->query('tahun')) {
            $query->whereYear('tanggal', $tahun);
        }
        if ($jenis = $request->query('jenis')) {
            if (in_array($jenis, ['masuk', 'keluar'])) {
                $query->where('jenis', $jenis);
            }
        }
        if ($q = trim((string) $request->query('q', ''))) {
            $query->where('keterangan', 'like', "%{$q}%");
        }

        // Hitung ringkasan total pemasukan dan pengeluaran sesuai filter aktif (sebelum pagination)
        $summaryQuery = clone $query;
        $totalMasuk = (clone $summaryQuery)->where('jenis', 'masuk')->sum('nominal');
        $totalKeluar = (clone $summaryQuery)->where('jenis', 'keluar')->sum('nominal');
        $saldoAkhir = $totalMasuk - $totalKeluar;

        $cashFlows = $query->orderBy('tanggal', 'desc')->orderBy('id', 'desc')->paginate(15)->withQueryString();

        // Hitung saldo berjalan per baris secara akumulatif kronologis jika diperlukan, atau tampilkan per halaman
        // Untuk tabel kas sederhana, kita bisa hitung saldo berjalan
        return view('admin.cash-flows.index', compact('cashFlows', 'totalMasuk', 'totalKeluar', 'saldoAkhir'));
    }

    public function store(Request $request)
    {
        $this->authorizeSupportAdmin($request);

        $validated = $request->validate([
            'tanggal' => ['required', 'date'],
            'jenis' => ['required', 'in:masuk,keluar'],
            'nominal' => ['required', 'numeric', 'min:0.01'],
            'keterangan' => ['required', 'string', 'max:1000'],
        ]);

        $validated['created_by'] = $request->user()->id;

        CashFlow::create($validated);

        return redirect()->route('admin.cash-flows.index')
            ->with('ok', 'Transaksi kas berhasil ditambahkan.');
    }

    public function update(Request $request, CashFlow $cashFlow)
    {
        $this->authorizeSupportAdmin($request);

        $validated = $request->validate([
            'tanggal' => ['required', 'date'],
            'jenis' => ['required', 'in:masuk,keluar'],
            'nominal' => ['required', 'numeric', 'min:0.01'],
            'keterangan' => ['required', 'string', 'max:1000'],
        ]);

        $cashFlow->update($validated);

        return redirect()->route('admin.cash-flows.index')
            ->with('ok', 'Transaksi kas berhasil diperbarui.');
    }

    public function destroy(Request $request, CashFlow $cashFlow)
    {
        $this->authorizeSupportAdmin($request);

        $cashFlow->delete();

        return redirect()->route('admin.cash-flows.index')
            ->with('ok', 'Transaksi kas berhasil dihapus.');
    }

    public function template(Request $request)
    {
        $this->authorizeSupportAdmin($request);

        $filename = 'template_import_uang_kas.csv';
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function () {
            $file = fopen('php://output', 'w');
            // BOM untuk Excel
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            fputcsv($file, ['tanggal', 'jenis', 'nominal', 'keterangan']);
            fputcsv($file, ['2026-01-05', 'masuk', '1500000', 'Bantuan Dana Sponsor A']);
            fputcsv($file, ['2026-01-10', 'keluar', '350000', 'Konsumsi Rapat Koordinasi']);
            
            fclose($file);
        };

        return new StreamedResponse($callback, 200, $headers);
    }

    public function import(Request $request)
    {
        $this->authorizeSupportAdmin($request);

        $request->validate([
            'file' => ['required', 'file', 'mimes:csv,txt,xlsx,xls', 'max:5120'],
        ]);

        $file = $request->file('file');
        $path = $file->getRealPath();

        $rows = [];
        if (($handle = fopen($path, 'r')) !== false) {
            $header = null;
            while (($row = fgetcsv($handle, 1000, ',')) !== false) {
                // Bersihkan BOM jika ada
                if (!$header) {
                    $row[0] = preg_replace('/^\xEF\xBB\xBF/', '', $row[0]);
                    $header = array_map('trim', $row);
                    continue;
                }
                if (count($row) >= 4) {
                    $rows[] = array_combine(
                        ['tanggal', 'jenis', 'nominal', 'keterangan'],
                        array_map('trim', array_slice($row, 0, 4))
                    );
                }
            }
            fclose($handle);
        }

        $berhasil = 0;
        $gagal = 0;

        DB::transaction(function () use ($rows, $request, &$berhasil, &$gagal) {
            foreach ($rows as $r) {
                $tanggal = $r['tanggal'] ?? null;
                $jenis = strtolower($r['jenis'] ?? '');
                if ($jenis === 'pemasukan') $jenis = 'masuk';
                if ($jenis === 'pengeluaran') $jenis = 'keluar';

                $nominal = preg_replace('/[^0-9.]/', '', $r['nominal'] ?? '0');
                $keterangan = $r['keterangan'] ?? '';

                if (!strtotime($tanggal) || !in_array($jenis, ['masuk', 'keluar']) || !is_numeric($nominal) || floatval($nominal) <= 0 || empty($keterangan)) {
                    $gagal++;
                    continue;
                }

                CashFlow::create([
                    'tanggal' => date('Y-m-d', strtotime($tanggal)),
                    'jenis' => $jenis,
                    'nominal' => floatval($nominal),
                    'keterangan' => $keterangan,
                    'created_by' => $request->user()->id,
                ]);
                $berhasil++;
            }
        });

        return redirect()->route('admin.cash-flows.index')
            ->with('ok', "Import selesai: {$berhasil} baris berhasil ditambahkan" . ($gagal > 0 ? ", {$gagal} baris gagal/diabaikan." : "."));
    }

    public function export(Request $request)
    {
        $query = CashFlow::query()->with('creator');

        if ($bulan = $request->query('bulan')) {
            $query->whereMonth('tanggal', $bulan);
        }
        if ($tahun = $request->query('tahun')) {
            $query->whereYear('tanggal', $tahun);
        }
        if ($jenis = $request->query('jenis')) {
            if (in_array($jenis, ['masuk', 'keluar'])) {
                $query->where('jenis', $jenis);
            }
        }
        if ($q = trim((string) $request->query('q', ''))) {
            $query->where('keterangan', 'like', "%{$q}%");
        }

        $items = $query->orderBy('tanggal', 'asc')->orderBy('id', 'asc')->get();

        $filename = 'laporan_uang_kas_' . date('Y-m-d_His') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function () use ($items) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

            fputcsv($file, ['No', 'Tanggal', 'Keterangan', 'Jenis', 'Pemasukan (Debit)', 'Pengeluaran (Kredit)', 'Dibuat Oleh']);
            
            $no = 1;
            $totalMasuk = 0;
            $totalKeluar = 0;

            foreach ($items as $item) {
                $masuk = $item->isMasuk() ? $item->nominal : 0;
                $keluar = $item->isKeluar() ? $item->nominal : 0;
                $totalMasuk += $masuk;
                $totalKeluar += $keluar;

                fputcsv($file, [
                    $no++,
                    $item->tanggal->format('d/m/Y'),
                    $item->keterangan,
                    $item->isMasuk() ? 'Pemasukan' : 'Pengeluaran',
                    $masuk,
                    $keluar,
                    $item->creator?->name ?? '-',
                ]);
            }

            fputcsv($file, []);
            fputcsv($file, ['', '', 'TOTAL PEMASUKAN', '', $totalMasuk, '', '']);
            fputcsv($file, ['', '', 'TOTAL PENGELUARAN', '', '', $totalKeluar, '']);
            fputcsv($file, ['', '', 'SALDO AKHIR', '', $totalMasuk - $totalKeluar, '', '']);

            fclose($file);
        };

        return new StreamedResponse($callback, 200, $headers);
    }
}
