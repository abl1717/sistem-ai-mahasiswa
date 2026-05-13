<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PrediksiAI;

class PrediksiController extends Controller
{
    public function index()
    {
        $total = PrediksiAI::count();

        $sangatAktif = PrediksiAI::where('label', 'Pengguna AI Sangat Aktif')->count();
        $aktif = PrediksiAI::where('label', 'Pengguna AI Aktif')->count();
        $moderat = PrediksiAI::where('label', 'Pengguna AI Dasar')->count();

        return view('home', compact('total', 'sangatAktif', 'aktif', 'moderat'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'jenis_kelamin' => 'required',
            'jurusan' => 'required',
            'generasi' => 'required',
            'frekuensi_ai' => 'required',
            'tingkat_bantuan_ai' => 'required',
            'jenis_ai' => 'required',
            'waktu_ai' => 'required',
        ]);

        $label = $this->klasifikasi(
            $request->frekuensi_ai,
            $request->tingkat_bantuan_ai,
            $request->jenis_ai,
            $request->waktu_ai
        );

        PrediksiAI::create([
            'nama' => $request->nama,
            'jenis_kelamin' => $request->jenis_kelamin,
            'jurusan' => $request->jurusan,
            'generasi' => $request->generasi,
            'frekuensi_ai' => $request->frekuensi_ai,
            'tingkat_bantuan_ai' => $request->tingkat_bantuan_ai,
            'jenis_ai' => $request->jenis_ai,
            'waktu_ai' => $request->waktu_ai,
            'label' => $label,
        ]);

        return redirect()->route('home')->with('hasil', $label);
    }

    private function klasifikasi($frekuensi_ai, $tingkat_bantuan_ai, $jenis_ai, $waktu_ai)
    {
        if ($frekuensi_ai == 'Sangat Sering') {
            return 'Pengguna AI Sangat Aktif';
        }

        if ($frekuensi_ai == 'Sering' && $tingkat_bantuan_ai == 'Sangat membantu') {
            return 'Pengguna AI Aktif';
        }

        if ($jenis_ai == 'ChatGPT' && $tingkat_bantuan_ai == 'Sangat membantu') {
            return 'Pengguna AI Aktif';
        }

        return 'Pengguna AI Dasar';
    }
}
