<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class BukuApiController extends Controller
{
    public function index(): JsonResponse
    {
        $items = Buku::orderBy('id')->get();

        return response()->json([
            'status' => true,
            'pesan' => 'Daftar buku berhasil diambil.',
            'jumlah_data' => $items->count(),
            'data' => $items,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        return $this->save($request, new Buku, 201);
    }

    public function show(string $id): JsonResponse
    {
        $item = $this->find($id);
        if ($item === null) {
            return $this->notFound();
        }

        return response()->json(['status' => true, 'pesan' => 'Detail buku ditemukan.', 'data' => $item]);
    }

    public function update(Request $request, string $id): JsonResponse
    {
        $item = $this->find($id);
        if ($item === null) {
            return $this->notFound();
        }

        return $this->save($request, $item, 200);
    }

    public function destroy(string $id): JsonResponse
    {
        $item = $this->find($id);
        if ($item === null) {
            return $this->notFound();
        }

        $item->delete();

        return response()->json(['status' => true, 'pesan' => 'Data berhasil dihapus.', 'data' => null]);
    }

    private function find(string $id): ?Buku
    {
        return ctype_digit($id) ? Buku::find($id) : null;
    }

    private function notFound(): JsonResponse
    {
        return response()->json(['status' => false, 'pesan' => 'Data buku tidak ditemukan.', 'data' => null], 404);
    }

    private function save(Request $request, Buku $item, int $status): JsonResponse
    {
        $unique = Rule::unique('bukus', 'kode_buku');
        if ($item->exists) {
            $unique->ignore($item);
        }

        $presence = $request->isMethod('PATCH') ? 'sometimes|required' : 'required';
        $validator = Validator::make($request->all(), [
            'kode_buku' => [$presence, 'string', 'max:255', $unique],
            'judul_buku' => "$presence|string|max:255",
            'penulis' => "$presence|string|max:255",
            'stok' => "$presence|integer|min:0|max:4294967295",
        ]);

        try {
            $stok = $request->input('stok');
            if ($stok !== null && !is_int($stok) && !is_string($stok)) {
                throw new \Exception('Stok harus berupa bilangan bulat.');
            }

            if ($validator->errors()->has('stok')) {
                throw new \Exception($validator->errors()->first('stok'));
            }
        } catch (\Exception $exception) {
            Log::error('Stok buku tidak valid.', ['buku_id' => $item->getKey(), 'metode' => $request->method()]);

            $errors = $validator->errors();
            if (!$errors->has('stok')) {
                $errors->add('stok', $exception->getMessage());
            }

            return $this->invalid($errors->toArray());
        }

        if ($validator->errors()->any()) {
            return $this->invalid($validator->errors()->toArray());
        }

        try {
            $item->fill($validator->validated())->save();
        } catch (UniqueConstraintViolationException) {
            Log::error('Kode buku duplikat saat penyimpanan.', ['buku_id' => $item->getKey()]);

            return $this->invalid(['kode_buku' => ['Kode buku sudah digunakan.']]);
        }

        return response()->json([
            'status' => true,
            'pesan' => $status === 201 ? 'Data berhasil ditambahkan.' : 'Data berhasil diperbarui.',
            'data' => $item->refresh(),
        ], $status);
    }

    private function invalid(array $errors): JsonResponse
    {
        return response()->json([
            'status' => false,
            'pesan' => 'Validasi gagal. Periksa data yang dikirim.',
            'data' => null,
            'errors' => $errors,
        ], 422);
    }
}
