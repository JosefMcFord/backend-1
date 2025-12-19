<?php

namespace App\Http\Controllers\Api;


use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    // Ambil satu data buku berdasarkan ID
public function show($id) {
    $book = Book::find($id);
    if ($book) {
        return response()->json($book, 200);
    }
    return response()->json(['message' => 'Buku tidak ditemukan'], 404);
}

// Update data buku
public function update(Request $request, $id) {
    $book = Book::find($id);
    if ($book) {
        $book->update($request->all());
        return response()->json(['message' => 'Buku berhasil diupdate', 'data' => $book], 200);
    }
    return response()->json(['message' => 'Buku tidak ditemukan'], 404);
}

// Hapus buku
public function destroy($id) {
    $book = Book::find($id);
    if ($book) {
        $book->delete();
        return response()->json(['message' => 'Buku berhasil dihapus'], 200);
    }
    return response()->json(['message' => 'Buku tidak ditemukan'], 404);
}
}