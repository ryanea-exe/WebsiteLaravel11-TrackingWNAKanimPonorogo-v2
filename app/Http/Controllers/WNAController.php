<?php

namespace App\Http\Controllers;

use App\Models\Wna;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WNAController extends Controller
{
    public function index()
    {
        $wna = WNA::latest()->get();

        return view('pages.wna.index', compact('wna'));
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xls,xlsx'
        ]);

        $file = $request->file('file');
        $data = \Maatwebsite\Excel\Facades\Excel::toArray([], $file);
        $rows = $data[0];

        \DB::beginTransaction();

        try {

            $success = 0;
            $skipped = 0;

            foreach ($rows as $index => $row) {

                // skip kosong
                if (empty(array_filter($row))) {
                    $skipped++;
                    \Log::info("Skip: kosong", $row);
                    continue;
                }

                // 🔴 skip header (lebih aman)
                if (
                    isset($row[1]) &&
                    in_array(strtoupper(trim($row[1])), ['NAMA LENGKAP', 'NAMA'])
                ) {
                    $skipped++;
                    continue;
                }

                $nama = $this->clean($row[1] ?? null);
                $paspor = $this->clean($row[5] ?? null);

                // skip data tidak valid
                if (!$nama || !$paspor) {
                    $skipped++;
                    \Log::info("Skip: nama/paspor kosong", $row);
                    continue;
                }

                // skip duplikat
                if (Wna::where('no_paspor', $paspor)->exists()) {
                    $skipped++;
                    \Log::info("Skip: duplikat paspor {$paspor}");
                    continue;
                }

                Wna::create([
                    'no_paspor' => $paspor,
                    'nama_lengkap' => $nama,
                    'jenis_kelamin' => $this->clean($row[2] ?? null),
                    'tempat_lahir' => $this->clean($row[3] ?? null),
                    'tanggal_lahir' => $this->formatDate($row[4] ?? null),
                    'kewarganegaraan' => $this->clean($row[6] ?? null),
                    'jenis' => $this->clean($row[7] ?? null),
                    'masa_berlaku_dokim' => $this->formatDate($row[8] ?? null),
                    'tujuan' => $this->clean($row[9] ?? null),
                    'alamat' => $this->clean($row[10] ?? null),
                    'kabupaten' => $this->formatKabupaten($row[11] ?? null),
                    'nama_penjamin' => $this->clean($row[12] ?? null),
                    'alamat_penjamin' => $this->clean($row[13] ?? null),
                    'keterangan' => $this->clean($row[14] ?? null),
                ]);

                $success++;
            }

            \DB::commit();

            return back()->with('success', "Import selesai: $success berhasil, $skipped di-skip");

        } catch (\Exception $e) {

            \DB::rollBack();

            return back()->with('error', 'Import gagal: '.$e->getMessage());
        }
    }

    private function formatDate($value)
    {
        if (!$value) return null;

        try {
            return \Carbon\Carbon::parse($value)->format('Y-m-d');
        } catch (\Exception $e) {
            return null;
        }
    }

    private function formatKabupaten($value)
    {
        $value = $this->clean($value);

        if (!$value) return null;

        $value = strtoupper($value);

        if (str_contains($value, 'PONOROGO')) {
            return 'Ponorogo';
        }

        if (str_contains($value, 'TRENGGALEK')) {
            return 'Trenggalek';
        }

        if (str_contains($value, 'PACITAN')) {
            return 'Pacitan';
        }

        return null; // kalau tidak cocok
    }

    private function clean($value)
    {
        if (!$value) return null;

        $value = trim($value);

        if ($value == '-' || $value == '') {
            return null;
        }

        return $value;
    }

    public function store(Request $request)
    {
        $request->validate([
            'no_paspor' => 'required',
            'nama_lengkap' => 'required',
            'jenis_kelamin' => 'required',
        ]);

        WNA::create($request->all());

        return redirect()->route('pages.wna.index')
            ->with('success', 'Data WNA berhasil ditambahkan');
    }
}