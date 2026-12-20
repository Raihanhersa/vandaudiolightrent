<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Operator;
use App\Notifications\OperatorTerdaftar;
use Illuminate\Support\Facades\Notification;

class OperatorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
  public function index(Request $request)
{
    $data['dataOperator'] = Operator::filter($request)
        ->search($request)
        ->orderBy('operator_id', 'desc')
        ->paginate(10)
        ->withQueryString();

    return view('admin.operator.index', $data);
}

public function create()
{
    return view('admin.operator.create');
}

public function store(Request $request)
{
    $request->validate([
        'nama_operator'     => 'required|max:100',
        'email'             => 'required|email|unique:operator,email',
        'no_telepon'        => 'required|numeric',
        'spesialisasi'      => 'required|in:Sound System,Videotron,Lighting,Semua',
        'tanggal_bergabung' => 'required|date',
        'status'            => 'required|in:aktif,nonaktif',
    ], $this->pesan());

    $operator = Operator::create([
        'nama_operator'     => $request->nama_operator,
        'email'             => $request->email,
        'no_telepon'        => $request->no_telepon,
        'spesialisasi'      => $request->spesialisasi,
        'tanggal_bergabung' => $request->tanggal_bergabung,
        'status'            => $request->status,
    ]);

    $pesan = 'Penambahan Data Berhasil!';

    // EMAIL 2 (kondisi custom): operator baru ditambahkan admin -> email ke operator
    try {
        Notification::route('mail', $operator->email)
            ->notify(new OperatorTerdaftar($operator));
        $pesan .= ' Email pemberitahuan sudah dikirim ke operator.';
    } catch (\Throwable $e) {
        report($e);
        $pesan .= ' (Email ke operator gagal dikirim.)';
    }

    return redirect()->route('admin.operator.index')->with('success', $pesan);
}
public function edit(string $id)
{
    $data['dataOperator'] = Operator::findOrFail($id);
    return view('admin.operator.edit', $data);
}

public function update(Request $request, string $id)
{
    $request->validate([
        'nama_operator'     => 'required|max:100',
        'email'             => 'required|email|unique:operator,email,' . $id . ',operator_id',
        'no_telepon'        => 'required|numeric',
        'spesialisasi'      => 'required|in:Sound System,Videotron,Lighting,Semua',
        'tanggal_bergabung' => 'required|date',
        'status'            => 'required|in:aktif,nonaktif',
    ], $this->pesan());

    $operator = Operator::findOrFail($id);
    $operator->nama_operator     = $request->nama_operator;
    $operator->email             = $request->email;
    $operator->no_telepon        = $request->no_telepon;
    $operator->spesialisasi      = $request->spesialisasi;
    $operator->tanggal_bergabung = $request->tanggal_bergabung;
    $operator->status            = $request->status;
    $operator->save();

    return redirect()->route('admin.operator.index')
        ->with('success', 'Perubahan Data Berhasil!');
}

public function destroy(string $id)
{
    Operator::findOrFail($id)->delete();

    return redirect()->route('admin.operator.index')
        ->with('success', 'Hapus Data Berhasil!');
}

private function pesan(): array
{
    return [
        'nama_operator.required'     => 'Nama operator wajib diisi.',
        'nama_operator.max'          => 'Nama operator maksimal 100 karakter.',
        'email.required'             => 'Email wajib diisi.',
        'email.email'                => 'Format email tidak valid.',
        'email.unique'               => 'Email sudah dipakai operator lain.',
        'no_telepon.required'        => 'No. telepon wajib diisi.',
        'no_telepon.numeric'         => 'No. telepon harus berupa angka.',
        'spesialisasi.required'      => 'Spesialisasi wajib dipilih.',
        'spesialisasi.in'            => 'Spesialisasi tidak valid.',
        'tanggal_bergabung.required' => 'Tanggal bergabung wajib diisi.',
        'tanggal_bergabung.date'     => 'Tanggal bergabung harus berupa tanggal.',
        'status.required'            => 'Status wajib dipilih.',
        'status.in'                  => 'Status tidak valid.',
    ];
}
}
