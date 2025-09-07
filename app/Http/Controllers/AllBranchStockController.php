<?php

namespace App\Http\Controllers;

use App\BusinessLocation;
use App\Product;
use App\Utils\ModuleUtil;
use App\Utils\ProductUtil;
use App\Category;
use App\Brands;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class AllBranchStockController extends Controller
{
    /**
     * All Utils instance.
     */
    protected $productUtil;
    protected $moduleUtil;

    /**
     * Constructor
     *
     * @param ProductUtil $productUtil
     * @param ModuleUtil $moduleUtil
     * @return void
     */
    public function __construct(ProductUtil $productUtil, ModuleUtil $moduleUtil)
    {
        $this->productUtil = $productUtil;
        $this->moduleUtil = $moduleUtil;
    }

    /**
     * Display all branch stock view
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if (!auth()->user()->can('product.view_all_branch_stock')) {
            abort(403, 'Unauthorized action.');
        }

        $business_id = request()->session()->get('user.business_id');
        
        // For All Branch Stock, always show ALL business locations regardless of user permissions
        // This is the intended behavior for this specific feature
        $business_locations = BusinessLocation::where('business_id', $business_id)
            ->orderBy('name')
            ->get();

        if (request()->ajax()) {
            
            // Get all products with their stock across all locations
            // For All Branch Stock, show ALL products regardless of user's location permissions
            $query = Product::with(['media'])
                ->leftJoin('brands', 'products.brand_id', '=', 'brands.id')
                ->join('units', 'products.unit_id', '=', 'units.id')
                ->leftJoin('categories as c1', 'products.category_id', '=', 'c1.id')
                ->leftJoin('categories as c2', 'products.sub_category_id', '=', 'c2.id')
                ->leftJoin('tax_rates', 'products.tax', '=', 'tax_rates.id')
                ->join('variations as v', 'v.product_id', '=', 'products.id')
                ->whereNull('v.deleted_at')
                ->where('products.business_id', $business_id)
                ->where('products.type', '!=', 'modifier');

            // No location filtering - show all products for this business

            $products = $query->select(
                'products.id',
                'products.name as product',
                'products.type',
                'c1.name as category',
                'c2.name as sub_category',
                'units.actual_name as unit',
                'brands.name as brand',
                'tax_rates.name as tax',
                'products.sku',
                'products.image',
                'products.enable_stock',
                'products.is_inactive',
                'products.not_for_selling'
            )->groupBy('products.id');

            // Apply filters
            $type = request()->get('type', null);
            if (!empty($type)) {
                $products->where('products.type', $type);
            }

            $category_id = request()->get('category_id', null);
            if (!empty($category_id)) {
                $products->where('products.category_id', $category_id);
            }

            $brand_id = request()->get('brand_id', null);
            if (!empty($brand_id)) {
                $products->where('products.brand_id', $brand_id);
            }

            $active_state = request()->get('active_state', null);
            if ($active_state == 'active') {
                $products->where('products.is_inactive', 0);
            }
            if ($active_state == 'inactive') {
                $products->where('products.is_inactive', 1);
            }

            $datatables = Datatables::of($products)
                ->addColumn('action', function ($row) {
                    $html = '<button type="button" class="btn btn-info btn-xs btn-modal" 
                            data-href="' . action([\App\Http\Controllers\ProductController::class, 'view'], [$row->id]) . '" 
                            data-container=".view_modal">
                            <i class="fa fa-eye"></i> ' . __("messages.view") . '
                        </button>';
                    return $html;
                })
                ->editColumn('product', function ($row) {
                    $product = $row->product;
                    if ($row->type == 'variable') {
                        $product .= ' <i class="fa fa-warning text-warning" title="' . __('lang_v1.variable_product') . '"></i>';
                    }
                    $product .= '<br><small class="text-muted">(' . $row->sku . ')</small>';
                    return $product;
                });

            // Add dynamic stock columns for each location
            foreach ($business_locations as $location) {
                $datatables = $datatables->addColumn('location_' . $location->id, function ($row) use ($location) {
                    // Get stock for this specific product and location
                    $stock = DB::table('variations')
                        ->join('variation_location_details', 'variations.id', '=', 'variation_location_details.variation_id')
                        ->where('variations.product_id', $row->id)
                        ->where('variation_location_details.location_id', $location->id)
                        ->whereNull('variations.deleted_at')
                        ->sum('variation_location_details.qty_available');
                    
                    return $this->productUtil->num_f($stock, false, null, true);
                });
            }

            return $datatables->rawColumns(['action', 'product'])
                ->make(true);
        }

        // Get categories and brands for filters
        $categories = Category::forDropdown($business_id, 'product');
        $brands = Brands::forDropdown($business_id);

        return view('all_branch_stock.index')
            ->with(compact('business_locations', 'categories', 'brands'));
    }
}