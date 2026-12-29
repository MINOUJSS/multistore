<?php

namespace App\Http\Controllers\Admins\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserBlockedCustomers;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use RealRashid\SweetAlert\Facades\Alert;

class BlockedCustomersController extends Controller
{
    /**
     * Display all user-blocked customer rules across sellers and suppliers with filters and KPIs.
     */
    public function index(Request $request)
    {
        $filters = [
            'search' => trim((string) $request->get('search', '')),
            'status' => (string) $request->get('status', 'all'),
            'user_type' => (string) $request->get('user_type', 'all'),
            'user_id' => (string) $request->get('user_id', 'all'),
        ];

        $query = UserBlockedCustomers::with(['user.seller', 'user.supplier'])->latest('id');

        if ($filters['status'] !== 'all' && in_array($filters['status'], ['active', 'inactive'], true)) {
            $query->where('status', $filters['status']);
        }

        if ($filters['user_type'] !== 'all' && in_array($filters['user_type'], ['seller', 'supplier'], true)) {
            $userType = $filters['user_type'];
            $query->whereHas('user', function ($q) use ($userType) {
                $q->where('type', $userType);
            });
        }

        if ($filters['user_id'] !== 'all' && ctype_digit($filters['user_id'])) {
            $query->where('user_id', (int) $filters['user_id']);
        }

        if ($filters['search'] !== '') {
            $term = '%'.$filters['search'].'%';
            $query->where(function ($sub) use ($term) {
                $sub->where('phone', 'like', $term)
                    ->orWhere('ip_address', 'like', $term)
                    ->orWhere('device_fingerprint', 'like', $term)
                    ->orWhere('reason', 'like', $term)
                    ->orWhereHas('user', function ($uq) use ($term) {
                        $uq->where('name', 'like', $term)
                            ->orWhere('email', 'like', $term)
                            ->orWhereHas('seller', fn ($sq) => $sq->where('store_name', 'like', $term))
                            ->orWhereHas('supplier', fn ($spq) => $spq->where('store_name', 'like', $term));
                    });
            });
        }

        $blockedCustomers = $query->paginate(15)->withQueryString();

        $stats = [
            'total' => UserBlockedCustomers::count(),
            'active' => UserBlockedCustomers::where('status', 'active')->count(),
            'inactive' => UserBlockedCustomers::where('status', 'inactive')->count(),
            'unique_stores' => UserBlockedCustomers::distinct('user_id')->count('user_id'),
            'seller_blocks' => UserBlockedCustomers::whereHas('user', fn ($q) => $q->where('type', 'seller'))->count(),
            'supplier_blocks' => UserBlockedCustomers::whereHas('user', fn ($q) => $q->where('type', 'supplier'))->count(),
        ];

        $storeOwners = User::with(['seller:id,tenant_id,store_name', 'supplier:id,tenant_id,store_name'])
            ->whereIn('type', ['seller', 'supplier'])
            ->orderBy('name')
            ->get(['id', 'name', 'email', 'type', 'tenant_id']);

        return view('admins.admin.blocked_customers.index', compact('blockedCustomers', 'stats', 'filters', 'storeOwners'));
    }

    /**
     * Store a new blocked customer rule assigned to a seller or supplier user.
     */
    public function store(Request $request)
    {
        $validated = $this->validateBlockedCustomerRequest($request);

        UserBlockedCustomers::create($validated);

        Alert::success('نجاح', 'تمت إضافة قيد حظر الزبون بنجاح.');

        return redirect()->route('admin.blocked_customers.index');
    }

    /**
     * Update an existing blocked customer rule from the admin dashboard.
     */
    public function update(Request $request, int $id)
    {
        $blockedCustomer = UserBlockedCustomers::findOrFail($id);
        $validated = $this->validateBlockedCustomerRequest($request);

        $blockedCustomer->update($validated);

        Alert::success('نجاح', 'تم تحديث بيانات قيد الحظر بنجاح.');

        return redirect()->back();
    }

    /**
     * Toggle active/inactive status of a blocked customer rule.
     */
    public function toggleStatus(int $id)
    {
        $blockedCustomer = UserBlockedCustomers::findOrFail($id);
        $blockedCustomer->status = $blockedCustomer->status === 'active' ? 'inactive' : 'active';
        $blockedCustomer->save();

        Alert::success('نجاح', 'تم تحديث حالة الحظر بنجاح.');

        return redirect()->back();
    }

    /**
     * Delete a blocked customer rule permanently.
     */
    public function destroy(int $id)
    {
        $blockedCustomer = UserBlockedCustomers::findOrFail($id);
        $blockedCustomer->delete();

        Alert::success('نجاح', 'تم حذف قيد الحظر بنجاح.');

        return redirect()->back();
    }

    /**
     * Validate admin blocked customer input and require at least one blocking identifier.
     */
    private function validateBlockedCustomerRequest(Request $request): array
    {
        $validated = $request->validate([
            'user_id' => ['required', 'integer', 'exists:users,id'],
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
                'phone' => 'يجب إدخال معرف واحد على الأقل للحظر (رقم الهاتف أو عنوان IP أو بصمة الجهاز).',
            ]);
        }

        $validated['phone'] = $phone ?: null;
        $validated['ip_address'] = $ip ?: null;
        $validated['device_fingerprint'] = $fingerprint ?: null;
        $validated['reason'] = isset($validated['reason']) ? (trim($validated['reason']) ?: null) : null;

        return $validated;
    }
}
