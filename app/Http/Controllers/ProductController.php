<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Repositories\ProductRepositoryInterface;
use Illuminate\Support\Facades\Gate;
use Yajra\DataTables\Facades\DataTables;


class ProductController extends Controller
{

    protected $productRepository; // variable / class property to store the instance of ProductRepositoryInterface (blueprint)

    public function __construct(ProductRepositoryInterface $productRepository)
    {
        $this->productRepository = $productRepository; // setting the class property (left of equal sign, the variable declared earlier) to the instance created in the parameter (right of equal sign)
        // Injecting the ProductRepositoryInterface to use its methods
        // Laravel automatically creates an instance of ProductRepository when the route is called (and dependencies are injected)
        // things created in constructor are available in all methods of the class **********************
    }

    public function index(Request $request){
    //    $products = Product::all(); // fetch all products from the database
    //    return view('products.index', ['products' => $products]); // pass the products to the view

        
        if($request->ajax()) {
            $products = $this->productRepository->all(); // returns a query builder now
            return DataTables::of($products)
                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                    $editBtn = '<a href="' . route('product.edit', $row->id) . '" class="btn btn-sm btn-primary">Edit</a>';
                    $deleteBtn = '<form method="POST" action="' . route('product.destroy', $row->id) . '" style="display:inline;">
                                    ' . csrf_field() . method_field('DELETE') . '
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm(\'Are you sure?\')">Delete</button>
                                </form>';
                    return $editBtn . ' ' . $deleteBtn;
            })
            ->rawColumns(['action']) // to allow HTML in the action column to be rendered properly
            ->make(true); // return the DataTables response
        }
        return view('products.index'); // if not an AJAX request, just return the index view
        // $products = $this->productRepository->all(); // fetch all products using the repository - $this refers to the current instance of ProductController that was automatically created by Laravel
        // return view('products.index', ['products' => $products]); // pass the products to the view
    }
    public function create(){
        return view('products.create');
    }
    public function store(Request $request){
        $data = $request->validate([
            'name' => 'required',
            'qty' => 'required|numeric',
            'price' => 'required|decimal:0,2', // min 2 decimal places 
            'description' => 'nullable|string',
        ]);
        $data['user_id'] = auth()->id(); // 👈 add the logged-in user ID
        //$newProduct = Product::create($data); // new instance of Product class (from PRODUCT model, which connects to MySQL database)
        $this->productRepository->create($data); // create a new product using the repository with the validated data from the request
        return redirect(route('product.index')); // redirect to the index route after storing the product
    }
    public function edit(Product $product){
        Gate::authorize('update', $product); // authorize the edit action using the ProductPolicy update function (same authorization logic)
        return view('products.edit', ['product' => $product]); // pass the product to the edit view
    }
    public function update(Product $product, Request $request){

        Gate::authorize('update', $product); // authorize the update action using the ProductPolicy

        $data = $request->validate([
            'name' => 'required',
            'qty' => 'required|numeric',
            'price' => 'required|decimal:0,2', // min 2 decimal places 
            'description' => 'nullable|string',
        ]);

        //$product->update($data); // update the product with the validated data
        $this->productRepository->update($product, $data); // update the product using the repository with the validated data from the request
        return redirect(route('product.index'))->with('Success', 'Product updated successfully'); // redirect to the index route after updating the product
    }
    public function destroy(Product $product){
        //$product->delete(); // delete the product
        Gate::authorize('delete', $product); // authorize the delete action using the ProductPolicy
        $this->productRepository->delete($product); // delete the product using the repository
        return redirect(route('product.index'))->with('Success', 'Product deleted successfully'); // redirect to the index route after deleting the product
    }
}
