<?php $__env->startSection('title', 'Customer Checkout'); ?>
<?php
    $generalsetting = \App\Models\GeneralSetting::first();
?>
<?php $__env->startPush('css'); ?>
<link rel="stylesheet" href="<?php echo e(asset('frontEnd/css/select2.min.css')); ?>" />
<style>
    /* ================================================================
       MODERN CHECKOUT STYLES - PROFESSIONAL E-COMMERCE LOOK
    ================================================================ */
    :root {
        --primary-color: #0f3460;
        --secondary-color: #e94560;
        --success-color: #28a745;
        --border-color: #e5e7eb;
        --bg-color: #f8f9fa;
        --text-dark: #1f2937;
        --text-light: #6b7280;
    }

    .checkout-section {
        background-color: var(--bg-color);
        padding: 60px 0;
        font-family: 'Poppins', sans-serif;
    }

    /* --- Card Design --- */
    .checkout-card {
        background: #ffffff;
        border: 1px solid var(--border-color);
        border-radius: 12px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        margin-bottom: 24px;
        overflow: hidden;
    }

    .checkout-header {
        background: #fff;
        padding: 20px 24px;
        border-bottom: 1px solid var(--border-color);
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .checkout-header i {
        color: var(--secondary-color);
        font-size: 22px;
    }
    .checkout-header h6 {
        margin: 0;
        font-size: 18px;
        font-weight: 700;
        color: var(--primary-color);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .card-body-custom {
        padding: 30px;
    }

    /* --- Form Inputs --- */
    .form-group { margin-bottom: 20px; }
    .form-label-custom {
        font-size: 14px;
        font-weight: 600;
        color: var(--text-dark);
        margin-bottom: 8px;
        display: block;
    }
    .form-control-custom {
        width: 100%;
        height: 50px;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        padding: 0 16px;
        font-size: 15px;
        color: #333;
        transition: all 0.2s;
        background-color: #fff;
    }
    .form-control-custom:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 4px rgba(15, 52, 96, 0.08);
        outline: none;
    }
    textarea.form-control-custom {
        height: auto;
        padding: 15px;
        line-height: 1.5;
    }

    /* --- Payment Methods (Interactive Box) --- */
    .payment-option-label {
        display: flex;
        align-items: center;
        justify-content: space-between;
        border: 2px solid var(--border-color);
        border-radius: 10px;
        padding: 16px;
        cursor: pointer;
        transition: all 0.2s ease;
        margin-bottom: 15px;
        background: #fff;
        position: relative;
    }
    .payment-option-label:hover {
        border-color: #9ca3af;
        background: #f9fafb;
    }
    .payment-option-label input {
        position: absolute;
        opacity: 0;
        cursor: pointer;
    }
    /* Selected State */
    .payment-option-label:has(input:checked) {
        border-color: var(--primary-color);
        background-color: #f0f5ff;
        box-shadow: 0 0 0 1px var(--primary-color);
    }
    .payment-content {
        display: flex;
        align-items: center;
        gap: 15px;
        width: 100%;
    }
    .pay-logo {
        width: 40px;
        height: 40px;
        object-fit: contain;
    }
    .pay-info strong {
        display: block;
        font-size: 16px;
        color: var(--text-dark);
    }
    .pay-info small {
        font-size: 13px;
        color: var(--text-light);
    }
    .check-circle {
        width: 22px;
        height: 22px;
        border: 2px solid #ccc;
        border-radius: 50%;
        position: relative;
        flex-shrink: 0;
    }
    .payment-option-label input:checked ~ .check-circle {
        border-color: var(--primary-color);
        background: var(--primary-color);
    }
    .payment-option-label input:checked ~ .check-circle::after {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 8px;
        height: 8px;
        background: #fff;
        border-radius: 50%;
    }

    /* --- Cart Items (Scrollable) --- */
    .sticky-sidebar {
        position: sticky;
        top: 100px;
    }
    .cart-items-scroll {
        max-height: 400px;
        overflow-y: auto;
        padding-right: 5px;
    }
    .cart-items-scroll::-webkit-scrollbar { width: 5px; }
    .cart-items-scroll::-webkit-scrollbar-track { background: #f1f1f1; }
    .cart-items-scroll::-webkit-scrollbar-thumb { background: #ccc; border-radius: 5px; }

    .checkout-item {
        display: flex;
        gap: 15px;
        padding: 15px 0;
        border-bottom: 1px dashed var(--border-color);
        position: relative;
        align-items: center;
    }
    .checkout-item:last-child { border-bottom: none; }
    
    .checkout-pro-img {
        width: 70px;
        height: 70px;
        border-radius: 8px;
        border: 1px solid #eee;
        object-fit: cover;
    }
    .checkout-pro-info h6 {
        font-size: 15px;
        font-weight: 600;
        color: var(--text-dark);
        margin: 0 0 5px;
        line-height: 1.4;
    }
    .checkout-pro-info .meta {
        font-size: 12px;
        color: var(--text-light);
    }
    .remove-item-btn {
        color: #ef4444;
        cursor: pointer;
        font-size: 16px;
        position: absolute;
        top: 15px;
        right: 0;
        transition: 0.2s;
    }
    .remove-item-btn:hover { color: #dc2626; transform: scale(1.1); }

    /* Quantity Control */
    .qty-box {
        display: flex;
        align-items: center;
        background: #f3f4f6;
        border-radius: 6px;
        padding: 3px;
        margin-top: 8px;
        width: fit-content;
    }
    .qty-btn {
        width: 28px;
        height: 28px;
        border: none;
        background: #fff;
        border-radius: 4px;
        color: var(--primary-color);
        font-weight: bold;
        cursor: pointer;
        box-shadow: 0 1px 2px rgba(0,0,0,0.05);
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .qty-btn:hover { background: var(--primary-color); color: #fff; }
    .qty-val {
        width: 30px;
        text-align: center;
        font-size: 14px;
        font-weight: 600;
    }

    /* --- COUPON BOX (LARGER & MODERN) --- */
    .coupon-wrapper {
        background: #f8fafc;
        padding: 20px;
        border-top: 1px solid var(--border-color);
        border-bottom: 1px solid var(--border-color);
    }
    .coupon-group-modern {
        display: flex;
        width: 100%;
        height: 55px; /* Bigger Height */
        border: 2px solid #d1d5db;
        border-radius: 8px;
        overflow: hidden;
        transition: 0.3s;
        background: #fff;
    }
    .coupon-group-modern:focus-within {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 4px rgba(15, 52, 96, 0.05);
    }
    .coupon-input-modern {
        flex-grow: 1;
        border: none;
        padding: 0 20px;
        font-size: 15px;
        color: #333;
        outline: none;
    }
    .coupon-btn-modern {
        background: var(--text-dark);
        color: #fff;
        border: none;
        padding: 0 30px;
        font-weight: 700;
        font-size: 14px;
        text-transform: uppercase;
        cursor: pointer;
        transition: 0.3s;
    }
    .coupon-btn-modern:hover {
        background: var(--secondary-color);
    }

    /* --- Totals Area --- */
    .summary-totals {
        padding: 24px;
        background: #fff;
    }
    .total-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 12px;
        font-size: 15px;
        color: var(--text-dark);
    }
    .total-row.final {
        border-top: 2px dashed #e5e7eb;
        margin-top: 15px;
        padding-top: 15px;
        font-size: 20px;
        font-weight: 800;
        color: var(--primary-color);
    }
    
    /* Advance/Due Alert */
    .advance-alert {
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
        border-radius: 8px;
        padding: 15px;
        margin-top: 15px;
        text-align: center;
    }

    /* --- Submit Button --- */
    .btn-place-order {
        background: var(--secondary-color);
        color: #fff;
        width: 100%;
        border: none;
        padding: 18px;
        border-radius: 10px;
        font-size: 17px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        transition: 0.3s;
        box-shadow: 0 10px 25px rgba(233, 69, 96, 0.3);
        cursor: pointer;
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 10px;
    }
    .btn-place-order:hover {
        background: var(--primary-color);
        transform: translateY(-2px);
    }

    /* --- Responsive Fixes --- */
    @media (max-width: 991px) {
        .cus-order-2 { order: 2; }
        .cust-order-1 { order: 1; margin-bottom: 30px; }
        .mobile-submit-btn { display: block !important; margin-top: 25px; }
        .desktop-submit-btn { display: none !important; }
    }
    @media (min-width: 992px) {
        .mobile-submit-btn { display: none !important; }
        .desktop-submit-btn { display: block !important; }
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<section class="checkout-section">
    <?php
        // ==============================================================
        //  PHP LOGIC: CART, SHIPPING, DISCOUNT, ADVANCE (UNCHANGED)
        // ==============================================================
        $subtotal = Cart::instance('shopping')->subtotal();
        $subtotal = str_replace(',', '', $subtotal);
        $subtotal = str_replace('.00', '', $subtotal);
        $subtotal = (float) $subtotal;

        // ✅ শিপিং লজিক চেক
        $requires_shipping = false;
        foreach (Cart::instance('shopping')->content() as $item) {
            $product = \App\Models\Product::find($item->id);
            if ($product && $product->is_digital != 1) {
                $requires_shipping = true;
                break;
            }
        }

        // ✅ শিপিং চার্জ সেট
        // ⭐ Free Delivery Check - যদি সব প্রোডাক্ট free delivery eligible হয়, shipping charge 0
        $hasAllFreeDelivery = \App\Http\Controllers\Frontend\ShoppingController::hasAllFreeDeliveryProducts();
        
        if ($requires_shipping && !$hasAllFreeDelivery) {
            $shipping = Session::get('shipping') ? Session::get('shipping') : 0;
        } else {
            $shipping = 0;
            Session::put('shipping', 0);
        }

        $discount = Session::get('discount', 0);
        // ⭐ Grand Total Calculation - Free delivery হলে shipping charge 0
        $grand_total = $subtotal + $shipping - $discount;

        // ✅ JS ডেটা অ্যারে
        $cartItemsForJs = [];
        $hasDigital = false;
        foreach (Cart::instance('shopping')->content() as $item) {
            $p = \App\Models\Product::find($item->id);
            if ($p && $p->is_digital == 1) { $hasDigital = true; }
            $cartItemsForJs[] = [
                'id'    => $item->id,
                'name'  => $item->name,
                'qty'   => $item->qty,
                'price' => (float) $item->price,
                'image' => asset($item->options->image ?? ''),
                'link'  => isset($item->options->slug) ? url('/product/' . $item->options->slug) : '#',
                'is_digital' => (int) ($p->is_digital ?? 0),
                'free_delivery' => (int) ($p->free_delivery ?? 0),
            ];
        }

        // ✅ Advance Logic
        $advance_amount = \App\Http\Controllers\Frontend\ShoppingController::getCartAdvanceAmount();
        $hasAdvance     = $advance_amount > 0 ? true : false;
        $payable_now    = $hasAdvance ? $advance_amount : $grand_total;
        $due_amount     = $hasAdvance ? ($grand_total - $advance_amount) : 0;
    ?>

    <div class="container">
        
        <form id="checkout-form" action="<?php echo e(route('customer.ordersave')); ?>" method="POST" data-parsley-validate="">
            <?php echo csrf_field(); ?>
            
            <div class="row">
                
                
                <div class="col-lg-7 col-md-12 cus-order-2">
                    
                    
                    <div class="checkout-card">
                        <div class="checkout-header">
                            <i class="fas fa-truck-moving"></i>
                            <h6>শিপিং এবং বিলিং তথ্য</h6>
                        </div>
                        <div class="card-body-custom">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label-custom">আপনার নাম *</label>
                                        <input type="text" name="name" class="form-control-custom" 
                                            value="<?php echo e(Auth::guard('customer')->user()->name ?? old('name')); ?>" placeholder="সম্পূর্ণ নাম লিখুন" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label-custom">মোবাইল নাম্বার *</label>
                                        <input type="text" name="phone" class="form-control-custom" minlength="11" maxlength="11" pattern="0[0-9]+" 
                                            value="<?php echo e(Auth::guard('customer')->user()->phone ?? old('phone')); ?>" placeholder="017xxxxxxxx" required>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-group">
                                        <label class="form-label-custom">ডেলিভারি এরিয়া *</label>
                                        <?php if($requires_shipping): ?>
                                            <select id="area" class="form-control-custom select2" name="area" required>
                                                <option value="">এরিয়া নির্বাচন করুন...</option>
                                                <?php $__currentLoopData = $shippingcharge; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <option value="<?php echo e($value->id); ?>" data-charge="<?php echo e($value->amount); ?>"
                                                        <?php echo e(Session::get('shipping_id') == $value->id ? 'selected' : ''); ?>>
                                                        <?php echo e($value->name); ?>

                                                    </option>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </select>
                                        <?php else: ?>
                                            <input type="text" class="form-control-custom" value="Digital Product (No Shipping Charge)" readonly disabled style="background:#f3f4f6">
                                            <input type="hidden" name="area" value="free_shipping"> 
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-group">
                                        <label class="form-label-custom">জেলা নির্বাচন করুন *</label>
                                        <select id="district" class="form-control-custom select2" name="district" required>
                                            <option value="">জেলা নির্বাচন করুন...</option>
                                            <option value="ঢাকা">ঢাকা</option>
                                            <option value="গাজীপুর">গাজীপুর</option>
                                            <option value="কিশোরগঞ্জ">কিশোরগঞ্জ</option>
                                            <option value="মানিকগঞ্জ">মানিকগঞ্জ</option>
                                            <option value="মুন্সিগঞ্জ">মুন্সিগঞ্জ</option>
                                            <option value="নারায়ণগঞ্জ">নারায়ণগঞ্জ</option>
                                            <option value="নরসিংদী">নরসিংদী</option>
                                            <option value="ফরিদপুর">ফরিদপুর</option>
                                            <option value="গোপালগঞ্জ">গোপালগঞ্জ</option>
                                            <option value="মাদারীপুর">মাদারীপুর</option>
                                            <option value="রাজবাড়ী">রাজবাড়ী</option>
                                            <option value="শরীয়তপুর">শরীয়তপুর</option>
                                            <option value="টাঙ্গাইল">টাঙ্গাইল</option>
                                            <option value="চট্টগ্রাম">চট্টগ্রাম</option>
                                            <option value="বান্দরবান">বান্দরবান</option>
                                            <option value="ব্রাহ্মণবাড়িয়া">ব্রাহ্মণবাড়িয়া</option>
                                            <option value="চাঁদপুর">চাঁদপুর</option>
                                            <option value="কুমিল্লা">কুমিল্লা</option>
                                            <option value="কক্সবাজার">কক্সবাজার</option>
                                            <option value="ফেনী">ফেনী</option>
                                            <option value="খাগড়াছড়ি">খাগড়াছড়ি</option>
                                            <option value="লক্ষ্মীপুর">লক্ষ্মীপুর</option>
                                            <option value="নোয়াখালী">নোয়াখালী</option>
                                            <option value="রাঙ্গামাটি">রাঙ্গামাটি</option>
                                            <option value="রাজশাহী">রাজশাহী</option>
                                            <option value="বগুড়া">বগুড়া</option>
                                            <option value="জয়পুরহাট">জয়পুরহাট</option>
                                            <option value="নওগাঁ">নওগাঁ</option>
                                            <option value="নাটোর">নাটোর</option>
                                            <option value="চাপাইনবাবগঞ্জ">চাপাইনবাবগঞ্জ</option>
                                            <option value="পাবনা">পাবনা</option>
                                            <option value="সিরাজগঞ্জ">সিরাজগঞ্জ</option>
                                            <option value="খুলনা">খুলনা</option>
                                            <option value="বাগেরহাট">বাগেরহাট</option>
                                            <option value="চুয়াডাঙ্গা">চুয়াডাঙ্গা</option>
                                            <option value="যশোর">যশোর</option>
                                            <option value="ঝিনাইদহ">ঝিনাইদহ</option>
                                            <option value="কুষ্টিয়া">কুষ্টিয়া</option>
                                            <option value="মাগুরা">মাগুরা</option>
                                            <option value="মেহেরপুর">মেহেরপুর</option>
                                            <option value="নড়াইল">নড়াইল</option>
                                            <option value="সাতক্ষীরা">সাতক্ষীরা</option>
                                            <option value="বরিশাল">বরিশাল</option>
                                            <option value="বরগুনা">বরগুনা</option>
                                            <option value="ভোলা">ভোলা</option>
                                            <option value="ঝালকাঠি">ঝালকাঠি</option>
                                            <option value="পটুয়াখালী">পটুয়াখালী</option>
                                            <option value="পিরোজপুর">পিরোজপুর</option>
                                            <option value="সিলেট">সিলেট</option>
                                            <option value="হবিগঞ্জ">হবিগঞ্জ</option>
                                            <option value="মৌলভীবাজার">মৌলভীবাজার</option>
                                            <option value="সুনামগঞ্জ">সুনামগঞ্জ</option>
                                            <option value="রংপুর">রংপুর</option>
                                            <option value="দিনাজপুর">দিনাজপুর</option>
                                            <option value="গাইবান্ধা">গাইবান্ধা</option>
                                            <option value="কুড়িগ্রাম">কুড়িগ্রাম</option>
                                            <option value="লালমনিরহাট">লালমনিরহাট</option>
                                            <option value="নীলফামারী">নীলফামারী</option>
                                            <option value="পঞ্চগড়">পঞ্চগড়</option>
                                            <option value="ঠাকুরগাঁও">ঠাকুরগাঁও</option>
                                            <option value="ময়মনসিংহ">ময়মনসিংহ</option>
                                            <option value="জামালপুর">জামালপুর</option>
                                            <option value="নেত্রকোনা">নেত্রকোনা</option>
                                            <option value="শেরপুর">শেরপুর</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-group">
                                        <label class="form-label-custom">থানা নির্বাচন করুন *</label>
                                        <select id="thana" class="form-control-custom select2" name="thana" required>
                                            <option value="">প্রথমে জেলা নির্বাচন করুন...</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-group">
                                        <label class="form-label-custom">সম্পূর্ণ ঠিকানা *</label>
                                        <input type="text" name="address" class="form-control-custom" 
                                            value="<?php echo e(Auth::guard('customer')->user()->address ?? old('address')); ?>" placeholder="বাসা নং, রোড নং, এলাকা, জেলা" required>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-group">
                                        <label class="form-label-custom">অর্ডার নোট (ঐচ্ছিক)</label>
                                        <textarea name="order_note" id="order_note" class="form-control-custom" rows="2" style="height:auto; resize:none;" 
                                            placeholder="ডেলিভারি সম্পর্কে বিশেষ কিছু বলার থাকলে লিখুন..."><?php echo e($order_note ?? ''); ?></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    
                    


<div class="checkout-card">
    <div class="checkout-header">
        <i class="fas fa-wallet"></i>
        <h6>পেমেন্ট মেথড নির্বাচন করুন</h6>
    </div>
    <div class="card-body-custom">
        
        <?php if($hasAdvance): ?>
            <div class="alert alert-warning border-0 shadow-sm mb-4" style="border-left: 5px solid #ffc107 !important; background-color: #fff8e1;">
                <div class="d-flex gap-3 align-items-center">
                    <i class="fas fa-exclamation-triangle text-warning fs-4"></i>
                    <div>
                        <strong>অগ্রিম পেমেন্ট প্রয়োজন!</strong>
                        <p class="mb-0 small">এই অর্ডারে <b>৳ <?php echo e(number_format($advance_amount,2)); ?></b> অগ্রিম পেমেন্ট করতে হবে।</p>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        
        <div class="payment-options-list">
            
            
            <?php if(!$hasDigital && !$hasAdvance): ?>
                <label class="payment-option-label">
                    <input type="radio" name="payment_method" value="cod" checked required>
                    <div class="payment-content">
                        <div class="text-center" style="width: 40px;"><i class="fas fa-truck text-success fs-2"></i></div>
                        <div class="pay-info">
                            <strong>Cash On Delivery</strong>
                            <small>পণ্য হাতে পেয়ে মূল্য পরিশোধ করুন</small>
                        </div>
                    </div>
                    <div class="check-circle"></div>
                </label>
            <?php endif; ?>

            
            <?php if($bkash_gateway): ?>
                <label class="payment-option-label">
                    
                    <input type="radio" name="payment_method" value="bkash" required> 
                    <div class="payment-content">
                        <img src="<?php echo e(asset('public/frontEnd/images/bkash.svg')); ?>" class="pay-logo" alt="bKash">
                        <div class="pay-info">
                            <strong>bKash Payment</strong>
                            <small>বিকাশ অ্যাপ বা গেটওয়ে দ্বারা পেমেন্ট</small>
                        </div>
                    </div>
                    <div class="check-circle"></div>
                </label>
            <?php endif; ?>

            
            <?php if($shurjopay_gateway): ?>
                <label class="payment-option-label">
                    
                    <input type="radio" name="payment_method" value="shurjopay" required>
                    <div class="payment-content">
                        <img src="<?php echo e(asset('public/frontEnd/images/shurjoPay.png')); ?>" class="pay-logo" alt="ShurjoPay">
                        <div class="pay-info">
                            <strong>Online Payment</strong>
                            <small>ShurjoPay (Card/Mobile Banking)</small>
                        </div>
                    </div>
                    <div class="check-circle"></div>
                </label>
            <?php endif; ?>

            
            <?php if($uddoktapay_gateway): ?>
                <label class="payment-option-label">
                    
                    <input type="radio" name="payment_method" value="uddoktapay" required>
                    <div class="payment-content">
                        <img src="<?php echo e(asset('public/frontEnd/images/uddokta.png')); ?>" class="pay-logo" alt="UddoktaPay">
                        <div class="pay-info">
                            <strong>UddoktaPay</strong>
                            <small>মোবাইল ব্যাংকিং পেমেন্ট গেটওয়ে</small>
                        </div>
                    </div>
                    <div class="check-circle"></div>
                </label>
            <?php endif; ?>

            
            <?php if($aamarpay_gateway): ?>
                <label class="payment-option-label">
                    <input type="radio" name="payment_method" value="aamarpay" required>
                    <div class="payment-content">
                        <img src="<?php echo e(asset('public/frontEnd/images/aamarpay.png')); ?>" class="pay-logo" alt="aamarPay" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                        <div class="pay-info" style="display: none;">
                            <i class="fas fa-credit-card text-primary fs-4"></i>
                        </div>
                        <div class="pay-info">
                            <strong>aamarPay</strong>
                            <small>কার্ড ও মোবাইল ব্যাংকিং পেমেন্ট</small>
                        </div>
                    </div>
                    <div class="check-circle"></div>
                </label>
            <?php endif; ?>

        </div>
        
        <div id="payment-error" class="text-danger fw-bold mt-2 text-center" style="display:none;">
            <i class="fas fa-exclamation-circle"></i> অনুগ্রহ করে একটি পেমেন্ট মেথড সিলেক্ট করুন।
        </div>
    </div>
</div>

                    
                    <div class="mobile-submit-btn">
                        <button type="submit" class="btn-place-order">
                            অর্ডার নিশ্চিত করুন <i class="fas fa-arrow-right"></i>
                        </button>
                        <div class="text-center text-muted small mt-3">
                            <i class="fas fa-shield-alt"></i> ১০০% নিরাপদ এবং সিকিউর চেকআউট
                        </div>
                    </div>

                </div>

                
                <div class="col-lg-5 col-md-12 cust-order-1">
                    <div class="sticky-sidebar">
                        <div class="checkout-card">
                            <div class="checkout-header">
                                <i class="fas fa-shopping-bag"></i>
                                <h6>অর্ডার সামারি (<?php echo e(Cart::instance('shopping')->count()); ?>)</h6>
                            </div>
                            
                            <div class="card-body-custom p-0">
                                
                                <div class="cart-items-scroll px-4 pt-3 cartlist" style="max-height: 400px; overflow-y: auto;">
                                    <?php $__currentLoopData = Cart::instance('shopping')->content(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="checkout-item">
                                            
                                            <a class="remove-item-btn cart_remove" data-id="<?php echo e($value->rowId); ?>" title="Remove Item">
                                                <i class="far fa-trash-alt"></i>
                                            </a>

                                            
                                            <a href="<?php echo e(route('product', $value->options->slug)); ?>">
                                                <img src="<?php echo e(asset($value->options->image)); ?>" class="checkout-pro-img">
                                            </a>

                                            
                                            <div class="checkout-pro-info flex-grow-1">
                                                <a href="<?php echo e(route('product', $value->options->slug)); ?>" class="text-dark text-decoration-none">
                                                    <h6><?php echo e(Str::limit($value->name, 35)); ?></h6>
                                                </a>
                                                <div class="meta text-muted small mb-1">
                                                    <?php if($value->options->product_size): ?> Size: <?php echo e($value->options->product_size); ?> <?php endif; ?>
                                                    <?php if($value->options->product_color): ?> | Color: <?php echo e($value->options->product_color); ?> <?php endif; ?>
                                                </div>
                                                
                                                
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <div class="qty-box checkout-qty" data-rowid="<?php echo e($value->rowId); ?>">
                                                        <button type="button" class="qty-btn minus"><i class="fas fa-minus" style="font-size:10px;"></i></button>
                                                        <span class="qty-val qty-value"><?php echo e($value->qty); ?></span>
                                                        <button type="button" class="qty-btn plus"><i class="fas fa-plus" style="font-size:10px;"></i></button>
                                                    </div>
                                                    <div class="fw-bold text-dark">৳ <?php echo e(number_format($value->price * $value->qty, 0)); ?></div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>

                                
<div class="coupon-wrapper">
    <?php if(!Session::has('coupon_code')): ?>
        <div class="coupon-group-modern">
            
            <input type="text" id="coupon_input" class="coupon-input-modern" placeholder="কুপন কোড আছে? এখানে লিখুন...">
            <button type="button" class="coupon-btn-modern" onclick="submitCoupon()">APPLY</button>
        </div>
    <?php else: ?>
        <div class="alert alert-success d-flex justify-content-between align-items-center m-0 py-3 px-3 border-0 rounded shadow-sm">
            <span><i class="fas fa-check-circle"></i> Coupon <b><?php echo e(Session::get('coupon_code')); ?></b> Applied!</span>
            <a href="<?php echo e(route('coupon.remove')); ?>" class="text-danger fw-bold text-decoration-none px-2">REMOVE</a>
        </div>
    <?php endif; ?>
</div>

                                
                                <div class="summary-totals">
                                    <div class="total-row"><span>সাবটোটাল</span> <span id="subtotalAmount">৳ <?php echo e(number_format($subtotal, 2)); ?></span></div>
                                    <div class="total-row"><span>ডেলিভারি চার্জ</span> <span id="shippingAmount">৳ <?php echo e(number_format($shipping, 2)); ?></span></div>
                                    <?php if($discount > 0): ?>
                                        <div class="total-row text-success"><span>কুপন ছাড়</span> <span id="discountAmount">- ৳ <?php echo e(number_format($discount, 2)); ?></span></div>
                                    <?php endif; ?>
                                    <div class="total-row final"><span>সর্বমোট</span> <span id="grandTotalAmount">৳ <?php echo e(number_format($grand_total, 2)); ?></span></div>

                                    <?php if($hasAdvance): ?>
                                        <div class="advance-alert">
                                            <div class="total-row text-success fw-bold"><span>অগ্রিম (পেইড):</span> <span id="advanceAmountCell">৳ <?php echo e(number_format($advance_amount,2)); ?></span></div>
                                            <div class="total-row text-danger fw-bold mb-0"><span>বাকি (ডিউ):</span> <span id="dueAmountCell">৳ <?php echo e(number_format($due_amount,2)); ?></span></div>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                
                                <div class="desktop-submit-btn p-4">
                                    <button type="submit" class="btn-place-order">
                                        অর্ডার নিশ্চিত করুন <i class="fas fa-check-circle"></i>
                                    </button>
                                    <div class="text-center text-muted small mt-3">
                                        <i class="fas fa-lock"></i> ১০০% নিরাপদ চেকআউট প্রসেস
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </form>
        
        
        <form id="coupon-form" action="<?php echo e(route('coupon.apply')); ?>" method="POST" style="display:none;">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="coupon_code" id="hidden_coupon_code">
        </form>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('script'); ?>
<script src="<?php echo e(asset('frontEnd/js/select2.min.js')); ?>"></script>

        
        <script>
            function submitCoupon() {
                var code = document.getElementById('coupon_input').value;
                if(code) {
                    document.getElementById('hidden_coupon_code').value = code;
                    document.getElementById('coupon-form').submit();
                } else {
                    if(typeof toastr !== 'undefined') {
                        toastr.error('Please enter a coupon code');
                    } else {
                        alert('Please enter a coupon code');
                    }
                }
            }
        </script>
<script>
    // গ্লোবাল ভেরিয়েবল (Global Variables)
    let incompleteOrderTimer;
    let isSubmitting = false; // অর্ডার সাবমিট হচ্ছে কিনা তা চেক করার জন্য

    $(document).ready(function() {
        // Select2 Initialize
        $(".select2").select2({ width: '100%' });

        // ==========================================
        // DYNAMIC THANA FILTERING BASED ON DISTRICT
        // ==========================================
        const thanaMap = {
            "ঢাকা": ["ধানমন্ডি", "গুলশান", "বনানী", "উত্তরা", "মিরপুর", "মোহাম্মদপুর", "মতিঝিল", "নিউমার্কেট", "তেজগাঁও", "রামপুরা", "বাড্ডা", "খিলগাঁও", "পল্টন", "যাত্রাবাড়ী", "কদমতলী", "শ্যামপুর", "লালবাগ", "কোতোয়ালী", "বংশাল", "সূত্রাপুর", "হাজারীবাগ", "সাভার", "কেরানীগঞ্জ", "ধামরাই", "নবাবগঞ্জ", "দোহার"],
            "গাজীপুর": ["গাজীপুর সদর", "কালিয়াকৈর", "শ্রীপুর", "কাপাসিয়া", "কালীগঞ্জ", "টঙ্গী পূর্ব", "টঙ্গী পশ্চিম"],
            "কিশোরগঞ্জ": ["কিশোরগঞ্জ সদর", "ভৈরব", "বাজিতপুর", "হোসেনপুর", "করিমগঞ্জ", "তাড়াইল", "পাকুন্দিয়া", "কুলিয়ারচর", "নিকলী", "অষ্টগ্রাম", "মিঠামইন", "ইটনা"],
            "মানিকগঞ্জ": ["মানিকগঞ্জ সদর", "সিঙ্গাইর", "ঘিওর", "দৌলতপুর", "সাটুরিয়া", "শিবালয়", "হরিরামপুর"],
            "মুন্সিগঞ্জ": ["মুন্সিগঞ্জ সদর", "টংগীবাড়ী", "সিরাজদিখান", "লৌহজং", "শ্রীনগর", "গজারিয়া"],
            "নারায়ণগঞ্জ": ["নারায়ণগঞ্জ সদর", "বন্দর", "সোনারগাঁও", "রূপগঞ্জ", "আড়াইহাজার", "সিদ্ধিরগঞ্জ"],
            "নরসিংদী": ["নরসিংদী সদর", "পলাশ", "শিবপুর", "মনোহরদী", "বেলাবো", "রায়পুরা"],
            "ফরিদপুর": ["ফরিদপুর সদর", "মধুখালী", "বোয়ালমারী", "আলফাডাঙা", "নগরকান্দা", "সালথা", "ভাঙ্গা", "সদরপুর", "চরভদ্রাসন"],
            "গোপালগঞ্জ": ["গোপালগঞ্জ সদর", "কাশিয়ানী", "মুকসুদপুর", "টুঙ্গিপাড়া", "কোটালীপাড়া"],
            "মাদারীপুর": ["মাদারীপুর সদর", "শিবচর", "কালকিনি", "রাজৈর", "ডাসার"],
            "রাজবাড়ী": ["রাজবাড়ী সদর", "পাংশা", "কালুখালী", "বালিয়াকান্দি", "গোয়ালন্দ"],
            "শরীয়তপুর": ["শরীয়তপুর সদর", "নড়িয়া", "জাজিরা", "গোসাইরহাট", "ভেদেরগঞ্জ", "ডামুড্যা"],
            "টাঙ্গাইল": ["টাঙ্গাইল সদর", "মির্জাপুর", "কালিহাতী", "ঘাটাইল", "বাসাইল", "গোপালপুর", "মধুপুর", "ধনবাড়ী", "সখিপুর", "দেলদুয়ার", "নাগরপুর", "ভুয়াপুর"],
            "চট্টগ্রাম": ["কোতোয়ালী", "পাঁচলাইশ", "ডাবলমুরিং", "পাহাড়তলী", "হালিশহর", "খুলশী", "বায়েজিদ", "চান্দগাঁও", "পতেঙ্গা", "বন্দর", "সীতাকুণ্ড", "মিরসরাই", "হঠহাজারী", "পটিয়া", "বোয়ালখালী", "রাঙ্গুনিয়া", "রাওজান", "আনোয়ারা", "বাঁশখালী", "চন্দনাইশ", "ফটিকছড়ি", "লোহাগাড়া", "সাতকানিয়া", "সন্দ্বীপ", "কর্ণফুলী"],
            "বান্দরবান": ["বান্দরবান সদর", "থানচি", "রূমা", "রোয়াংছড়ি", "লামা", "আলিকদম", "নাইক্ষ্যংছড়ি"],
            "ব্রাহ্মণবাড়িয়া": ["ব্রাহ্মণবাড়িয়া সদর", "কসবা", "আখাউড়া", "আশুগঞ্জ", "বাঞ্ছারামপুর", "নবীনগর", "সরাইল", "নাসিরনগর", "বিজয়নগর"],
            "চাঁদপুর": ["চাঁদপুর সদর", "হাজীগঞ্জ", "শাহরাস্তি", "মতলব উত্তর", "মতলব দক্ষিণ", "ফরিদগঞ্জ", "হাইমচর", "কচুয়া"],
            "কুমিল্লা": ["কুমিল্লা সদর", "সদর দক্ষিণ", "দাউদকান্দি", "চান্দিনা", "দেবিদ্বার", "হোমনা", "লাকসাম", "মনোহরগঞ্জ", "মুরাদনগর", "নাঙ্গালকোট", "তিটাস", "মেঘনা", "বোরুড়া", "ব্রাহ্মণপাড়া", "বুড়িচং", "চৌদ্দগ্রাম"],
            "কক্সবাজার": ["কক্সবাজার সদর", "উখিয়া", "টেকনাফ", "চকরিয়া", "পেকুয়া", "মহেশখালী", "কুুতুবদিয়া", "রামু", "ঈদগাঁও"],
            "ফেনী": ["ফেনী সদর", "দাগনভূঞা", "ছাগলনাইয়া", "পরশুরাম", "ফুলগাজী", "সোনাগাজী"],
            "খাগড়াছড়ি": ["খাগড়াছড়ি সদর", "দিঘীনালা", "পানছড়ি", "মহালছড়ি", "মাটিরাঙ্গা", "মানিকছড়ি", "রামগড়", "লক্ষ্মীছড়ি"],
            "লক্ষ্মীপুর": ["লক্ষ্মীপুর সদর", "রায়পুর", "রামগঞ্জ", "রামগতি", "কমলনগর"],
            "নোয়াখালী": ["নোয়াখালী সদর", "বেগমগঞ্জ", "চাটখিল", "কোম্পানীগঞ্জ", "সেনবাগ", "হাতিয়া", "কবীরহাট", "সোনাইমুড়ী", "সুবর্ণচর"],
            "রাঙ্গামাটি": ["রাঙ্গামাটি সদর", "কাপ্তাই", "কাউখালী", "বাঘাইছড়ি", "বরকল", "লংগদু", "নানিয়ারচর", "রাজস্থলী", "জুরাছড়ি", "বিলাইছড়ি"],
            "রাজশাহী": ["বোয়ালিয়া", "রাজপাড়া", "মতিহার", "শাহমখদুম", "পবা", "গোদাগাড়ী", "তানোর", "মোহনপুর", "বাগমারা", "দুর্গাপুর", "পুঠিয়া", "চারঘাট", "বাঘা"],
            "বগুড়া": ["বগুড়া সদর", "শাজাহানপুর", "শেরপুর", "ধুনট", "শিবগঞ্জ", "আদমদীঘি", "নন্দীগ্রাম", "কাহালু", "গাবতলী", "সারিয়াকান্দি", "সোনাতলা", "দুপচাঁচিয়া"],
            "জয়পুরহাট": ["জয়পুরহাট সদর", "পাঁচবিবি", "কালাই", "ক্ষেতলাল", "আক্কেলপুর"],
            "নওগাঁ": ["নওগাঁ সদর", "নিয়ামতপুর", "মহাদেবপুর", "মান্দা", "পোরশা", "সপাহার", "ধামইরহাট", "পত্নীতলা", "বদলগাছী", "রানীনগর", "আত্রাই"],
            "নাটোর": ["নাটোর সদর", "সিংড়া", "বড়াইগ্রাম", "গুরুদাসপুর", "লালপুর", "বাগাতিপাড়া", "নলডাঙ্গা"],
            "চাপাইনবাবগঞ্জ": ["চাপাইনবাবগঞ্জ সদর", "শিবগঞ্জ", "গোমস্তাপুর", "নাচোল", "ভোলাহাট"],
            "পাবনা": ["পাবনা সদর", "ঈশ্বরদী", "আটঘরিয়া", "চাটমোহর", "ভাঙ্গুড়া", "ফরিদপুর", "বেড়া", "সাঁথিয়া", "সুজানগর"],
            "সিরাজগঞ্জ": ["সিরাজগঞ্জ সদর", "বেলকুচি", "চৌহালী", "কামারখন্দ", "কাজীপুর", "রায়গঞ্জ", "শাহজাদপুর", "তারাশ", "উল্লাপাড়া"],
            "খুলনা": ["খুলনা সদর", "সোনাডাঙ্গা", "খালিশপুর", "দৌলতপুর", "খানজাহান আলী", "রূপসা", "তেরখাদা", "দিঘলিয়া", "ফুলতলা", "বটিয়াঘাটা", "ডুমুরিয়া", "পাইকগাছা", "কয়রা", "দাকোপ"],
            "বাগেরহাট": ["বাগেরহাট সদর", "ফকিরহাট", "মোল্লাহাট", "চিতলমারী", "কচুয়া", "রামপাল", "মংলা", "মোড়েলগঞ্জ", "শরণখোলা"],
            "চুয়াডাঙ্গা": ["চুয়াডাঙ্গা সদর", "আলমডাঙ্গা", "দামুড়হুদা", "জীবননগর"],
            "যশোর": ["যশোর সদর", "চৌগাছা", "ঝিকরগাছা", "বাঘারপাড়া", "অভয়নগর", "মণিরামপুর", "কেশপুর", "শার্শা"],
            "ঝিনাইদহ": ["ঝিনাইদহ সদর", "কালীগঞ্জ", "কোটচাঁদপুর", "মহেশপুর", "শৈলকুপা", "হরিণাকুণ্ডু"],
            "কুষ্টিয়া": ["কুষ্টিয়া সদর", "কুমারখালী", "খোকসা", "মিরপুর", "ভেড়ামারা", "দৌলতপুর"],
            "মাগুরা": ["মাগুরা সদর", "শ্রীপুর", "মহম্মদপুর", "শালিখা"],
            "মেহেরপুর": ["মেহেরপুর সদর", "মুজিবনগর", "গাংনী"],
            "নড়াইল": ["নড়াইল সদর", "লোহাগড়া", "কালিয়া"],
            "সাতক্ষীরা": ["সাতক্ষীরা সদর", "কলারোয়া", "তালা", "দেবহাটা", "কালীগঞ্জ", "আশাশুনি", "শ্যামনগর"],
            "বরিশাল": ["বরিশাল সদর", "বাকেরগঞ্জ", "বাবুগঞ্জ", "উজিরপুর", "গৌরনদী", "আগৈলঝাড়া", "মুলাদী", "মেহেন্দিগঞ্জ", "হিজলা", "বানারীপাড়া"],
            "বরগুনা": ["বরগুনা সদর", "আমতলী", "তালতলী", "পাথরঘাটা", "বেতাগী", "বামনা"],
            "ভোলা": ["ভোলা সদর", "বোরহানউদ্দিন", "দৌলতখান", "তজুমদ্দিন", "লালমোহন", "চরফ্যাশন", "মনপুরা"],
            "ঝালকাঠি": ["ঝালকাঠি সদর", "নলছিটি", "রাজাপুর", "কাঠালিয়া"],
            "পটুয়াখালী": ["পটুয়াখালী সদর", "দুমকি", "মির্জাগঞ্জ", "বাউফল", "গলাচিপা", "দশমিনা", "কলাপাড়া", "রাঙ্গাবালী"],
            "পিরোজপুর": ["পিরোজপুর সদর", "ইন্দুরকানী", "কাউখালী", "নেছারাবাদ", "নাজিরপুর", "ভাণ্ডারিয়া", "মঠবাড়িয়া"],
            "সিলেট": ["সিলেট সদর", "দক্ষিণ সুরমা", "গোলাপগঞ্জ", "বীণাবাজার", "জৈন্তাপুর", "গোয়াইনঘাট", "কোম্পানীগঞ্জ", "কানাঘাট", "জাকিরগঞ্জ", "বিশ্বনাথ", "বালাগঞ্জ", "ফেঞ্চুগঞ্জ", "ওসমানীনগর"],
            "হবিগঞ্জ": ["হবিগঞ্জ সদর", "নবীগঞ্জ", "বাহুবল", "চুনারুঘাট", "মাধবপুর", "লাখাই", "আজমিরীগঞ্জ", "বানিয়াচং", "শায়েস্তাগঞ্জ"],
            "মৌলভীবাজার": ["মৌলভীবাজার সদর", "শ্রীমঙ্গল", "কমলগঞ্জ", "রাজনগর", "কুলাউড়া", "জুড়ী", "বড়লেখা"],
            "সুনামগঞ্জ": ["সুনামগঞ্জ সদর", "দক্ষিণ সুনামগঞ্জ", "ছাতক", "দোয়ারাবাজার", "জগন্নাথপুর", "দিরাই", "শাল্লা", "ধর্মপাশা", "জামালগঞ্জ", "তাহিরপুর", "বিশ্বম্ভরপুর", "মধ্যনগর"],
            "রংপুর": ["রংপুর সদর", "মিঠাপুকুর", "পীরগঞ্জ", "কাউনিয়া", "পীরগাছা", "বদরগঞ্জ", "তারাগঞ্জ", "গঙ্গাচড়া"],
            "দিনাজপুর": ["দিনাজপুর সদর", "বিরল", "বোচাগঞ্জ", "কাহারোল", "বীরগঞ্জ", "খানসামা", "চিরিরবন্দর", "পার্বতীপুর", "ফুলবাড়ী", "নবাবগঞ্জ", "বিরামপুর", "হাকিমপুর", "ঘোড়াঘাট"],
            "গাইবান্ধা": ["গাইবান্ধা সদর", "সাদুল্লাপুর", "সুন্দরগঞ্জ", "গোবিন্দগঞ্জ", "পলাশবাড়ী", "ফুলছড়ি", "সাঘাটা"],
            "কুড়িগ্রাম": ["কুড়িগ্রাম সদর", "নাগেশ্বরী", "ভুরুঙ্গামারী", "ফুলবাড়ী", "রাজারহাট", "উলিপুর", "চিলমারী", "রৌমারী", "চর রাজীবপুর"],
            "লালমনিরহাট": ["লালমনিরহাট সদর", "আদিতমারী", "কালীগঞ্জ", "হাতীবান্ধা", "পাটগ্রাম"],
            "নীলফামারী": ["নীলফামারী সদর", "সৈয়দপুর", "ডোমার", "ডিমলা", "জলঢাকা", "কিশোরগঞ্জ"],
            "পঞ্চগড়": ["পঞ্চগড় সদর", "তেঁতুলিয়া", "বোদা", "আটোয়ারী", "দেবীগঞ্জ"],
            "ঠাকুরগাঁও": ["ঠাকুরগাঁও সদর", "পীরগঞ্জ", "রানীশংকৈল", "হরিপুর", "বালিয়াডাংগী"],
            "ময়মনসিংহ": ["ময়মনসিংহ সদর", "মুক্তাগাছা", "ফুলবাড়ীয়া", "ত্রিশাল", "ভালুকা", "গফরগাঁও", "নান্দাইল", "ঈশ্বরগঞ্জ", "ধোবাউড়া", "হালুয়াঘাট", "ফুলপুর", "তারাকান্দা"],
            "জামালপুর": ["জামালপুর সদর", "মেলান্দহ", "মাদারগঞ্জ", "ইসলামপুর", "দেওয়ানগঞ্জ", "সরিষাবাড়ী", "বকশীগঞ্জ"],
            "নেত্রকোনা": ["নেত্রকোনা সদর", "পূর্বধলা", "দুর্গাপুর", "কলমাকান্দা", "বারহাট্টা", "আটপাড়া", "কেন্দুয়া", "মদন", "খালিয়াজুরী", "মোহনগঞ্জ"],
            "শেরপুর": ["শেরপুর সদর", "নালীতাবাড়ী", "শ্রীবরদী", "ঝিনাইগাতী", "নকলা"]
        };

        function populateThana(selectedDistrict, selectedThana) {
            let thanaSelect = $('#thana');

            // Destroy Select2 if already initialized on thana so it clears stale cached options
            if ($.fn.select2 && thanaSelect.data('select2')) {
                thanaSelect.select2('destroy');
            }

            thanaSelect.empty();

            if (selectedDistrict && thanaMap[selectedDistrict]) {
                thanaSelect.append('<option value="">থানা নির্বাচন করুন...</option>');
                $.each(thanaMap[selectedDistrict], function(i, thana) {
                    let isSelected = (selectedThana && selectedThana === thana) ? 'selected' : '';
                    thanaSelect.append('<option value="' + thana + '" ' + isSelected + '>' + thana + '</option>');
                });
            } else {
                thanaSelect.append('<option value="">প্রথমে জেলা নির্বাচন করুন...</option>');
            }

            // Re-initialize Select2 on thanaSelect so it reads newly appended options
            if ($.fn.select2) {
                thanaSelect.select2({ width: '100%' });
            }
            thanaSelect.trigger('change');
        }

        $(document).on('change select2:select', '#district', function(e) {
            let selectedDistrict = $.trim($(this).val());
            let lastDistrict = $(this).data('last-district');
            if (lastDistrict === selectedDistrict && e.type === 'select2:select') {
                return;
            }
            $(this).data('last-district', selectedDistrict);
            populateThana(selectedDistrict, null);
        });

        // Initial check on load if district is pre-selected
        let initialDistrict = $.trim($('#district').val());
        if (initialDistrict) {
            let initialThana = "<?php echo e(old('thana', Auth::guard('customer')->user()->thana ?? '')); ?>";
            populateThana(initialDistrict, initialThana);
        }

        // ==========================================
        // 1. CART LOGIC (REMOVE, INCREASE, DECREASE)
        // ==========================================
        
        // Remove Item
        $(document).on('click', '.cart_remove', function(e) {
            e.preventDefault(); e.stopImmediatePropagation();
            var id = $(this).data("id");
            if (id) {
                $("#loading").show();
                $.ajax({
                    type: "GET",
                    url: "<?php echo e(route('cart.remove')); ?>",
                    data: { id: id },
                    success: function() { toastr.success('Success', 'Item removed'); window.location.reload(); },
                    error: function() { window.location.reload(); }
                });
            }
        });

        // Quantity Increment
        $('.checkout-qty .plus').on('click', function() {
            var rowId = $(this).closest('.checkout-qty').data('rowid');
            $("#loading").show();
            $.get("<?php echo e(route('cart.increment')); ?>", { id: rowId }, function() { window.location.reload(); });
        });

        // Quantity Decrement
        $('.checkout-qty .minus').on('click', function() {
            var rowId = $(this).closest('.checkout-qty').data('rowid');
            $("#loading").show();
            $.get("<?php echo e(route('cart.decrement')); ?>", { id: rowId }, function() { window.location.reload(); });
        });

        // ==========================================
        // 2. SHIPPING & TOTAL CALCULATION
        // ==========================================
        
        const baseSubtotal = parseFloat("<?php echo e($subtotal ?? 0); ?>");
        const baseDiscount = parseFloat("<?php echo e($discount ?? 0); ?>");
        const advanceAmount = parseFloat("<?php echo e($advance_amount ?? 0); ?>");
        const hasAdvance = <?php echo json_encode($hasAdvance ?? false, 15, 512) ?>;
        const requiresShipping = <?php echo json_encode($requires_shipping ?? false, 15, 512) ?>;
        const cartItems = <?php echo json_encode($cartItemsForJs ?? [], 15, 512) ?>;
        const hasAllFreeDelivery = <?php echo json_encode($hasAllFreeDelivery ?? false, 15, 512) ?>;

        // ⭐ Free Delivery Check Function
        function checkFreeDelivery() {
            // Check if all physical products have free_delivery = 1
            let allFreeDelivery = true;
            for (let i = 0; i < cartItems.length; i++) {
                let item = cartItems[i];
                // Skip digital products
                if (item.is_digital == 1) {
                    continue;
                }
                // If any physical product doesn't have free_delivery, return false
                if (item.free_delivery != 1) {
                    allFreeDelivery = false;
                    break;
                }
            }
            return allFreeDelivery;
        }

        // এরিয়া পরিবর্তন হলে শিপিং চার্জ আপডেট
        $('#area').on('change', function () {
            var selectedCharge = parseFloat($('option:selected', this).attr('data-charge')) || 0;
            
            // ⭐ Free Delivery Check - যদি সব প্রোডাক্ট free delivery eligible হয়, shipping charge 0
            var isFreeDelivery = checkFreeDelivery();
            var shippingCharge = isFreeDelivery ? 0 : selectedCharge;
            
            var grandTotal = baseSubtotal + shippingCharge - baseDiscount;
            var dueAmount = hasAdvance ? (grandTotal - advanceAmount) : 0;

            // টেক্সট আপডেট
            $('#shippingAmount').text('৳ ' + shippingCharge.toFixed(2));
            $('#grandTotalAmount').text('৳ ' + grandTotal.toFixed(2));
            
            if (hasAdvance) {
                $('#dueAmountCell').text('৳ ' + dueAmount.toFixed(2));
                $('#dueAmountText').text(dueAmount.toFixed(2));
            }

            // ব্যাকএন্ডে শিপিং চার্জ সেট করা (free delivery হলে 0 পাঠাবে)
            if (isFreeDelivery) {
                $.get('<?php echo e(route("shipping.charge")); ?>', { id: 'free_delivery' });
            } else {
                $.get('<?php echo e(route("shipping.charge")); ?>', { id: $(this).val() });
            }
            
            // এরিয়া চেঞ্জ করলেও ইনকমপ্লিট অর্ডার আপডেট হবে (যদি নাম/ফোন/ঠিকানা থাকে)
            saveIncompleteOrder();
        });

        // ⭐ Page Load হওয়ার সময় Free Delivery Check করে Initial Shipping Charge Set করা
        $(document).ready(function() {
            // Check free delivery on page load
            var isFreeDeliveryOnLoad = hasAllFreeDelivery || checkFreeDelivery();
            
            if (isFreeDeliveryOnLoad) {
                var shippingCharge = 0;
                var grandTotal = baseSubtotal + shippingCharge - baseDiscount;
                var dueAmount = hasAdvance ? (grandTotal - advanceAmount) : 0;

                // টেক্সট আপডেট
                $('#shippingAmount').text('৳ ' + shippingCharge.toFixed(2));
                $('#grandTotalAmount').text('৳ ' + grandTotal.toFixed(2));
                
                if (hasAdvance) {
                    $('#dueAmountCell').text('৳ ' + dueAmount.toFixed(2));
                    $('#dueAmountText').text(dueAmount.toFixed(2));
                }

                // ব্যাকএন্ডে শিপিং চার্জ 0 সেট করা
                $.get('<?php echo e(route("shipping.charge")); ?>', { id: 'free_delivery' });
            } else {
                // Free delivery না হলে current shipping charge use করবে
                var currentShipping = parseFloat($('#shippingAmount').text().replace(/[৳,\s]/g, '').trim()) || 0;
                var grandTotal = baseSubtotal + currentShipping - baseDiscount;
                var dueAmount = hasAdvance ? (grandTotal - advanceAmount) : 0;
                
                // Grand total update
                $('#grandTotalAmount').text('৳ ' + grandTotal.toFixed(2));
                
                if (hasAdvance) {
                    $('#dueAmountCell').text('৳ ' + dueAmount.toFixed(2));
                    $('#dueAmountText').text(dueAmount.toFixed(2));
                }
            }
        });

        // ==========================================
        // 3. INCOMPLETE ORDER LOGIC (MAIN REQUEST)
        // ==========================================

        function saveIncompleteOrder() {
            // ১. যদি ইউজার অর্ডার সাবমিট করে ফেলে, তাহলে আর সেভ হবে না
            if (isSubmitting) return;

            // পুরনো টাইমার ক্লিয়ার করা (যাতে বারবার রিকোয়েস্ট না যায়)
            if (incompleteOrderTimer) clearTimeout(incompleteOrderTimer);

            // ২ সেকেন্ড পর চেক করবে
            incompleteOrderTimer = setTimeout(() => {
                var name = $('input[name="name"]').val();
                var phone = $('input[name="phone"]').val();
                var address = $('input[name="address"]').val();
                
                // ২. লজিক: নাম, ফোন এবং ঠিকানা - তিনটিই থাকতে হবে। 
                // যদি একাও মিসিং থাকে, তাহলে ইনকমপ্লিট অর্ডার সেভ হবে না।
                if (!name || !phone || !address) {
                    return; 
                }

                // ক্যালকুলেশন
                var selectedCharge = parseFloat($('#area option:selected').attr('data-charge')) || 0;
                // ⭐ Free Delivery Check
                var isFreeDelivery = checkFreeDelivery();
                var shippingCharge = isFreeDelivery ? 0 : selectedCharge;
                var total = (baseSubtotal + shippingCharge - baseDiscount).toFixed(2);

                // ডাটা পাঠানো
                $.ajax({
                    url: '<?php echo e(route("incomplete.order.store")); ?>',
                    type: 'POST',
                    contentType: 'application/json',
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    data: JSON.stringify({
                        name: name,
                        phone: phone,
                        address: address,
                        items: cartItems,
                        total_amount: total
                    })
                });
            }, 2000); // ২ সেকেন্ড ডিলে
        }

        // ফর্মের যেকোনো ইনপুট চেঞ্জ হলে এই ফাংশন কল হবে
        $('#checkout-form input, #checkout-form select, #checkout-form textarea').on('input change', function() {
             if($(this).attr('name') !== 'payment_method') {
                 saveIncompleteOrder();
             }
        });

        // ==========================================
        // 4. FORM SUBMISSION & VALIDATION
        // ==========================================

        $('#checkout-form').on('submit', function(e) {
            // পেমেন্ট মেথড চেক
            var paymentMethod = $('input[name="payment_method"]:checked').val();
            
            if (!paymentMethod) {
                e.preventDefault();
                toastr.error('অর্ডার সম্পন্ন করতে পেমেন্ট মেথড নির্বাচন করুন।', 'Error');
                $('#payment-error').show();
                $('html, body').animate({ scrollTop: $(".checkout-card .fa-wallet").offset().top - 150 }, 500);
                $('.btn-place-order').prop('disabled', false);
                return false;
            } else {
                $('#payment-error').hide();

                // ৩. অর্ডার সাবমিট হচ্ছে, তাই ইনকমপ্লিট টাইমার বন্ধ করে দেওয়া হলো
                isSubmitting = true; 
                if(incompleteOrderTimer) {
                    clearTimeout(incompleteOrderTimer);
                }
                
                // ফর্ম সাবমিট হতে দিন...
            }
        });

        // পেমেন্ট সিলেক্ট করলে এরর হাইড হবে
        $('input[name="payment_method"]').on('change', function() {
            $('#payment-error').hide();
        });
    });
</script>

<script type="text/javascript">
    window.dataLayer = window.dataLayer || [];

    (function () {
        const items        = <?php echo json_encode($cartItemsForJs, 15, 512) ?>;
        const hasAdvance   = <?php echo json_encode($hasAdvance, 15, 512) ?>;
        const advanceAmount= parseFloat("<?php echo e($advance_amount); ?>") || 0;
        const grandTotal   = parseFloat("<?php echo e($grand_total); ?>") || 0;
        const payableNow   = hasAdvance ? advanceAmount : grandTotal;
        const coupon       = <?php echo json_encode(Session::get('coupon_code', null), 512) ?>;

        const ga4Items = items.map(function (item, index) {
            return {
                item_id: String(item.id),
                item_name: item.name,
                quantity: Number(item.qty),
                price: Number(item.price),
                index: index
            };
        });

        // GA4: begin_checkout
        if (ga4Items.length) {
            window.dataLayer.push({ ecommerce: null });
            window.dataLayer.push({
                event: "begin_checkout",
                ecommerce: {
                    currency: "BDT",
                    value: payableNow,
                    coupon: coupon,
                    items: ga4Items
                }
            });
        }

        // Facebook Pixel: InitiateCheckout
        if (typeof fbq === "function" && items.length) {
            fbq("track", "InitiateCheckout", {
                value: payableNow,
                currency: "BDT",
                num_items: items.length,
                content_ids: items.map(function(i){ return i.id; }),
                contents: items.map(function(i){
                    return {id: i.id, quantity: i.qty, item_price: i.price};
                }),
                coupon: coupon || undefined
            });
        }

        // On form submit: GA4 add_payment_info + Pixel AddPaymentInfo
        document.addEventListener("DOMContentLoaded", function () {
            var form = document.getElementById("checkout-form");
            if (!form) return;

            form.addEventListener("submit", function () {
                var paymentInput  = form.querySelector('input[name="payment_method"]:checked');
                var paymentMethod = paymentInput ? paymentInput.value : null;

                // GA4 add_payment_info
                window.dataLayer.push({ ecommerce: null });
                window.dataLayer.push({
                    event: "add_payment_info",
                    payment_type: paymentMethod,
                    ecommerce: {
                        currency: "BDT",
                        value: payableNow,
                        coupon: coupon,
                        items: ga4Items
                    }
                });

                // Facebook Pixel: AddPaymentInfo
                if (typeof fbq === "function" && items.length) {
                    fbq("track", "AddPaymentInfo", {
                        value: payableNow,
                        currency: "BDT",
                        payment_method: paymentMethod,
                        num_items: items.length,
                        content_ids: items.map(function(i){ return i.id; })
                    });
                }
            });
        });
    })();

</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('frontEnd.layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\MD RAMJAN ALI\Development\e-commerce\resources\views/frontEnd/layouts/customer/checkout.blade.php ENDPATH**/ ?>