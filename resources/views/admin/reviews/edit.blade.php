@extends('admin.layout')

@section('title', 'Review an organization review')

@php
    // Scores are stored as 0-100; these bands match the old EasyPanel screen.
    $quality = function ($value) {
        return match (true) {
            $value === null => '',
            $value <= 25 => 'Poor',
            $value <= 50 => 'Acceptable',
            $value <= 75 => 'Satisfactory',
            default => 'Excellent',
        };
    };
    $corruptionLabel = function ($value) {
        return match (true) {
            $value === null => '',
            $value <= 0 => 'Not corrupt',
            $value <= 50 => 'Slightly Corrupt or Corrupt',
            $value <= 75 => 'Corrupt or Highly Corrupt',
            default => 'Extremely Corrupt',
        };
    };
    $levels = array_keys(array_filter([
        'administration' => ($corruption['admin'] ?? 0) > 0,
        'executive' => ($corruption['executive'] ?? 0) > 0,
        'political' => ($corruption['political'] ?? 0) > 0,
    ]));
    $yesNo = fn ($value) => (int) $value === 1 ? 'Yes' : 'No';
    $status = (string) old('status', (int) $review->status);
@endphp

@section('content')
<div class="card">
    <div class="card-header p-0">
        <h3 class="card-title px-4 pt-4">Organization review</h3>
        <div class="px-2 mt-2">
            <ul class="breadcrumb mt-3 py-3 px-4 rounded" style="background-color: #e9ecef!important;">
                <li class="breadcrumb-item"><a href="{{ route('admin.home') }}" class="text-decoration-none">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.organization-reviews.index') }}" class="text-decoration-none">Organization reviews</a></li>
                <li class="breadcrumb-item active">Review</li>
            </ul>
        </div>
    </div>

    <form method="post" action="{{ route('admin.organization-reviews.update', $review) }}">
        @csrf
        @method('PUT')

        <div class="card-body">
            <div class="detail-row"><span class="label">Reviewed by</span><span>{{ $review->user?->name }}</span></div>
            <div class="detail-row"><span class="label">Review of</span><span>{{ $review->organization?->title }}</span></div>
            <div class="detail-row"><span class="label">Description</span><span>{{ $review->description }}</span></div>
            <div class="detail-row"><span class="label">Date/s</span><span>{{ $review->date_from }} - {{ $review->date_to }}</span></div>
            <div class="detail-row"><span class="label">Officers</span><span>{{ $review->officers }}</span></div>
            <div class="detail-row"><span class="label">Service sought</span><span>{{ $review->service_requested }}</span></div>
            <div class="detail-row"><span class="label">Service received</span><span>{{ $review->service_recieved }}</span></div>
            <div class="detail-row"><span class="label">Service quality</span><span>{{ $quality($review->service_quality) }}</span></div>
            <div class="detail-row"><span class="label">Process clarity</span><span>{{ $quality($review->process_clarity) }}</span></div>
            <div class="detail-row"><span class="label">Efficiency and timeliness</span><span>{{ $quality($review->efficiency_timeliness) }}</span></div>
            <div class="detail-row">
                <span class="label">Corruption score</span>
                <span>
                    {{ $corruptionLabel($review->bribery_corruption) }}
                    @if ($levels)
                        | <i>Corruption at: {{ implode(', ', $levels) }} level.</i>
                    @endif
                </span>
            </div>
            <div class="detail-row"><span class="label">Total days taken for work</span><span>{{ $review->no_days }}</span></div>
            <div class="detail-row"><span class="label">Reference no.</span><span>{{ $review->reference_no }}</span></div>
            <div class="detail-row"><span class="label">Evidence</span><span>{{ $review->evidence }}</span></div>
            <div class="detail-row"><span class="label">Message to organization</span><span>{{ $review->note_to_organization_head }}</span></div>
            <div class="detail-row"><span class="label">Report to authorities</span><span>{{ $yesNo($review->send_user_information_to_authorities) }}</span></div>
            <div class="detail-row"><span class="label">I confirm truthfulness</span><span>{{ $yesNo($review->confirm_truthfullness) }}</span></div>
            <div class="detail-row mb-4"><span class="label">Is user a staff member?</span><span>{{ $yesNo($review->staff) }}</span></div>

            <div class="admin-field">
                <label for="status">Review status</label>
                <select name="status" id="status" class="form-control @error('status') is-invalid @enderror" style="max-width: 240px;">
                    <option value="0" @selected($status === '0')>Pending</option>
                    <option value="1" @selected($status === '1')>Processed</option>
                </select>
                @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="admin-field">
                <label for="remarks">Reviewer remarks</label>
                <textarea name="remarks" id="remarks" rows="4" class="form-control @error('remarks') is-invalid @enderror">{{ old('remarks', $remark) }}</textarea>
                @error('remarks') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="card-footer">
            <button type="submit" class="btn btn-info ml-4">Update</button>
            <a href="{{ route('admin.organization-reviews.index') }}" class="btn btn-default float-left">Cancel</a>
        </div>
    </form>
</div>
@endsection
