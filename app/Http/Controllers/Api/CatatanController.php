<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Catatan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class CatatanController extends Controller
{
    // GET /api/catatan
    public function index(): JsonResponse
    {
        $catatan = Catatan::orderByDesc('tanggal')->orderByDesc('id')->get();

        return response()->json(['data' => $catatan]);
    }

    // GET /api/catatan/{id}
    public function show(Catatan $catatan): JsonResponse
    {
        return response()->json(['data' => $catatan]);
    }

    // POST /api/catatan
    public function store(Request $request): JsonResponse
    {
        $catatan = Catatan::create($this->validasi($request));

        return response()->json([
            'message' => 'Catatan berhasil ditambahkan',
            'data' => $catatan,
        ], 201);
    }

    // PUT /api/catatan/{id}
    public function update(Request $request, Catatan $catatan): JsonResponse
    {
        $catatan->update($this->validasi($request));

        return response()->json([
            'message' => 'Catatan berhasil diperbarui',
            'data' => $catatan,
        ]);
    }

    // DELETE /api/catatan/{id}
    public function destroy(Catatan $catatan): Response
    {
        $catatan->delete();

        return response()->noContent();
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'judul' => 'required|string|max:100',
            'isi' => 'required|string',
            'tanggal' => 'required|date_format:Y-m-d',
            'kategori' => 'required|in:Kuliah,Tugas,Pribadi,Lainnya',
        ]);
    }
}