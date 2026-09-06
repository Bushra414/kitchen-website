@extends('layouts.app')

@section('title', app()->getLocale() === 'ar' ? 'إتمام الطلب بأمان — شركة عباده للأجهزة الكهربائية' : 'Secure Checkout —
    Ebadah Company')

@section('content')
    <div class="checkout-page section">
        <div class="container">

            <div class="checkout-header reveal-up">
                <span
                    class="section-label">{{ app()->getLocale() === 'ar' ? 'الدفع والتوصيل' : 'Checkout & Dispatch' }}</span>
                <h1 class="checkout-title">{{ app()->getLocale() === 'ar' ? 'إتمام الطلب الآمن' : 'Secure Checkout' }}</h1>
                <p class="checkout-sub">
                    {{ app()->getLocale() === 'ar' ? 'يرجى مراجعة تفاصيل التوصيل واختيار طريقة الدفع المفضلة لديك.' : 'Please review your delivery destination and select your preferred payment method.' }}
                </p>
            </div>

            <form id="checkout-form" method="POST" action="{{ route('checkout.process') }}" class="checkout-grid">
                @csrf

                <!-- Left: Shipping & Payment Details Form -->
                <div class="checkout-form-card">

                    <h3 class="checkout-card-heading">
                        <span>1.</span>
                        {{ app()->getLocale() === 'ar' ? 'معلومات التوصيل والعميل' : 'Customer & Shipping Address' }}
                    </h3>

                    <div class="form-row">
                        <div class="form-group" style="flex: 1;">
                            <label class="form-label"
                                for="customer_name">{{ app()->getLocale() === 'ar' ? 'الاسم الكامل *' : 'Full Name *' }}</label>
                            <input type="text" id="customer_name" name="customer_name"
                                value="{{ auth()->user()->name ?? old('customer_name') }}" class="form-input" required
                                placeholder="e.g. Tarek El-Gammal">
                        </div>
                        <div class="form-group" style="flex: 1;">
                            <label class="form-label"
                                for="customer_phone">{{ app()->getLocale() === 'ar' ? 'رقم الهاتف المحمول *' : 'Mobile Phone (Egypt) *' }}</label>
                            <input type="tel" id="customer_phone" name="customer_phone"
                                value="{{ auth()->user()->phone ?? old('customer_phone') }}" class="form-input" required
                                placeholder="+20 10 1234 5678">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label"
                            for="customer_email">{{ app()->getLocale() === 'ar' ? 'البريد الإلكتروني لتأكيد الطلب *' : 'Email Address for Receipt *' }}</label>
                        <input type="email" id="customer_email" name="customer_email"
                            value="{{ auth()->user()->email ?? old('customer_email') }}" class="form-input" required
                            placeholder="you@example.com">
                    </div>

                    <div class="form-group">
                        <label class="form-label"
                            for="shipping_address">{{ app()->getLocale() === 'ar' ? 'عنوان الشحن بالتفصيل (الشارع، العمارة، الشقة) *' : 'Detailed Street Address (Building, Floor, Apartment) *' }}</label>
                        <textarea id="shipping_address" name="shipping_address" rows="3" class="form-input" required
                            placeholder="Villa / Building, Street name, Landmark...">{{ auth()->user()->address ?? old('shipping_address') }}</textarea>
                    </div>

                    <div class="form-row">
                        <div class="form-group" style="flex: 1;">
                            <label class="form-label"
                                for="city">{{ app()->getLocale() === 'ar' ? 'المدينة / المنطقة *' : 'City / Area *' }}</label>
                            <input type="text" id="city" name="city"
                                value="{{ auth()->user()->city ?? old('city', 'Cairo') }}" class="form-input" required
                                placeholder="e.g. New Cairo / 6th of October">
                        </div>
                        <div class="form-group" style="flex: 1;">
                            <label class="form-label"
                                for="governorate">{{ app()->getLocale() === 'ar' ? 'المحافظة *' : 'Governorate (Egypt) *' }}</label>
                            <select id="governorate" name="governorate" class="form-input" required>
                                <option value="Cairo" selected>Cairo (القاهرة)</option>
                                <option value="Giza">Giza (الجيزة)</option>
                                <option value="Alexandria">Alexandria (الإسكندرية)</option>
                                <option value="Qalyubia">Qalyubia (القليوبية)</option>
                                <option value="Sharqia">Sharqia (الشرقية)</option>
                                <option value="Dakahlia">Dakahlia (الدقهلية)</option>
                                <option value="Red Sea">Red Sea / Hurghada (البحر الأحمر)</option>
                                <option value="South Sinai">South Sinai / Sharm (جنوب سيناء)</option>
                                <option value="Other">Other Governorates (باقي المحافظات)</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label"
                            for="notes">{{ app()->getLocale() === 'ar' ? 'ملاحظات إضافية لمندوب التوصيل (اختياري)' : 'Special Delivery Notes (Optional)' }}</label>
                        <input type="text" id="notes" name="notes" class="form-input"
                            placeholder="{{ app()->getLocale() === 'ar' ? 'مثال: يرجى الاتصال قبل الوصول' : 'e.g. Call before arrival, leave at reception' }}">
                    </div>

                    <!-- 2. Payment Method -->
                    <h3 class="checkout-card-heading" style="margin-top: 2.5rem;">
                        <span>2.</span> {{ app()->getLocale() === 'ar' ? 'طريقة الدفع' : 'Payment Method' }}
                    </h3>

                    <div class="payment-methods-grid">
                        <label class="payment-opt-card active">
                            <input type="radio" name="payment_method" value="cod" checked class="sr-only">
                            <div class="payment-opt-icon">💵</div>
                            <div class="payment-opt-title">
                                {{ app()->getLocale() === 'ar' ? 'الدفع عند الاستلام (COD)' : 'Cash on Delivery (COD)' }}
                            </div>
                            <div class="payment-opt-desc">
                                {{ app()->getLocale() === 'ar' ? 'ادفع نقداً لمندوب الشحن عند فحص واستلام شحنتك.' : 'Pay in cash upon inspecting and receiving your package.' }}
                            </div>
                        </label>

                        <label class="payment-opt-card">
                            <input type="radio" name="payment_method" value="card" class="sr-only">
                            <div class="payment-opt-icon">💳</div>
                            <div class="payment-opt-title">
                                {{ app()->getLocale() === 'ar' ? 'بطاقة بنكية (Visa / Mastercard)' : 'Credit / Debit Card' }}
                            </div>
                            <div class="payment-opt-desc">
                                {{ app()->getLocale() === 'ar' ? 'دفع إلكتروني آمن ومشفر ٢٥٦-بت عبر البنك.' : 'Secure 256-bit encrypted online bank payment.' }}
                            </div>
                        </label>

                        <label class="payment-opt-card">
                            <input type="radio" name="payment_method" value="meeza" class="sr-only">
                            <div class="payment-opt-icon">🇪🇬</div>
                            <div class="payment-opt-title">
                                {{ app()->getLocale() === 'ar' ? 'بطاقة ميزة الوطنية' : 'Meeza National Card' }}</div>
                            <div class="payment-opt-desc">
                                {{ app()->getLocale() === 'ar' ? 'بطاقات الدفع الوطنية المصرية الصادرة من كافة البنوك.' : 'Egyptian national payment cards issued by all banks.' }}
                            </div>
                        </label>
                    </div>

                </div>

                <!-- Right: Order Summary Sidebar -->
                <div class="checkout-summary-card">
                    <h3 class="checkout-card-heading" style="font-size: 1.25rem;">
                        {{ app()->getLocale() === 'ar' ? 'ملخص الحقيبة' : 'Order Summary' }}
                    </h3>

                    <!-- Dynamic Item List Injected from LocalStorage Cart -->
                    <div class="checkout-items-list" id="checkout-items-list">
                        <!-- Populated via JS -->
                    </div>

                    <!-- Hidden inputs container for cart items submission -->
                    <div id="checkout-hidden-inputs"></div>

                    <!-- Totals Breakdown -->
                    <div class="checkout-totals-block">
                        <div class="checkout-total-row">
                            <span>{{ app()->getLocale() === 'ar' ? 'المجموع الفرعي' : 'Subtotal' }}</span>
                            <span class="tabular" id="checkout-subtotal">EGP 0</span>
                        </div>

                        <div class="checkout-total-row">
                            <span>{{ app()->getLocale() === 'ar' ? 'مصاريف الشحن والتوصيل' : 'Express Shipping (Egypt)' }}</span>
                            <span class="tabular" id="checkout-shipping">EGP 0</span>
                        </div>

                        <div class="checkout-total-row checkout-grand-total">
                            <span>{{ app()->getLocale() === 'ar' ? 'الإجمالي النهائي' : 'Grand Total' }}</span>
                            <span class="tabular" id="checkout-total"
                                style="color: var(--gold); font-weight: 700; font-size: 1.375rem;">EGP 0</span>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" id="place-order-btn" class="btn btn-primary btn-lg"
                        style="width: 100%; margin-top: 1.5rem; height: 56px;">
                        <span>{{ app()->getLocale() === 'ar' ? 'تأكيد ودفع الطلب الآن' : 'Place & Confirm Order' }}</span>
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 12h14m-7-7 7 7-7 7" />
                        </svg>
                    </button>

                    <div class="checkout-security-notice">
                        <div style="display: flex; align-items: center; gap: 0.5rem; justify-content: center;">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" style="color: var(--gold);">
                                <rect width="18" height="11" x="3" y="11" rx="2" ry="2" />
                                <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                            </svg>
                            <span>🔒 256-Bit SSL Encrypted Checkout</span>
                        </div>
                        <div style="margin-top: 0.25rem; font-size: 0.75rem; color: var(--ink-3);">
                            {{ app()->getLocale() === 'ar' ? 'معاينة واستلام مضمون مع إمكانية الإرجاع خلال ٣٠ يوماً.' : 'Guaranteed satisfaction with 30-day returns.' }}
                        </div>
                    </div>

                </div>

            </form>

        </div>
    </div>
@endsection
