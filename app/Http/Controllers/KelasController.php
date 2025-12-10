<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    public function create(Request $request)
    {
        $validated = $request->validate([
            'nama_kelas' => 'required|string|max:255',
            'guru_id' => 'required|exists:gurus,id',
        ]);

        $kelas = Kelas::create($validated);

        return response()->json([
            'message' => 'Kelas created successfully',
            'data' => $kelas
        ], 201);
    }

    public function read()
    {
        $kelas = Kelas::with('guru')->get();
        return response()->json($kelas);
    }

    public function update(Request $request, $id)
    {
        $kelas = Kelas::find($id);
        if (!$kelas) {
            return response()->json(['message' => 'Kelas not found'], 404);
        }

        $validated = $request->validate([
            'nama_kelas' => 'sometimes|string|max:255',
            'guru_id' => 'sometimes|exists:gurus,id',
        ]);

        $kelas->update($validated);

        return response()->json([
            'message' => 'Kelas updated successfully',
            'data' => $kelas
        ]);
    }

    public function delete($id)
    {
        $kelas = Kelas::find($id);
        if (!$kelas) {
            return response()->json(['message' => 'Kelas not found'], 404);
        }

        $kelas->delete();

        return response()->json(['message' => 'Kelas deleted successfully']);
    }
}
