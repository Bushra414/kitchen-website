@extends('layouts.app')

@section('title', app()->getLocale() === 'ar' ? 'إتمام الطلب — شركة عباده للأجهزة الكهربائية' : 'Secure Checkout — Ebadah Company')

@section('content')
    <div class="checkout-page section">
        <div class="container">

            <div class="checkout-header reveal-up">
                <span class="section-label">{{ app()->getLocale() === 'ar' ? 'الدفع والتوصيل' : 'Checkout & Dispatch' }}</span>
                <h1 class="checkout-title">{{ app()->getLocale() === 'ar' ? 'إتمام الطلب (الدفع عند الاستلام)' : 'Order Confirmation (Cash on Delivery)' }}</h1>
                <p class="checkout-sub">
                    {{ app()->getLocale() === 'ar' ? 'راجع تفاصيل طلبك وعنوان التوصيل لتأكيد الشحن فوراً.' : 'Review your order summary and delivery details to confirm immediate dispatch.' }}
                </p>
            </div>

            <form id="checkout-form" method="POST" action="{{ loc_route('checkout.process') }}" class="checkout-grid">
                @csrf

                <!-- Left: Shipping & Confirmation Details Form -->
                <div class="checkout-form-card">

                    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.5rem; margin-bottom: 1rem;">
                        <h3 class="checkout-card-heading" style="margin-bottom: 0;">
                            <span>1.</span>
                            {{ app()->getLocale() === 'ar' ? 'بيانات العميل وعنوان التوصيل' : 'Customer & Delivery Address' }}
                        </h3>
                        <span class="badge badge-neutral" style="font-size: 0.75rem; font-weight: 500; display: inline-flex; align-items: center; gap: 0.35rem;">
                            <span>💾</span>
                            <span>{{ app()->getLocale() === 'ar' ? 'يُحفظ تلقائياً بحسابك' : 'Permanently Saved' }}</span>
                        </span>
                    </div>

                    @if(isset($savedAddresses) && $savedAddresses->count() > 0)
                        <div class="form-group" style="margin-bottom: 1.25rem; background: var(--surface); padding: 0.875rem; border-radius: 0.5rem; border: 1px solid var(--border-subtle);">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.4rem;">
                                <label class="form-label" for="saved_address_picker" style="margin: 0; font-size: 0.8125rem; font-weight: 600;">
                                    {{ app()->getLocale() === 'ar' ? 'اختر من العناوين المحفوظة:' : 'Choose from Saved Addresses:' }}
                                </label>
                                <a href="{{ loc_route('account') }}?tab=addresses" target="_blank" style="font-size: 0.75rem; color: var(--gold); text-decoration: underline;">
                                    {{ app()->getLocale() === 'ar' ? 'إدارة العناوين ↗' : 'Manage Addresses ↗' }}
                                </a>
                            </div>
                            <select id="saved_address_picker" class="form-input" style="font-size: 0.8125rem; height: 45px;">
                                <option value="">{{ app()->getLocale() === 'ar' ? '— اختر من العناوين المحفوظة أو أدخل عنواناً جديداً —' : '— Select a saved address or enter a new one —' }}</option>
                                @foreach($savedAddresses as $addr)
                                    <option value="{{ $addr->id }}"
                                        data-name="{{ $addr->recipient_name }}"
                                        data-phone="{{ $addr->phone }}"
                                        data-address="{{ $addr->address_line }}"
                                        data-city="{{ $addr->city }}"
                                        data-governorate="{{ $addr->governorate }}"
                                        {{ ($defaultAddress && $defaultAddress->id === $addr->id) ? 'selected' : '' }}>
                                        {{ $addr->label === 'home' ? '🏠 ' : ($addr->label === 'office' ? '🏢 ' : '📍 ') }}
                                        {{ $addr->recipient_name }} — {{ $addr->address_line }}, {{ $addr->city }} ({{ $addr->governorate }})
                                        {{ $addr->is_default_shipping ? (app()->getLocale() === 'ar' ? ' [افتراضي]' : ' [Default]') : '' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger" style="background: rgba(239, 68, 68, 0.1); border: 1px solid #ef4444; color: #ef4444; padding: 0.875rem 1.25rem; border-radius: 0.5rem; margin-bottom: 1.5rem; font-size: 0.875rem;">
                            ⚠️ {{ session('error') }}
                        </div>
                    @endif

                    <div class="form-row">
                        <div class="form-group" style="flex: 1;">
                            <label class="form-label" for="customer_name">{{ app()->getLocale() === 'ar' ? 'الاسم الكامل *' : 'Full Name *' }}</label>
                            <input type="text" id="customer_name" name="customer_name"
                                value="{{ old('customer_name', $defaultAddress->recipient_name ?? $user->name ?? '') }}" class="form-input auto-sync-address" required
                                placeholder="{{ app()->getLocale() === 'ar' ? 'مثال: طارق الجمال' : 'e.g. Tarek El-Gammal' }}">
                        </div>
                        <div class="form-group" style="flex: 1;">
                            <label class="form-label" for="customer_phone">{{ app()->getLocale() === 'ar' ? 'رقم الهاتف المحمول للتوصيل *' : 'Mobile Phone (Egypt) *' }}</label>
                            <input type="tel" id="customer_phone" name="customer_phone"
                                value="{{ old('customer_phone', $defaultAddress->phone ?? $user->phone ?? '') }}" class="form-input auto-sync-address" required
                                placeholder="+20 10 1234 5678">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="customer_email">{{ app()->getLocale() === 'ar' ? 'البريد الإلكتروني لإرسال الفاتورة *' : 'Email Address for Order Receipt *' }}</label>
                        <input type="email" id="customer_email" name="customer_email"
                            value="{{ old('customer_email', $user->email ?? '') }}" class="form-input" required
                            placeholder="you@example.com">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="shipping_address">{{ app()->getLocale() === 'ar' ? 'العنوان بالتفصيل (الشارع، العمارة، الشقة، علامة مميزة) *' : 'Detailed Street Address (Building, Floor, Apartment, Landmark) *' }}</label>
                        <textarea id="shipping_address" name="shipping_address" rows="3" class="form-input auto-sync-address" required
                            placeholder="{{ app()->getLocale() === 'ar' ? 'مثال: فيلا ١٤، شارع النزهة، بجوار بنك مصر...' : 'Villa / Building 14, Street name, near landmark...' }}">{{ old('shipping_address', $defaultAddress->address_line ?? $user->address ?? '') }}</textarea>
                    </div>

                    <div class="form-row">
                        <div class="form-group" style="flex: 1;">
                            <label class="form-label" for="city">{{ app()->getLocale() === 'ar' ? 'المدينة / المنطقة *' : 'City / Area *' }}</label>
                            <input type="text" id="city" name="city"
                                value="{{ old('city', $defaultAddress->city ?? $user->city ?? 'Cairo') }}" class="form-input auto-sync-address" required
                                placeholder="e.g. New Cairo / 6th of October / Heliopolis">
                        </div>
                        <div class="form-group" style="flex: 1;">
                            <label class="form-label" for="governorate">{{ app()->getLocale() === 'ar' ? 'المحافظة *' : 'Governorate (Egypt) *' }}</label>
                            @php
                                $selectedGov = old('governorate', $defaultAddress->governorate ?? $user->governorate ?? 'Cairo');
                            @endphp
                            <select id="governorate" name="governorate" class="form-input auto-sync-address" required>
                                <option value="Cairo" {{ $selectedGov === 'Cairo' ? 'selected' : '' }}>Cairo (القاهرة)</option>
                                <option value="Giza" {{ $selectedGov === 'Giza' ? 'selected' : '' }}>Giza (الجيزة)</option>
                                <option value="Alexandria" {{ $selectedGov === 'Alexandria' ? 'selected' : '' }}>Alexandria (الإسكندرية)</option>
                                <option value="Qalyubia" {{ $selectedGov === 'Qalyubia' ? 'selected' : '' }}>Qalyubia (القليوبية)</option>
                                <option value="Sharqia" {{ $selectedGov === 'Sharqia' ? 'selected' : '' }}>Sharqia (الشرقية)</option>
                                <option value="Dakahlia" {{ $selectedGov === 'Dakahlia' ? 'selected' : '' }}>Dakahlia (الدقهلية)</option>
                                <option value="Gharbia" {{ $selectedGov === 'Gharbia' ? 'selected' : '' }}>Gharbia (الغربية)</option>
                                <option value="Monufia" {{ $selectedGov === 'Monufia' ? 'selected' : '' }}>Monufia (المنوفية)</option>
                                <option value="Beheira" {{ $selectedGov === 'Beheira' ? 'selected' : '' }}>Beheira (البحيرة)</option>
                                <option value="Kafr El Sheikh" {{ $selectedGov === 'Kafr El Sheikh' ? 'selected' : '' }}>Kafr El Sheikh (كفر الشيخ)</option>
                                <option value="Damietta" {{ $selectedGov === 'Damietta' ? 'selected' : '' }}>Damietta (دمياط)</option>
                                <option value="Port Said" {{ $selectedGov === 'Port Said' ? 'selected' : '' }}>Port Said (بورسعيد)</option>
                                <option value="Ismailia" {{ $selectedGov === 'Ismailia' ? 'selected' : '' }}>Ismailia (الإسماعيلية)</option>
                                <option value="Suez" {{ $selectedGov === 'Suez' ? 'selected' : '' }}>Suez (السويس)</option>
                                <option value="Red Sea" {{ $selectedGov === 'Red Sea' ? 'selected' : '' }}>Red Sea / Hurghada (البحر الأحمر)</option>
                                <option value="South Sinai" {{ $selectedGov === 'South Sinai' ? 'selected' : '' }}>South Sinai / Sharm (جنوب سيناء)</option>
                                <option value="Faiyum" {{ $selectedGov === 'Faiyum' ? 'selected' : '' }}>Faiyum (الفيوم)</option>
                                <option value="Beni Suef" {{ $selectedGov === 'Beni Suef' ? 'selected' : '' }}>Beni Suef (بني سويف)</option>
                                <option value="Minya" {{ $selectedGov === 'Minya' ? 'selected' : '' }}>Minya (المنيا)</option>
                                <option value="Asyut" {{ $selectedGov === 'Asyut' ? 'selected' : '' }}>Asyut (أسيوط)</option>
                                <option value="Sohag" {{ $selectedGov === 'Sohag' ? 'selected' : '' }}>Sohag (سوهاج)</option>
                                <option value="Qena" {{ $selectedGov === 'Qena' ? 'selected' : '' }}>Qena (قنا)</option>
                                <option value="Luxor" {{ $selectedGov === 'Luxor' ? 'selected' : '' }}>Luxor (الأقصر)</option>
                                <option value="Aswan" {{ $selectedGov === 'Aswan' ? 'selected' : '' }}>Aswan (أسوان)</option>
                                <option value="Matrouh" {{ $selectedGov === 'Matrouh' ? 'selected' : '' }}>Matrouh (مطروح)</option>
                                <option value="Other" {{ $selectedGov === 'Other' ? 'selected' : '' }}>Other Governorates (باقي المحافظات)</option>
                            </select>
                        </div>
                    </div>

                    <!-- Live Address Sync Indicator & Save Button -->
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 0.5rem; margin-bottom: 1.25rem; flex-wrap: wrap; gap: 0.5rem; padding: 0.5rem 0.75rem; background: var(--surface); border-radius: 0.375rem; border: 1px dashed var(--border-subtle);">
                        <span id="address-sync-status" style="font-size: 0.75rem; color: var(--ink-3); display: inline-flex; align-items: center; gap: 0.35rem;">
                            <span style="color: #10b981;">✓</span>
                            <span>{{ app()->getLocale() === 'ar' ? 'العنوان محفوظ تلقائياً بحسابك ويتم تحديثه دائماً.' : 'Address is permanently saved and updatable in your profile.' }}</span>
                        </span>
                        <button type="button" id="save-address-btn" class="btn btn-secondary btn-sm" style="font-size: 0.75rem; padding: 0.2rem 0.65rem; height: auto; display: inline-flex; align-items: center; gap: 0.35rem;">
                            <span>💾</span>
                            <span id="save-address-btn-text">{{ app()->getLocale() === 'ar' ? 'حفظ وتحديث العنوان الآن' : 'Save Address Now' }}</span>
                        </button>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="notes">{{ app()->getLocale() === 'ar' ? 'ملاحظات إضافية لمندوب الشحن والتوصيل (اختياري)' : 'Special Delivery Notes (Optional)' }}</label>
                        <input type="text" id="notes" name="notes" value="{{ old('notes') }}" class="form-input"
                            placeholder="{{ app()->getLocale() === 'ar' ? 'مثال: يرجى الاتصال هاتفياً قبل الوصول بوقت كافٍ' : 'e.g. Call before delivery, leave with concierge' }}">
                    </div>

                    <!-- 2. Simplified Payment Method: Cash on Delivery ONLY -->
                    <h3 class="checkout-card-heading" style="margin-top: 2.5rem;">
                        <span>2.</span> {{ app()->getLocale() === 'ar' ? 'طريقة الدفع المؤكدة' : 'Payment Method' }}
                    </h3>

                    <div class="payment-methods-single" style="margin-top: 1rem;">
                        <input type="hidden" name="payment_method" value="cod">
                        
                        <div class="payment-opt-card active" style="cursor: default; border: 2px solid var(--gold); background: var(--surface-card); padding: 1.25rem; border-radius: 0.75rem; display: flex; align-items: flex-start; gap: 1rem;">
                            <div class="payment-opt-icon" style="font-size: 2rem; line-height: 1;">💵</div>
                            <div style="flex: 1;">
                                <div style="display: flex; align-items: center; justify-content: space-between; gap: 0.5rem; margin-bottom: 0.35rem;">
                                    <span style="font-weight: 700; color: var(--ink); font-size: 1rem;">
                                        {{ app()->getLocale() === 'ar' ? 'الدفع نقداً عند الاستلام (Cash on Delivery)' : 'Cash on Delivery (COD)' }}
                                    </span>
                                    <span class="badge badge-success" style="font-size: 0.75rem;">
                                        {{ app()->getLocale() === 'ar' ? 'متاح ومؤكد' : 'Available & Confirmed' }}
                                    </span>
                                </div>
                                <p style="font-size: 0.8125rem; color: var(--ink-2); margin: 0; line-height: 1.5;">
                                    {{ app()->getLocale() === 'ar' 
                                        ? 'ادفع نقداً لمندوب الشحن فور استلام وفحص أواني ومستلزمات الطهي الخاصة بك. لا يلزم أي دفع إلكتروني مسبق.' 
                                        : 'Pay in cash directly to the courier upon inspecting and receiving your kitchen essentials. No prepayment required.' }}
                                </p>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Right: Interactive Order Summary Sidebar -->
                <div class="checkout-summary-card">
                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1rem;">
                        <h3 class="checkout-card-heading" style="font-size: 1.25rem; margin: 0;">
                            {{ app()->getLocale() === 'ar' ? 'ملخص الحقيبة' : 'Order Summary' }}
                        </h3>
                        <button type="button" onclick="window.clearCart()" style="background: none; border: none; font-size: 0.75rem; color: #ef4444; cursor: pointer; text-decoration: underline;" id="checkout-clear-btn">
                            {{ app()->getLocale() === 'ar' ? 'إفراغ الحقيبة' : 'Clear Bag' }}
                        </button>
                    </div>

                    <!-- Dynamic Item List Injected from Session / Sanitized Cart -->
                    <div class="checkout-items-list" id="checkout-items-list" style="max-height: 380px; overflow-y: auto; padding-right: 0.25rem;">
                        <!-- Populated via JS -->
                    </div>

                    <!-- Hidden inputs container for cart items submission -->
                    <div id="checkout-hidden-inputs"></div>

                    <!-- Interactive AJAX Promo Code Section -->
                    <div class="checkout-promo-box" id="checkout-promo-box" style="margin: 1.25rem 0; padding: 0.875rem 1rem; background: var(--surface-card); border: 1px dashed var(--border-subtle); border-radius: 0.75rem;">
                        <label for="promo_code_input" style="font-size: 0.8125rem; font-weight: 600; color: var(--ink); display: flex; align-items: center; justify-content: space-between; margin-bottom: 0.5rem;">
                            <span style="display: flex; align-items: center; gap: 0.35rem;">
                                <span>🎟️</span>
                                <span>{{ app()->getLocale() === 'ar' ? 'هل لديك كود خصم؟' : 'Have a Promo Code?' }}</span>
                            </span>
                            <span style="font-size: 0.6875rem; color: var(--gold); font-family: var(--font-mono); font-weight: 600;">
                                {{ app()->getLocale() === 'ar' ? 'خصم فوري' : 'Instant Discount' }}
                            </span>
                        </label>

                        <!-- Input Group -->
                        <div class="promo-input-group" id="promo-input-group" style="display: flex; gap: 0.5rem;">
                            <input type="text" id="promo_code_input" class="form-input"
                                placeholder="{{ app()->getLocale() === 'ar' ? 'أدخل الكود (مثال: CHEF10)' : 'Enter code (e.g. CHEF10)' }}"
                                style="text-transform: uppercase; font-family: var(--font-mono); font-weight: 700; font-size: 0.8125rem; letter-spacing: 0.05em; height: 38px; padding: 0.4rem 0.75rem; flex: 1;">
                            <button type="button" id="apply-promo-btn" class="btn btn-secondary btn-sm" style="height: 38px; padding: 0 1rem; font-weight: 600; flex-shrink: 0;">
                                <span id="apply-promo-btn-text">{{ app()->getLocale() === 'ar' ? 'تطبيق' : 'Apply' }}</span>
                                <span id="apply-promo-btn-spinner" style="display: none;">⏳</span>
                            </button>
                        </div>

                        <!-- Applied Promo Success Pill -->
                        <div id="promo-applied-badge" style="display: none; align-items: center; justify-content: space-between; padding: 0.5rem 0.75rem; background: rgba(16, 185, 129, 0.1); border: 1px solid rgba(16, 185, 129, 0.3); border-radius: 0.5rem;">
                            <div style="display: flex; align-items: center; gap: 0.45rem; font-size: 0.8125rem; color: #10b981; font-weight: 600;">
                                <span>✨</span>
                                <span id="promo-applied-text">CHEF10 (-10%)</span>
                            </div>
                            <button type="button" id="remove-promo-btn" style="background: none; border: none; color: #ef4444; font-size: 0.75rem; font-weight: 600; cursor: pointer; text-decoration: underline;">
                                {{ app()->getLocale() === 'ar' ? 'إزالة' : 'Remove' }}
                            </button>
                        </div>

                        <!-- Promo Feedback Message -->
                        <div id="promo-feedback-msg" style="display: none; font-size: 0.75rem; margin-top: 0.35rem; line-height: 1.3;"></div>
                    </div>

                    <!-- Hidden input submitted with checkout-form -->
                    <input type="hidden" name="promo_code" id="applied_promo_code" value="">

                    <!-- Totals Breakdown -->
                    <div class="checkout-totals-block">
                        <div class="checkout-total-row">
                            <span>{{ app()->getLocale() === 'ar' ? 'المجموع الفرعي' : 'Subtotal' }}</span>
                            <span class="tabular" id="checkout-subtotal">EGP 0</span>
                        </div>

                        <div class="checkout-total-row" id="checkout-discount-row" style="display: none; color: #10b981;">
                            <span id="checkout-discount-label">{{ app()->getLocale() === 'ar' ? 'خصم كود الترويجي' : 'Promo Code Discount' }}</span>
                            <span class="tabular" id="checkout-discount" style="font-weight: 600;">-EGP 0.00</span>
                        </div>

                        <div class="checkout-total-row">
                            <span>{{ app()->getLocale() === 'ar' ? 'مصاريف الشحن السريع (مصر)' : 'Express Shipping (Egypt)' }}</span>
                            <span class="tabular" id="checkout-shipping">EGP 0</span>
                        </div>

                        <div class="checkout-total-row checkout-grand-total">
                            <span>{{ app()->getLocale() === 'ar' ? 'الإجمالي المستحق عند الاستلام' : 'Total Due on Delivery' }}</span>
                            <span class="tabular" id="checkout-total" style="color: var(--gold); font-weight: 700; font-size: 1.375rem;">EGP 0</span>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" id="place-order-btn" class="btn btn-primary btn-lg" style="width: 100%; margin-top: 1.5rem; height: 56px;">
                        <span>{{ app()->getLocale() === 'ar' ? 'تأكيد الطلب بالدفع عند الاستلام' : 'Confirm Order with Cash on Delivery' }}</span>
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 12h14m-7-7 7 7-7 7" />
                        </svg>
                    </button>

                    <div class="checkout-security-notice" style="margin-top: 1.25rem; text-align: center;">
                        <div style="display: flex; align-items: center; gap: 0.5rem; justify-content: center; font-size: 0.8125rem; color: var(--ink);">
                            <span style="color: var(--gold);">✦</span>
                            <span>{{ app()->getLocale() === 'ar' ? 'معاينة وفحص مجاني قبل الدفع' : 'Inspect before payment guaranteed' }}</span>
                        </div>
                        <div style="margin-top: 0.25rem; font-size: 0.75rem; color: var(--ink-3);">
                            {{ app()->getLocale() === 'ar' ? 'ضمان استبدال وإرجاع كامل خلال ٣٠ يوماً على كافة المنتجات.' : '30-day hassle-free replacement and return guarantee.' }}
                        </div>
                    </div>

                </div>

            </form>

        </div>
    </div>

    @if(isset($shippingRatesMap))
    <script>
        window.EBADAH_SHIPPING_CONFIG = @json($shippingRatesMap);
    </script>
    @endif
@endsection
