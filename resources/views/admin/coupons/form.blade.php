@extends('admin.layouts.app')

@php $editing = $coupon->exists; @endphp
@section('title', $editing ? 'Edit coupon '.$coupon->code : 'Add coupon')
@section('actions')
    <a href="{{ route('admin.coupons.index') }}" class="btn-ghost btn-sm"><i data-lucide="arrow-left" class="h-4 w-4"></i> All coupons</a>
@endsection

@section('content')
    <form method="POST" action="{{ $editing ? route('admin.coupons.update', $coupon) : route('admin.coupons.store') }}" class="card max-w-3xl p-5 sm:p-6">
        @csrf
        @if ($editing) @method('PUT') @endif
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            @include('admin.partials.field', ['name' => 'code', 'label' => 'Code', 'value' => $coupon->code, 'required' => true, 'help' => 'Letters, numbers, dashes. Saved in capitals, e.g. WELCOME10.', 'inputClass' => 'font-mono uppercase', 'attrs' => ['maxlength' => 40]])
            @include('admin.partials.field', ['name' => 'type', 'label' => 'Discount type', 'type' => 'select', 'placeholder' => false, 'value' => $coupon->type, 'required' => true, 'options' => \App\Http\Controllers\Admin\CouponController::TYPES])
            @include('admin.partials.field', ['name' => 'value', 'label' => 'Discount value', 'type' => 'number', 'value' => $coupon->value, 'required' => true, 'help' => 'Percentage (max 100) or rupee amount.', 'attrs' => ['step' => '0.01', 'min' => '0.01']])
            @include('admin.partials.field', ['name' => 'min_subtotal', 'label' => 'Minimum cart subtotal (₹)', 'type' => 'number', 'value' => $coupon->min_subtotal, 'attrs' => ['step' => '0.01', 'min' => '0']])
            @include('admin.partials.field', ['name' => 'max_uses', 'label' => 'Maximum uses', 'type' => 'number', 'value' => $coupon->max_uses, 'help' => 'Blank = unlimited.'.($editing ? ' Used '.$coupon->used_count.' time(s) so far.' : ''), 'attrs' => ['min' => '1', 'step' => '1']])
            <div></div>
            @include('admin.partials.field', ['name' => 'starts_at', 'label' => 'Starts', 'type' => 'datetime-local', 'value' => $coupon->starts_at?->format('Y-m-d\TH:i'), 'help' => 'Blank = immediately'])
            @include('admin.partials.field', ['name' => 'ends_at', 'label' => 'Ends', 'type' => 'datetime-local', 'value' => $coupon->ends_at?->format('Y-m-d\TH:i'), 'help' => 'Blank = never expires'])
            @include('admin.partials.checkbox', ['name' => 'is_active', 'label' => 'Active', 'checked' => $coupon->is_active])
            @include('admin.partials.checkbox', ['name' => 'is_sample', 'label' => 'Sample coupon', 'help' => 'Demo code created during the build.', 'checked' => $coupon->is_sample])
        </div>
        <div class="mt-6 flex justify-end"><button type="submit" class="btn-primary"><i data-lucide="check" class="h-4 w-4"></i> {{ $editing ? 'Save coupon' : 'Create coupon' }}</button></div>
    </form>
@endsection
