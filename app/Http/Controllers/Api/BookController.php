<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Http\Requests\StoreBookRequest;
use App\Http\Requests\UpdateBookRequest;
use App\ResponseHelper;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $book = Book::with('category', 'authors')->get();
        return ResponseHelper::success(' جميع الكتب', $book);
    }



    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreBookRequest $request)
    {
        $validate = $request->validate([
            'title' => 'required|max:70',
            'ISBN' => 'required|size:13|unique:books,ISBN',
            'price' => 'nullable|numeric|min:0|max:99.99',
            'mortgage' => 'required|numeric|min:0|max:9999.99',
            'authorship_date' => 'nullable|date',
            'category_id' => 'required|exists:categories,id',
            'cover' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'authors' => 'array',
            'authors.*' => 'exists:authors,id',
        ]);

        $book = Book::create($validate);

        if ($request->hasFile('cover')) {
            $file = $request->file('cover');
            $filename = "$request->ISBN." . $file->extension();
            Storage::putFileAs('book-images', $file, $filename);
            $book->cover = $filename;
            $book->save();
        }

        if ($request->has('authors') && is_array($request->authors)) {
            $book->authors()->attach($request->authors);
        }

        return ResponseHelper::success("تمت إضافة الكتاب", $book);
    }

    /**
     * Display the specified resource.
     */
    public function show(Book $book)
    {
        $book = Book::with('category', 'authors')->find($book->id);
        return ResponseHelper::success("تفاصيل الكتاب", $book);
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateBookRequest $request, Book $book)
    {
        $validate = $request->validate([
            'title' => 'sometimes|required|max:70',
            'ISBN' => ['sometimes', 'required', 'size:13', Rule::unique('books', 'ISBN')->ignore($book->id)],
            'price' => 'sometimes|nullable|numeric|min:0|max:99.99',
            'mortgage' => 'sometimes|required|numeric|min:0|max:9999.99',
            'authorship_date' => 'sometimes|nullable|date',
            'category_id' => 'sometimes|required|exists:categories,id',
            'cover' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'authors' => 'array',
            'authors.*' => 'exists:authors,id',
        ]);

        $book->update($validate);

        if ($request->hasFile('cover')) {
            // Delete old cover if exists
            if ($book->cover) {
                Storage::delete('book-images/' . $book->cover);
            }
            $file = $request->file('cover');
            $filename = "$request->ISBN." . $file->extension();
            Storage::putFileAs('book-images', $file, $filename);
            $book->cover = $filename;
            $book->save();
        }

        if ($request->has('authors') && is_array($request->authors)) {
            $book->authors()->sync($request->authors);
        }

        return ResponseHelper::success("تمت تعديل الكتاب", $book);
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Book $book)
    {
        if ($book->cover) {
            Storage::delete('book-images/' . $book->cover);
        }
        $book->delete();
        return ResponseHelper::success("تمت حذف الكتاب", $book);
    }
}
