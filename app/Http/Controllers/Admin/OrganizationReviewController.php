<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Organization_Reviews;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class OrganizationReviewController extends Controller
{
    /** Columns the list can be sorted by. */
    private const SORTABLE = ['description', 'created_at', 'organization_id', 'created_by_user_id', 'status'];

    public function index(Request $request): View
    {
        $sort = in_array($request->query('sort'), self::SORTABLE, true) ? $request->query('sort') : null;
        $direction = $request->query('direction') === 'asc' ? 'asc' : 'desc';
        $search = trim((string) $request->query('search', ''));

        $reviews = Organization_Reviews::query()
            ->with(['organization', 'user'])
            ->when($search !== '', fn ($query) => $query->where('description', 'like', "%{$search}%"))
            ->when($sort, fn ($query) => $query->orderBy($sort, $direction), fn ($query) => $query->latest('id'))
            ->paginate(50)
            ->withQueryString();

        return view('admin.reviews.index', compact('reviews', 'sort', 'direction', 'search'));
    }

    public function edit(Organization_Reviews $review): View
    {
        $remarks = json_decode((string) $review->remarks, true);

        return view('admin.reviews.edit', [
            'review' => $review,
            'remark' => is_array($remarks) ? ($remarks[0]['remark'] ?? '') : '',
            'corruption' => json_decode((string) $review->meta_data, true) ?: [],
        ]);
    }

    public function update(Request $request, Organization_Reviews $review): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:0,1'],
            'remarks' => ['nullable', 'string', 'max:5000'],
        ]);

        // Same remarks structure the EasyPanel screen wrote:
        // user id, remark, datetime, flag [normal/alert, on/off], file uploads.
        $review->update([
            'status' => $data['status'],
            'reviewer_id' => $request->user()->id,
            'remarks' => json_encode([[
                'user' => $request->user()->id,
                'remark' => $data['remarks'] ?? '',
                'datetime' => Carbon::now(),
                'flag' => ['normal', 'off'],
                'fileuploads' => null,
            ]]),
        ]);

        return redirect()->route('admin.organization-reviews.edit', $review)->with('status', 'Review updated.');
    }

    public function destroy(Organization_Reviews $review): RedirectResponse
    {
        $review->delete();

        return redirect()->route('admin.organization-reviews.index')->with('status', 'Review deleted.');
    }
}
