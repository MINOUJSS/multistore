<?php

namespace App\Http\Controllers\Users\Sellers;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\UserCategoriesCoupons;
use App\Models\userCoupons;
use App\Models\UserStoreCategory;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SellerCategoriesCouponsController extends Controller
{
    /**
     * Build a query for categories belonging to the given seller.
     */
    private function sellerCategoriesQuery($user)
    {
        $storeCategoryIds = UserStoreCategory::where('user_id', $user->id)->pluck('category_id');
        $slugPrefix = !empty($user->tenant_id) ? tenant_to_slug($user->tenant_id).'-%' : null;

        return Category::query()->where(function ($query) use ($slugPrefix, $storeCategoryIds) {
            if ($slugPrefix !== null) {
                $query->where('slug', 'like', $slugPrefix);
            }

            if ($storeCategoryIds->isNotEmpty()) {
                $slugPrefix !== null
                    ? $query->orWhereIn('id', $storeCategoryIds)
                    : $query->whereIn('id', $storeCategoryIds);
            } elseif ($slugPrefix === null) {
                $query->whereRaw('1 = 0');
            }
        });
    }

    /**
     * عرض نموذج ربط كوبون بقسم.
     */
    public function index()
    {
        $user = auth()->user();

        $coupons = userCoupons::where('user_id', $user->id)
            ->where('is_active', true)
            ->get();

        $categories = $this->sellerCategoriesQuery($user)->get();

        $linkedCategories = UserCategoriesCoupons::with(['coupon', 'category'])
            ->whereHas('coupon', fn ($query) => $query->where('user_id', $user->id))
            ->whereIn('category_id', $categories->pluck('id'))
            ->latest()
            ->get();

        return view('users.sellers.coupons.categories-coupons.index', compact('coupons', 'categories', 'linkedCategories'));
    }

    /**
     * حفظ الربط بين الكوبون والقسم.
     */
    public function store(Request $request)
    {
        $user = auth()->user();
        $sellerCategoryIds = $this->sellerCategoriesQuery($user)->pluck('id')->all();

        $request->validate([
            'coupon_id' => [
                'required',
                Rule::exists('user_coupons', 'id')->where('user_id', $user->id),
            ],
            'category_id' => [
                'required',
                Rule::exists('categories', 'id'),
                Rule::in($sellerCategoryIds),
            ],
        ]);

        // منع التكرار
        $exists = UserCategoriesCoupons::where('coupon_id', $request->coupon_id)
            ->where('category_id', $request->category_id)
            ->exists();

        if ($exists) {
            return redirect()->back()->with('warning', '⚠️ هذا القسم مرتبط بالفعل بهذا الكوبون.');
        }

        // إنشاء الربط
        UserCategoriesCoupons::create([
            'coupon_id' => $request->coupon_id,
            'category_id' => $request->category_id,
        ]);

        return redirect()->back()->with('success', '✅ تم ربط الكوبون بالقسم بنجاح.');
    }

    /**
     * حذف الربط بين الكوبون والقسم.
     */
    public function destroy($id)
    {
        $user = auth()->user();

        $link = UserCategoriesCoupons::whereHas('coupon', fn ($query) => $query->where('user_id', $user->id))
            ->findOrFail($id);
        $link->delete();

        return redirect()->back()->with('success', '🗑️ تم حذف الربط بنجاح.');
    }
}
