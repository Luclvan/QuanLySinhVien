<?php

namespace App\Http\Controllers;

use App\Models\Store;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
   /**
     * Hiển thị danh sách phòng (List)
     */
    public function index()
    { 
        // Lấy danh sách phòng, kèm thông tin khách hàng, phân trang 5 dòng/trang
        $products = Product::with('store')->orderBy('id', 'desc')->paginate(5);
        return view('products.index', compact('products'));
    }

    /**
     * Hiển thị form thêm mới (Create)
     */
    public function create()
    {
        // Lấy danh sách khách hàng để hiển thị trong Dropdown
        $stores = Store::all();
        return view('products.create', compact('stores'));
    }

    /**
     * Lưu phòng mới vào CSDL (Store)
     */
    public function store(Request $request)
    {
        // Validate dữ liệu theo yêu cầu đề bài
        $request->validate([
            'name' => 'required|max:20',
            'store_id' => 'required|exists:stores,id',
            'price' => 'required|numeric|min:0.01',
        ]);

        Product::create($request->all());

        return redirect()->route('products.index')
                         ->with('success', 'Product created successfully!');
    }

    /**
     * Hiển thị form sửa (Edit)
     */
    public function edit(Product $product)
    {
        $stores = Store::all();
        return view('products.edit', compact('product', 'stores'));
    }

    /**
     * Cập nhật thông tin phòng (Update)
     */
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|max:20',
            'store_id' => 'required|exists:stores,id',
            'price' => 'required|numeric|min:0.01',
        ]);

        $product->update($request->all());

        return redirect()->route('products.index')
                         ->with('success', 'product updated successfully!');
    }

    /**
     * Xóa phòng (Destroy)
     */
    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('products.index')
                         ->with('success', 'product deleted successfully!');
    }
}
