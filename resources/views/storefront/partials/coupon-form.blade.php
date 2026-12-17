@if($price['coupon'])
    <div class="d-flex justify-content-between align-items-center small p-2 px-3 rounded-3 mb-3" style="background:#edf7ef;border:1px solid #cfe6d8;">
        <span><strong>{{ $price['coupon']->code }}</strong> applied</span>
        <button type="submit" form="coupon-remove-form" class="btn btn-link btn-sm p-0 text-danger">Remove</button>
    </div>
@else
    <div class="input-group mb-3">
        <input type="text" name="coupon_code" form="coupon-form" class="form-control" placeholder="Coupon code" maxlength="40" value="{{ old('coupon_code') }}" autocomplete="off">
        <button type="submit" form="coupon-form" class="btn btn-outline-nx">Apply</button>
    </div>
@endif
