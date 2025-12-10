<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use Illuminate\Http\Request;

class GuruController extends Controller
{
    public function create(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'nip' => 'required|string|unique:gurus,nip',
        ]);

        $guru = Guru::create($validated);

        return response()->json([
            'message' => 'Guru created successfully',
            'data' => $guru
        ], 201);
    }

    public function read()
    {
        $gurus = Guru::all();
        return response()->json($gurus);
    }

    public function update(Request $request, $id)
    {
        $guru = Guru::find($id);
        if (!$guru) {
            return response()->json(['message' => 'Guru not found'], 404);
        }

        $validated = $request->validate([
            'nama' => 'sometimes|string|max:255',
            'nip' => 'sometimes|string|unique:gurus,nip,' . $id,
        ]);

        $guru->update($validated);

        return response()->json([
            'message' => 'Guru updated successfully',
            'data' => $guru
        ]);
    }

    public function delete($id)
    {
        $guru = Guru::find($id);
        if (!$guru) {
            return response()->json(['message' => 'Guru not found'], 404);
        }

        $guru->delete();

        return response()->json(['message' => 'Guru deleted successfully']);
    }
}
