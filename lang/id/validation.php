<?php

return [
    'required' => ':attribute wajib diisi.',
    'string' => ':attribute harus berupa teks.',
    'email' => ':attribute harus berupa alamat email yang valid.',
    'unique' => ':attribute sudah digunakan.',
    'in' => 'Pilihan :attribute tidak valid.',
    'integer' => ':attribute harus berupa bilangan bulat.',
    'numeric' => ':attribute harus berupa angka.',
    'max' => [
        'string' => ':attribute maksimal :max karakter.',
        'numeric' => ':attribute maksimal :max.',
    ],
    'min' => [
        'string' => ':attribute minimal :min karakter.',
        'numeric' => ':attribute minimal :min.',
    ],
    'between' => [
        'numeric' => ':attribute harus antara :min dan :max.',
    ],
    'attributes' => [
        'name' => 'Nama',
        'email' => 'Email',
        'password' => 'Kata sandi',
        'role' => 'Peran',
        'nim' => 'NIM',
        'nama' => 'Nama mahasiswa',
        'jurusan' => 'Jurusan',
        'ipk' => 'IPK',
        'kode_buku' => 'Kode buku',
        'judul_buku' => 'Judul buku',
        'penulis' => 'Penulis',
        'stok' => 'Stok',
    ],
];
