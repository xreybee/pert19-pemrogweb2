<?php

namespace App\Http\Controllers;

use App\Models\Buku;

class BukuController extends Controller
{
    public function show(string $id)
    {
        $buku = ctype_digit($id) ? Buku::find($id) : null;
        if ($buku === null) {
            abort(404);
        }

        return view('perpus_detail_buku', compact('buku'));
    }
}
