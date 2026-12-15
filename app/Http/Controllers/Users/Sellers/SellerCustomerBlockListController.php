<?php

namespace App\Http\Controllers\Users\Sellers;

use App\Http\Controllers\Controller;
use App\Models\Seller\SellerOrders;
use App\Models\UserBlockedCustomers;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use RealRashid\SweetAlert\Facades\Alert;

class SellerCustomerBlockListController extends Controller
{
    /**
     * Display and filter the authenticated seller's blocked customers list.
     */
    public function index(Request $request)
    {
        $userId = auth()->id();

        $filters = [
            'search' => trim((string) $request->get('search', '')),
            'status' => $request->get('status', 'all'),
        ];

        $query = UserBlockedCustomers::where('user_id', $userId)->latest('id');

        if ($filters['status'] !== 'all' && in_array($filters['status'], ['active', 'inactive'], true)) {
            $query->where('status', $filters['status']);
        }

        if ($filters['search'] !== '') {
            $term = '%' . $filters['search'] . '%';
            $query->where(function ($sub) use ($term) {
                $sub->where('phone', 'like', $term)
                    ->orWhere('ip_address', 'like', $term)
                    ->orWhere('device_fingerprint', 'like', $term)
                    ->orWhere('reason', 'like', $term);
            });
        }

        $blockedCustomers = $query->paginate(15)->withQueryString();

        $stats = [
            'total' => UserBlockedCustomers::where('user_id', $userId)->count(),
            'active' => UserBlockedCustomers::where('user_id', $userId)->where('status', 'active')->count(),
            'inactive' => UserBlockedCustomers::where('user_id', $userId)->where('status', 'inactive')->count(),
        ];

        return view('users.sellers.orders.blocked_customers', compact('blockedCustomers', 'stats', 'filters'));
    }

    /**
     * Store a manually created blocked customer record for the current seller.
     */
    public function store(Request $request)
    {
        $validated = $this->validateBlockedCustomerRequest($request);
        $validated['user_id'] = auth()->id();

        UserBlockedCustomers::create($validated);

        Alert::success(__('dashboard.success'), __('dashboard.blocked_customer_added_success'));

        return redirect()->route('seller.customer-block-list');
    }

    /**
     * Update an existing blocked customer record owned by the current seller.
     */
    public function update(Request $request, $id)
    {
        $blockedCustomer = UserBlockedCustomers::where('user_id', auth()->id())->findOrFail($id);
        $validated = $this->validateBlockedCustomerRequest($request);

        $blockedCustomer->update($validated);

        Alert::success(__('dashboard.success'), __('dashboard.blocked_customer_updated_success'));

        return redirect()->back();
    }

    /**
     * Delete a blocked customer record owned by the current seller.
     */
    public function destroy($id)
    {
        $blockedCustomer = UserBlockedCustomers::where('user_id', auth()->id())->findOrFail($id);
        $blockedCustomer->delete();

        Alert::success(__('dashboard.success'), __('dashboard.blocked_customer_deleted_success'));

        return redirect()->back();
    }

    public function create($order_id)
    {
        $seller = get_seller_data(auth()->user()->tenant_id);
        $order = SellerOrders::where('seller_id', $seller->id)->findOrFail($order_id);
        $ip_address = $order->ip_address;
        $device_fingerprint = $order->device_fingerprint;
        $userId = auth()->id();

        $is_blocked = UserBlockedCustomers::where('user_id', $userId)
            ->where('ip_address', $ip_address)
            ->where('device_fingerprint', $device_fingerprint)
            ->exists();

        if ($is_blocked) {
            UserBlockedCustomers::where('user_id', $userId)
                ->where('ip_address', $ip_address)
                ->where('device_fingerprint', $device_fingerprint)
                ->delete();

            return response()->json([
                'success' => false,
                'status' => 'unblocked',
                'message' => 'The customer is already blocked',
            ]);
        }

        UserBlockedCustomers::create([
            'user_id' => $userId,
            'phone' => $order->phone,
            'ip_address' => $ip_address,
            'device_fingerprint' => $device_fingerprint,
            'reason' => 'تم الحظر من قبل البائع',
            'status' => 'active',
        ]);

        return response()->json([
            'success' => false,
            'status' => 'blocked',
            'message' => 'The customer is not blocked',
        ]);
    }

    // is blocked function
    public function is_blocked($order_id)
    {
        $seller = get_seller_data(auth()->user()->tenant_id);
        $order = SellerOrders::where('seller_id', $seller->id)->findOrFail($order_id);
        $ip_address = $order->ip_address;
        $device_fingerprint = $order->device_fingerprint;

        $is_blocked = UserBlockedCustomers::where('user_id', auth()->id())
            ->where('ip_address', $ip_address)
            ->where('device_fingerprint', $device_fingerprint)
            ->exists();

        if ($is_blocked) {
            return response()->json([
                'success' => true,
                'status' => 'blocked',
                'message' => 'The customer is blocked',
            ]);
        }

        return response()->json([
            'success' => false,
            'status' => 'unblocked',
            'message' => 'The customer is not blocked',
        ]);
    }

    /**
     * Validate blocked customer input and ensure at least one identifier is supplied.
     */
    private function validateBlockedCustomerRequest(Request $request): array
    {
        $validated = $request->validate([
            'phone' => ['nullable', 'string', 'max:30'],
            'ip_address' => ['nullable', 'ip', 'max:45'],
            'device_fingerprint' => ['nullable', 'string', 'max:255'],
            'reason' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        $phone = isset($validated['phone']) ? trim($validated['phone']) : null;
        $ip = isset($validated['ip_address']) ? trim($validated['ip_address']) : null;
        $fingerprint = isset($validated['device_fingerprint']) ? trim($validated['device_fingerprint']) : null;

        if (empty($phone) && empty($ip) && empty($fingerprint)) {
            throw ValidationException::withMessages([
                'phone' => __('dashboard.blocked_customer_identifier_required'),
            ]);
        }

        $validated['phone'] = $phone ?: null;
        $validated['ip_address'] = $ip ?: null;
        $validated['device_fingerprint'] = $fingerprint ?: null;
        $validated['reason'] = isset($validated['reason']) ? trim($validated['reason']) ?: null : null;

        return $validated;
    }
}
