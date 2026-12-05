<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SubsidiaryCompany;
use App\Models\SubsidiaryEnquiry;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SubsidiaryEnquiryController extends Controller
{
    public const STATUSES = ['new', 'in_progress', 'resolved', 'closed'];

    public function __construct()
    {
        $this->middleware(['auth', 'permission:manage_company_enquiries']);
    }

    public function index(Request $request)
    {
        $query = SubsidiaryEnquiry::with('company')->latest();

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('subject', 'like', "%{$search}%")
                    ->orWhere('message', 'like', "%{$search}%")
                    ->orWhereHas('company', function ($cq) use ($search) {
                        $cq->where('name', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('company_id')) {
            $query->where('subsidiary_company_id', $request->company_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('date_from') && $request->filled('date_to')) {
            $query->whereDate('created_at', '>=', $request->date_from)
                  ->whereDate('created_at', '<=', $request->date_to);
        } elseif ($request->filled('date_from')) {
            $query->whereDate('created_at', '=', $request->date_from);
        } elseif ($request->filled('date_to')) {
            $query->whereDate('created_at', '=', $request->date_to);
        }

        $enquiries = $query->paginate(20)->withQueryString();
        $companies = SubsidiaryCompany::orderBy('name')->get(['id', 'name']);
        $statusCounts = SubsidiaryEnquiry::selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        return view('backend.subsidiaries.enquiries', compact(
            'enquiries',
            'companies',
            'statusCounts'
        ));
    }

    public function update(Request $request, SubsidiaryEnquiry $subsidiaryEnquiry)
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(self::STATUSES)],
            'admin_notes' => ['nullable', 'string', 'max:5000'],
        ]);

        $subsidiaryEnquiry->update($validated);

        flash(trans('messages.updated_msg'))->success();
        return back();
    }

    public function destroy(SubsidiaryEnquiry $subsidiaryEnquiry)
    {
        $subsidiaryEnquiry->delete();

        flash(trans('messages.deleted_msg'))->success();
        return back();
    }
}
