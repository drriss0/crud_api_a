<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function create(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'nis' => 'required|string|unique:siswas,nis',
            'kelas_id' => 'required|exists:kelas,id',
        ]);

        $siswa = Siswa::create($validated);

        return response()->json([
            'message' => 'Siswa created successfully',
            'data' => $siswa
        ], 201);
    }

    public function read()
    {
        $siswas = Siswa::with('kelas')->get();
        return response()->json($siswas);
    }

    public function update(Request $request, $id)
    {
        $siswa = Siswa::find($id);
        if (!$siswa) {
            return response()->json(['message' => 'Siswa not found'], 404);
        }

        $validated = $request->validate([
            'nama' => 'sometimes|string|max:255',
            'nis' => 'sometimes|string|unique:siswas,nis,' . $id,
            'kelas_id' => 'sometimes|exists:kelas,id',
        ]);

        $siswa->update($validated);

        return response()->json([
            'message' => 'Siswa updated successfully',
            'data' => $siswa
        ]);
    }

    public function delete($id)
    {
        $siswa = Siswa::find($id);
        if (!$siswa) {
            return response()->json(['message' => 'Siswa not found'], 404);
        }

        $siswa->delete();

        return response()->json(['message' => 'Siswa deleted successfully']);
    }
}
