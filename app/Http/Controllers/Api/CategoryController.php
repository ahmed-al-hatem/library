<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\ResponseHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // $categories =  Category::all();
        // $categories =  Category::withAvg('books' , 'price')->get();
        $categories =  Category::withCount('books')->get();
        return ResponseHelper::success(' جميع الأصناف', $categories);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:50|unique:categories',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);
        $category = new Category();
        $category->name = $request->name;
        $category->save();

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = "$request->name." . $file->extension();
            Storage::putFileAs('category-images', $file, $filename);
            $category->image = $filename;
            $category->save();
        }

        return ResponseHelper::success("تمت إضافة الصنف", $category);
    }



    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => "required|max:50|unique:categories,name,$id",
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $category = Category::find($id);
        $category->name = $request->name;

        if ($request->hasFile('image')) {
            // delete old image if exists
            if ($category->image) {
                Storage::delete('category-images/' . $category->image);
            }
            $file = $request->file('image');
            $filename = "$request->name." . $file->extension();
            Storage::putFileAs('category-images', $file, $filename);
            $category->image = $filename;
        }

        $category->save();
        return ResponseHelper::success("تم تعديل الصنف", $category);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $category = Category::find($id);

        // Check if category has related books
        if ($category->books()->count() > 0) {
            return ResponseHelper::failed("لا يمكن حذف الصنف لوجود كتب مرتبطة به", null, 400);
        }

        if ($category->image) {
            Storage::delete('category-images/' . $category->image);
        }
        $category->delete();
        return ResponseHelper::success("تم حذف الصنف", $category);
    }
}
