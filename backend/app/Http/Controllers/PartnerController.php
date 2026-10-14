<?php

namespace App\Http\Controllers;

use App\Http\Requests\IndexPartnerRequest;
use App\Http\Requests\StorePartnerRequest;
use App\Http\Requests\UpdatePartnerRequest;
use App\Http\Resources\PartnerResource;
use App\Models\ActivityLog;
use App\Models\Partner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PartnerController extends Controller
{
        public function index(IndexPartnerRequest $request)
        {

                $query = Partner::query();

                if ($request->filled('type')) {
                        $query->where('type', '=', $request->query('type'));
                }

                if ($request->filled('is_active')) {
                        $query->where('is_active', '=', $request->boolean('is_active'));
                }

                if ($request->filled('country')) {
                        $query->where('country', '=', $request->query('country'));
                }

                if ($request->filled('search')) {
                        $search = '%' . $request->query('search') . '%';

                        $query->whereAny(
                                ['name', 'phone', 'contact_person', 'email', 'city', 'country'],
                                'like',
                                $search
                        );
                }

                $allowedSortFields = ['name', 'contact_person', 'type', 'is_active'];
                $sortField = $request->get('sort_by', 'name');
                if (!in_array($sortField, $allowedSortFields)) {
                        $sortField = 'name';
                }

                $sortOrder = $request->get('sort', 'asc') === 'desc' ? 'desc' : 'asc';
                $query->orderBy($sortField, $sortOrder);

                if ($request->boolean('export')) {
                        abort_if($query->count() > 10000, 422, 'Too many records to export, please narrow your filters.');
                        return PartnerResource::collection($query->get());
                }

                $statsQuery = clone $query;
                $totalPartners = $statsQuery->count();
                $totalCustomers = (clone $statsQuery)->where('type', 'customer')->count();
                $totalSuppliers = (clone $statsQuery)->where('type', 'supplier')->count();

                $perPage = $request->integer('per_page', 20);
                $paginated = $query->paginate($perPage);

                return PartnerResource::collection($paginated)->additional([
                        'meta' => [
                                'stats' => [
                                        'total_partners' => $totalPartners,
                                        'total_customers' => $totalCustomers,
                                        'total_suppliers' => $totalSuppliers,
                                ]
                        ]
                ]);
        }

        public function store(StorePartnerRequest $request)
        {
                $data = $request->validated();
                $partner = Partner::create($data);

                ActivityLog::create([
                        'user_id' => $request->user()?->id ?? 1,
                        'warehouse_id' => null,
                        'action' => 'created',
                        'model_type' => 'Partner',
                        'model_id' => $partner->id,
                        'new_values' => $data,
                        'description' => 'Created partner: ' . $partner->name,
                ]);

                return new PartnerResource($partner);
        }

        public function show(Partner $partner)
        {
                $partner->load(['stockMovements.items', 'orders.orderItems']);

                $partner->orders->loadSum('orderItems as total', DB::raw('quantity * unit_price'));
                return new PartnerResource($partner);
        }

        public function update(UpdatePartnerRequest $request, Partner $partner)
        {
                $data = $request->validated();
                $oldValues = $partner->toArray();
                $partner->update($data);

                ActivityLog::create([
                        'user_id' => $request->user()?->id ?? 1,
                        'warehouse_id' => null,
                        'action' => 'updated',
                        'model_type' => 'Partner',
                        'model_id' => $partner->id,
                        'old_values' => $oldValues,
                        'new_values' => $data,
                        'description' => 'Updated partner: ' . $partner->name,
                ]);

                return new PartnerResource($partner);
        }

        public function destroy(Request $request, Partner $partner)
        {

                $oldValues = $partner->toArray();
                $partner->delete();

                ActivityLog::create([
                        'user_id' => $request->user()?->id ?? 1,
                        'warehouse_id' => null,
                        'action' => 'deleted',
                        'model_type' => 'Partner',
                        'model_id' => $partner->id,
                        'old_values' => $oldValues,
                        'new_values' => null,
                        'description' => 'Deleted partner: ' . $partner->name,
                ]);

                return response()->noContent();
        }
        public function countries()
        {
                $query = Partner::query();
                $query->whereNotNull('country');
                $query->where('country', '!=', '');

                $query->distinct();
                $query->orderBy('country');

                return response()->json([
                        'data' => $query->pluck('country')
                ]);
        }

        public function customers()
        {
                $customers = Partner::query()
                        ->where('type', 'customer')
                        ->orderBy('name')
                        ->get(['id', 'name']);

                return PartnerResource::collection($customers);
        }
}
