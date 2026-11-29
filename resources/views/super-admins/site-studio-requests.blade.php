@extends('layouts.super-admin')
@section('title', 'Website requests and payments')
@section('content')
    <x-super-admin.page-header title="Website requests and payments" description="{{ __('Review custom requests and view payments linked to owner websites.') }}" />
    <x-super-admin.form-errors />
    <p><a class="admin-button admin-button-outline" href="{{ route('super_admin.site-studio.index') }}">{{ __('Back to Site Studio') }}</a></p>
    <section class="admin-card" style="padding:20px;margin:16px 0">
        <h2>{{ __('Custom feature requests') }}</h2>
        @forelse($requests as $item)
            <article style="padding:16px 0;border-top:1px solid #8b949e55">
                <strong>{{ $item->website?->name }} — {{ $item->website?->admin?->business_name }} — {{ __($item->status) }}</strong>
                <p dir="auto" style="overflow-wrap:anywhere;white-space:pre-wrap">{{ $item->description }}</p>
                <form method="POST" action="{{ route('super_admin.site-studio.requests.update',$item) }}">@csrf @method('PATCH')
                    <label>{{ __('Status') }}<select class="form-control" name="status" required>@foreach(['under_review','planned','rejected'] as $status)<option value="{{ $status }}" @selected($item->status===$status)>{{ __($status) }}</option>@endforeach</select></label>
                    <label>{{ __('Review notes') }}<textarea class="form-control" name="review_notes" maxlength="2000" rows="2" required>{{ $item->review_notes }}</textarea></label>
                    <button class="admin-button" type="submit">{{ __('Save review') }}</button>
                </form>
            </article>
        @empty<p>{{ __('No feature requests yet.') }}</p>@endforelse
        {{ $requests->withQueryString()->links('components.super-admin.pagination') }}
    </section>
    <section class="admin-card" style="padding:20px;overflow-x:auto">
        <h2>{{ __('Website booking payments') }}</h2>
        <p>{{ __('Amounts and statuses are from the GANG payments ledger. Demo payments are not Stripe revenue. Historical amounts do not include a reliable charge currency; no currency totals are calculated.') }}</p>
        <table style="width:100%;text-align:start"><thead><tr><th>{{ __('Payment') }}</th><th>{{ __('Site ID') }}</th><th>{{ __('Booking') }}</th><th>{{ __('Court') }}</th><th>{{ __('Amount') }}</th><th>{{ __('Method') }}</th><th>{{ __('Status') }}</th><th>{{ __('Refund') }}</th></tr></thead><tbody>
            @forelse($payments as $payment)<tr><td>#{{ $payment->id }}</td><td>{{ $payment->booking?->owner_website_id ?? $payment->subscription?->owner_website_id }}</td><td>{{ $payment->booking_id ? '#'.$payment->booking_id : 'Subscription #'.$payment->subscription_id }}</td><td>{{ $payment->booking?->court?->name ?? $payment->subscription?->court?->name }}</td><td>{{ $payment->amount }}</td><td>{{ $payment->payment_method }}</td><td>{{ __($payment->status) }}</td><td>{{ $payment->refund_status ?: '—' }}</td></tr>@empty<tr><td colspan="8">{{ __('No website payments yet.') }}</td></tr>@endforelse
        </tbody></table>
        {{ $payments->withQueryString()->links('components.super-admin.pagination') }}
    </section>
@endsection
