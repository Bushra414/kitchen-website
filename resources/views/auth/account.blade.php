@extends('layouts.app')

@section('title', app()->getLocale() === 'ar' ? 'بوابة العميل وحسابي — شركة عباده' : 'Customer Account & Orders — Ebadah Company')

@section('content')
    <div class="account-page section" style="padding-top: 2rem; padding-bottom: 5rem;">
        <div class="container">

            @php
                $isAr = app()->getLocale() === 'ar';
            @endphp

            <!-- Welcome & Header Banner -->
            <div class="account-header-banner reveal-up">
                <div class="account-header-content">
                    <div class="account-avatar-wrap">
                        <div class="account-avatar-circle">
                            {{ strtoupper(mb_substr($user->name, 0, 1)) }}
                        </div>
                    </div>
                    <div>
                        <span class="section-label" style="margin-bottom: 0.25rem;">
                            {{ $isAr ? 'بوابة العميل المعتمدة' : 'Verified Client Portal' }}
                        </span>
                        <h1 class="account-welcome-title">
                            {{ $isAr ? 'مرحباً، ' : 'Welcome, ' }} {{ $user->name }}
                        </h1>
                        <p class="account-welcome-sub">
                            {{ $user->email }} · {{ $isAr ? 'عضو منذ' : 'Member since' }} {{ $user->created_at->format('M Y') }}
                        </p>
                    </div>
                </div>

                <div class="account-header-actions">
                    <form method="POST" action="{{ loc_route('logout') }}" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn btn-ghost btn-sm" style="border: 1px solid var(--border);">
                            <span>{{ $isAr ? 'تسجيل الخروج' : 'Sign Out' }}</span>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Flash Success & Error Alerts -->
            @if (session('success'))
                <div class="account-alert alert-success">
                    <span style="font-size: 1.125rem;">✓</span>
                    <div>{{ session('success') }}</div>
                </div>
            @endif

            @if (session('error') || $errors->any())
                <div class="account-alert alert-danger">
                    <span style="font-size: 1.125rem;">⚠️</span>
                    <div>
                        @if(session('error'))
                            {{ session('error') }}
                        @else
                            {{ $errors->first() }}
                        @endif
                    </div>
                </div>
            @endif

            <!-- Main Account Layout (Sidebar + Content Area) -->
            <div class="customer-portal-grid">

                <!-- Left: Navigation Sidebar -->
                <aside class="customer-sidebar">
                    <nav class="customer-nav-menu" role="tablist">
                        <button type="button" class="cust-nav-btn {{ $activeTab === 'dashboard' ? 'active' : '' }}" onclick="switchCustomerTab('dashboard')" role="tab">
                            <span class="cust-nav-icon">📊</span>
                            <span class="cust-nav-text">{{ $isAr ? 'لوحة التحكم الرئيسية' : 'Dashboard' }}</span>
                        </button>

                        <button type="button" class="cust-nav-btn {{ $activeTab === 'active-orders' ? 'active' : '' }}" onclick="switchCustomerTab('active-orders')" role="tab">
                            <span class="cust-nav-icon">📦</span>
                            <span class="cust-nav-text">{{ $isAr ? 'الطلبات الحالية' : 'Current Orders' }}</span>
                            @if($activeOrdersCount > 0)
                                <span class="cust-nav-badge active-badge">{{ $activeOrdersCount }}</span>
                            @endif
                        </button>

                        <button type="button" class="cust-nav-btn {{ $activeTab === 'orders' ? 'active' : '' }}" onclick="switchCustomerTab('orders')" role="tab">
                            <span class="cust-nav-icon">📜</span>
                            <span class="cust-nav-text">{{ $isAr ? 'سجل الطلبات' : 'Order History' }}</span>
                            <span class="cust-nav-badge">{{ $totalOrdersCount }}</span>
                        </button>

                        <button type="button" class="cust-nav-btn {{ $activeTab === 'addresses' ? 'active' : '' }}" onclick="switchCustomerTab('addresses')" role="tab">
                            <span class="cust-nav-icon">📍</span>
                            <span class="cust-nav-text">{{ $isAr ? 'دفتر العناوين' : 'Address Book' }}</span>
                        </button>

                        <button type="button" class="cust-nav-btn {{ $activeTab === 'profile' ? 'active' : '' }}" onclick="switchCustomerTab('profile')" role="tab">
                            <span class="cust-nav-icon">👤</span>
                            <span class="cust-nav-text">{{ $isAr ? 'البيانات الشخصية' : 'Personal Details' }}</span>
                        </button>

                        <button type="button" class="cust-nav-btn {{ $activeTab === 'security' ? 'active' : '' }}" onclick="switchCustomerTab('security')" role="tab">
                            <span class="cust-nav-icon">🛡️</span>
                            <span class="cust-nav-text">{{ $isAr ? 'الأمان والإشعارات' : 'Security & Alerts' }}</span>
                        </button>

                        <button type="button" class="cust-nav-btn {{ $activeTab === 'support' ? 'active' : '' }}" onclick="switchCustomerTab('support')" role="tab">
                            <span class="cust-nav-icon">💬</span>
                            <span class="cust-nav-text">{{ $isAr ? 'المساعدة والدعم' : 'Order Support' }}</span>
                        </button>
                    </nav>

                    <div class="customer-sidebar-support-card">
                        <div style="font-weight: 600; font-size: 0.875rem; color: var(--ink); margin-bottom: 0.25rem;">
                            {{ $isAr ? 'تحتاج مساعدة سريعة؟' : 'Need Concierge Help?' }}
                        </div>
                        <p style="font-size: 0.75rem; color: var(--ink-3); margin-bottom: 0.75rem; line-height: 1.4;">
                            {{ $isAr ? 'فريق خدمة عملاء شركة عباده متاح لمساعدتكم يومياً من ٩ ص إلى ٩ م.' : 'Our client concierge team is ready to assist you daily 9am–9pm.' }}
                        </p>
                        <button type="button" class="btn btn-secondary btn-sm" style="width: 100%; font-size: 0.75rem;" onclick="openNewSupportTicketModal()">
                            <span>{{ $isAr ? 'فتح تذكرة مساعدة' : 'Contact Support' }}</span>
                        </button>
                    </div>
                </aside>

                <!-- Right: Tab Content Panels -->
                <main class="customer-content-area">

                    <!-- ==========================================
                         TAB 1: DASHBOARD OVERVIEW
                         ========================================== -->
                    <div id="tab-dashboard" class="cust-tab-pane {{ $activeTab === 'dashboard' ? 'active' : '' }}">
                        <!-- Stats Grid -->
                        <div class="cust-stats-grid">
                            <div class="cust-stat-card">
                                <div class="cust-stat-icon">🛍️</div>
                                <div class="cust-stat-value tabular">{{ $totalOrdersCount }}</div>
                                <div class="cust-stat-label">{{ $isAr ? 'إجمالي الطلبات' : 'Total Orders' }}</div>
                            </div>
                            <div class="cust-stat-card highlighted">
                                <div class="cust-stat-icon">🚚</div>
                                <div class="cust-stat-value tabular">{{ $activeOrdersCount }}</div>
                                <div class="cust-stat-label">{{ $isAr ? 'طلبات قيد التوصيل' : 'Active Orders' }}</div>
                            </div>
                            <div class="cust-stat-card">
                                <div class="cust-stat-icon">✓</div>
                                <div class="cust-stat-value tabular">{{ $deliveredOrdersCount }}</div>
                                <div class="cust-stat-label">{{ $isAr ? 'طلبات مكتملة' : 'Delivered Orders' }}</div>
                            </div>
                            <div class="cust-stat-card">
                                <div class="cust-stat-icon">📍</div>
                                <div class="cust-stat-value tabular">{{ $addresses->count() }}</div>
                                <div class="cust-stat-label">{{ $isAr ? 'عناوين مسجلة' : 'Saved Addresses' }}</div>
                            </div>
                        </div>

                        <!-- Push Notification Banner for Live Tracking -->
                        <div class="cust-panel-card fcm-enable-btn" style="margin-top: 1.5rem; background: oklch(55% 0.22 25 / 0.05); border: 1px dashed var(--gold); display: flex; align-items: center; justify-content: space-between; gap: 1rem; flex-wrap: wrap; padding: 1.25rem 1.5rem;">
                            <div style="display: flex; align-items: center; gap: 1rem;">
                                <span style="font-size: 1.75rem;">🔔</span>
                                <div>
                                    <div style="font-weight: 700; color: var(--ink); font-size: 0.9375rem;">
                                        {{ $isAr ? 'تفعيل الإشعارات الفورية لحالة الطلبات' : 'Enable Real-Time Order Push Notifications' }}
                                    </div>
                                    <div style="font-size: 0.8125rem; color: var(--ink-3);">
                                        {{ $isAr ? 'احصل على تحديثات مباشرة فور شحن وتوصيل طلباتك حتى لو كان المتصفح مغلقاً.' : 'Receive instant desktop/mobile alerts when your order is shipped or delivered.' }}
                                    </div>
                                </div>
                            </div>
                            <button type="button" class="btn btn-primary btn-sm" onclick="window.requestNotificationPermission()">
                                <span>{{ $isAr ? 'تفعيل الإشعارات الآن' : 'Enable Push Alerts' }}</span>
                            </button>
                        </div>

                        <!-- Active Orders Callout if any -->
                        @if($activeOrdersCount > 0)
                            <div class="cust-panel-card" style="margin-top: 2rem; border-color: var(--gold);">
                                <div class="cust-panel-header">
                                    <div>
                                        <h3 class="cust-panel-title">
                                            <span style="color: var(--gold);">●</span>
                                            {{ $isAr ? 'متابعة الطلبات الحالية' : 'Live Order Tracking' }}
                                        </h3>
                                        <p class="cust-panel-sub">{{ $isAr ? 'شاهد تقدم تجهيز وشحن طلباتك خطوة بخطوة' : 'Track the real-time fulfillment and courier dispatch of your orders' }}</p>
                                    </div>
                                    <button type="button" class="btn btn-ghost btn-sm" onclick="switchCustomerTab('active-orders')">
                                        <span>{{ $isAr ? 'عرض كل الطلبات الحالية' : 'View All Active' }} →</span>
                                    </button>
                                </div>

                                @foreach($orders->whereIn('status', ['pending', 'confirmed', 'processing', 'shipped'])->take(2) as $ord)
                                    @include('auth.partials.order-card', ['order' => $ord, 'isAr' => $isAr, 'userReviews' => $userReviews])
                                @endforeach
                            </div>
                        @endif

                        <!-- Recent Orders -->
                        <div class="cust-panel-card" style="margin-top: 2rem;">
                            <div class="cust-panel-header">
                                <div>
                                    <h3 class="cust-panel-title">{{ $isAr ? 'أحدث الطلبات' : 'Recent Orders' }}</h3>
                                    <p class="cust-panel-sub">{{ $isAr ? 'آخر العمليات والمشتريات التي قمت بها' : 'Your most recent purchases and their current status' }}</p>
                                </div>
                                <button type="button" class="btn btn-secondary btn-sm" onclick="switchCustomerTab('orders')">
                                    <span>{{ $isAr ? 'عرض السجل الكامل' : 'Full History' }}</span>
                                </button>
                            </div>

                            @forelse($recentOrders as $ord)
                                @include('auth.partials.order-card', ['order' => $ord, 'isAr' => $isAr, 'userReviews' => $userReviews])
                            @empty
                                <div class="cust-empty-state">
                                    <div class="cust-empty-icon">🍳</div>
                                    <div class="cust-empty-title">{{ $isAr ? 'لم تقم بأي طلبات بعد' : 'No orders placed yet' }}</div>
                                    <p class="cust-empty-sub">{{ $isAr ? 'استكشف أواني الطهي وأدوات المطبخ الفاخرة واختر ما يناسبك.' : 'Explore our heirloom cookware and culinary tools collection.' }}</p>
                                    <a href="{{ loc_route('products.index') }}" class="btn btn-primary btn-sm">
                                        <span>{{ $isAr ? 'استكشف الكتالوج الآن' : 'Explore Kitchen Catalog' }}</span>
                                    </a>
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <!-- ==========================================
                         TAB 2: CURRENT / ACTIVE ORDERS
                         ========================================== -->
                    <div id="tab-active-orders" class="cust-tab-pane {{ $activeTab === 'active-orders' ? 'active' : '' }}">
                        <div class="cust-panel-card">
                            <div class="cust-panel-header">
                                <div>
                                    <h3 class="cust-panel-title">{{ $isAr ? 'الطلبات الحالية وقيد التنفيذ' : 'Current & In-Progress Orders' }}</h3>
                                    <p class="cust-panel-sub">{{ $isAr ? 'الطلبات قيد المراجعة، التجهيز، أو مع مندوب الشحن' : 'Orders pending review, being packed, or on their way with courier' }}</p>
                                </div>
                            </div>

                            @php
                                $activeOrdersList = $orders->whereIn('status', ['pending', 'confirmed', 'processing', 'shipped']);
                            @endphp

                            @forelse($activeOrdersList as $ord)
                                @include('auth.partials.order-card', ['order' => $ord, 'isAr' => $isAr, 'userReviews' => $userReviews])
                            @empty
                                <div class="cust-empty-state">
                                    <div class="cust-empty-icon">📦</div>
                                    <div class="cust-empty-title">{{ $isAr ? 'لا توجد طلبات جارية حالياً' : 'No active orders right now' }}</div>
                                    <p class="cust-empty-sub">{{ $isAr ? 'جميع طلباتك السابقة تم توصيلها بنجاح.' : 'All your previous orders have been completed and delivered.' }}</p>
                                    <a href="{{ loc_route('products.index') }}" class="btn btn-primary btn-sm">
                                        <span>{{ $isAr ? 'تصفح المنتجات' : 'Browse Catalog' }}</span>
                                    </a>
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <!-- ==========================================
                         TAB 3: ORDER HISTORY & FILTERING
                         ========================================== -->
                    <div id="tab-orders" class="cust-tab-pane {{ $activeTab === 'orders' ? 'active' : '' }}">
                        <div class="cust-panel-card">
                            <div class="cust-panel-header" style="flex-direction: column; align-items: stretch; gap: 1rem;">
                                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.5rem;">
                                    <div>
                                        <h3 class="cust-panel-title">{{ $isAr ? 'سجل المشتريات والطلبات الكامل' : 'All Orders & Purchase History' }}</h3>
                                        <p class="cust-panel-sub">{{ $isAr ? 'تصفح جميع طلباتك السابقة وتفاصيل الفواتير وتقييم المنتجات' : 'Search, review past invoices, and rate your purchased products' }}</p>
                                    </div>
                                    <span class="badge badge-neutral">{{ $orders->total() }} {{ $isAr ? 'طلب' : 'Orders' }}</span>
                                </div>

                                <!-- Filter & Search Controls -->
                                <form method="GET" action="{{ loc_route('account') }}" class="cust-orders-filter-bar">
                                    <input type="hidden" name="tab" value="orders">
                                    <div class="cust-filter-pills" role="tablist">
                                        <a href="{{ loc_route('account', ['tab' => 'orders', 'filter' => 'all']) }}" class="cust-pill {{ $filter === 'all' || !$filter ? 'active' : '' }}">{{ $isAr ? 'الكل' : 'All' }}</a>
                                        <a href="{{ loc_route('account', ['tab' => 'orders', 'filter' => 'active']) }}" class="cust-pill {{ $filter === 'active' ? 'active' : '' }}">{{ $isAr ? 'قيد التنفيذ' : 'Active' }} ({{ $activeOrdersCount }})</a>
                                        <a href="{{ loc_route('account', ['tab' => 'orders', 'filter' => 'delivered']) }}" class="cust-pill {{ $filter === 'delivered' ? 'active' : '' }}">{{ $isAr ? 'تم التوصيل' : 'Delivered' }} ({{ $deliveredOrdersCount }})</a>
                                        <a href="{{ loc_route('account', ['tab' => 'orders', 'filter' => 'cancelled']) }}" class="cust-pill {{ $filter === 'cancelled' ? 'active' : '' }}">{{ $isAr ? 'الملغية' : 'Cancelled' }} ({{ $cancelledOrdersCount }})</a>
                                    </div>

                                    <div class="cust-search-input-wrap">
                                        <input type="text" name="q" value="{{ request('q') }}" placeholder="{{ $isAr ? 'بحث برقم الطلب أو اسم المنتج...' : 'Search by order # or product...' }}" class="cust-input-field">
                                        <button type="submit" class="btn btn-secondary btn-sm">{{ $isAr ? 'بحث' : 'Search' }}</button>
                                        @if(request('q'))
                                            <a href="{{ loc_route('account', ['tab' => 'orders', 'filter' => $filter]) }}" class="btn btn-ghost btn-sm">{{ $isAr ? 'إلغاء' : 'Clear' }}</a>
                                        @endif
                                    </div>
                                </form>
                            </div>

                            <!-- Orders List -->
                            @forelse($orders as $ord)
                                @include('auth.partials.order-card', ['order' => $ord, 'isAr' => $isAr, 'userReviews' => $userReviews])
                            @empty
                                <div class="cust-empty-state">
                                    <div class="cust-empty-icon">🔍</div>
                                    <div class="cust-empty-title">{{ $isAr ? 'لا توجد نتائج مطابقة' : 'No matching orders found' }}</div>
                                    <p class="cust-empty-sub">{{ $isAr ? 'جرّب البحث بكلمة أخرى أو تغيير معايير التصفية.' : 'Try adjusting your search query or status filter.' }}</p>
                                </div>
                            @endforelse

                            <!-- Pagination -->
                            @if($orders->hasPages())
                                <div class="cust-pagination-wrap" style="margin-top: 1.5rem;">
                                    {{ $orders->links() }}
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- ==========================================
                         TAB 4: ADDRESS BOOK MANAGEMENT
                         ========================================== -->
                    <div id="tab-addresses" class="cust-tab-pane {{ $activeTab === 'addresses' ? 'active' : '' }}">
                        <div class="cust-panel-card">
                            <div class="cust-panel-header">
                                <div>
                                    <h3 class="cust-panel-title">{{ $isAr ? 'دفتر العناوين المحفوظة' : 'Address Book' }}</h3>
                                    <p class="cust-panel-sub">{{ $isAr ? 'إدارة عناوين التوصيل والشحن لتسهيل عملية الدفع والشراء' : 'Save and organize multiple shipping and billing addresses for fast checkout' }}</p>
                                </div>
                                <button type="button" class="btn btn-primary btn-sm" onclick="openAddressModal()">
                                    <span>+ {{ $isAr ? 'إضافة عنوان جديد' : 'Add New Address' }}</span>
                                </button>
                            </div>

                            <div class="cust-addresses-grid">
                                @forelse($addresses as $addr)
                                    <div class="cust-address-card {{ $addr->is_default_shipping ? 'default-card' : '' }}">
                                        <div class="cust-addr-top">
                                            <div style="display: flex; align-items: center; gap: 0.5rem;">
                                                <span class="cust-addr-tag">{{ $addr->label_display }}</span>
                                                @if($addr->is_default_shipping)
                                                    <span class="badge badge-primary" style="font-size: 0.6875rem;">{{ $isAr ? 'العنوان الافتراضي' : 'Default Shipping' }}</span>
                                                @endif
                                                @if($addr->is_default_billing)
                                                    <span class="badge badge-neutral" style="font-size: 0.6875rem;">{{ $isAr ? 'الفاتورة الافتراضية' : 'Default Billing' }}</span>
                                                @endif
                                            </div>
                                            <div class="cust-addr-actions">
                                                <button type="button" class="btn-icon-text" onclick='editAddress({{ json_encode($addr) }})' title="{{ $isAr ? 'تعديل' : 'Edit' }}">✏️</button>
                                                <form method="POST" action="{{ loc_route('account.addresses.delete', $addr->id) }}" onsubmit="return confirm('{{ $isAr ? 'هل أنت متأكد من حذف هذا العنوان؟' : 'Are you sure you want to delete this address?' }}')" style="display: inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn-icon-text delete" title="{{ $isAr ? 'حذف' : 'Delete' }}">🗑️</button>
                                                </form>
                                            </div>
                                        </div>

                                        <div class="cust-addr-name">{{ $addr->recipient_name }}</div>
                                        <p class="cust-addr-line">{{ $addr->address_line }}</p>
                                        <p class="cust-addr-line">{{ $addr->city }}, {{ $addr->governorate }}</p>
                                        <p class="cust-addr-phone">📞 {{ $addr->phone }}</p>

                                        @if(!$addr->is_default_shipping)
                                            <div class="cust-addr-footer">
                                                <form method="POST" action="{{ loc_route('account.addresses.default', ['address' => $addr->id, 'type' => 'shipping']) }}">
                                                    @csrf
                                                    <button type="submit" class="btn-link-action">{{ $isAr ? 'تعيين كعنوان الشحن الافتراضي' : 'Set as Default Shipping' }}</button>
                                                </form>
                                            </div>
                                        @endif
                                    </div>
                                @empty
                                    <div class="cust-empty-state" style="grid-column: 1 / -1;">
                                        <div class="cust-empty-icon">📍</div>
                                        <div class="cust-empty-title">{{ $isAr ? 'لم تقم بحفظ أي عناوين بعد' : 'No addresses saved yet' }}</div>
                                        <p class="cust-empty-sub">{{ $isAr ? 'أضف عنوان منزلك أو عملك لتسريع عملية إتمام الطلبات.' : 'Add your home or office address for seamless one-click checkouts.' }}</p>
                                        <button type="button" class="btn btn-primary btn-sm" onclick="openAddressModal()">
                                            <span>{{ $isAr ? 'إضافة أول عنوان الآن' : 'Add First Address' }}</span>
                                        </button>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    <!-- ==========================================
                         TAB 5: PERSONAL PROFILE DETAILS
                         ========================================== -->
                    <div id="tab-profile" class="cust-tab-pane {{ $activeTab === 'profile' ? 'active' : '' }}">
                        <div class="cust-panel-card">
                            <div class="cust-panel-header">
                                <div>
                                    <h3 class="cust-panel-title">{{ $isAr ? 'البيانات الشخصية والحساب' : 'Personal Details & Contact' }}</h3>
                                    <p class="cust-panel-sub">{{ $isAr ? 'قم بتحديث اسمك، ورقم هاتفك، وعنوانك الرئيسي' : 'Update your personal name, contact phone, and primary city' }}</p>
                                </div>
                            </div>

                            <form method="POST" action="{{ loc_route('account.profile') }}" class="cust-form-grid">
                                @csrf
                                <div class="form-group">
                                    <label class="form-label" for="prof_name">{{ $isAr ? 'الاسم الكامل' : 'Full Name' }} *</label>
                                    <input type="text" id="prof_name" name="name" value="{{ old('name', $user->name) }}" class="form-input" required>
                                </div>

                                <div class="form-group">
                                    <label class="form-label" for="prof_email">{{ $isAr ? 'البريد الإلكتروني' : 'Email Address' }}</label>
                                    <input type="email" id="prof_email" value="{{ $user->email }}" class="form-input" disabled style="opacity: 0.65; cursor: not-allowed;">
                                    <small style="font-size: 0.75rem; color: var(--ink-3);">{{ $isAr ? 'البريد الإلكتروني مرتبط بحسابك ولا يمكن تغييره مباشرة.' : 'Email is tied to your account identity.' }}</small>
                                </div>

                                <div class="form-group">
                                    <label class="form-label" for="prof_phone">{{ $isAr ? 'رقم الهاتف المحمول' : 'Phone Number' }} *</label>
                                    <input type="tel" id="prof_phone" name="phone" value="{{ old('phone', $user->phone) }}" class="form-input" placeholder="+20 100 000 0000">
                                </div>

                                <div class="form-group">
                                    <label class="form-label" for="prof_city">{{ $isAr ? 'المدينة / المحافظة' : 'City / Governorate' }}</label>
                                    <input type="text" id="prof_city" name="city" value="{{ old('city', $user->city) }}" class="form-input" placeholder="Cairo">
                                </div>

                                <div class="form-group" style="grid-column: 1 / -1;">
                                    <label class="form-label" for="prof_address">{{ $isAr ? 'العنوان التفصيلي' : 'Primary Delivery Address' }}</label>
                                    <textarea id="prof_address" name="address" rows="2" class="form-input">{{ old('address', $user->address) }}</textarea>
                                </div>

                                <div style="grid-column: 1 / -1; display: flex; justify-content: flex-end;">
                                    <button type="submit" class="btn btn-primary btn-sm" style="min-width: 140px;">
                                        <span>{{ $isAr ? 'حفظ التعديلات' : 'Save Changes' }}</span>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- ==========================================
                         TAB 6: SECURITY
                         ========================================== -->
                    <div id="tab-security" class="cust-tab-pane {{ $activeTab === 'security' ? 'active' : '' }}">
                        <!-- Password Change -->
                        <div class="cust-panel-card">
                            <div class="cust-panel-header">
                                <div>
                                    <h3 class="cust-panel-title">{{ $isAr ? 'تغيير كلمة المرور' : 'Change Password' }}</h3>
                                    <p class="cust-panel-sub">{{ $isAr ? 'قم بحماية حسابك باستخدام كلمة مرور قوية وغير مكررة' : 'Keep your account secure with a strong unique password' }}</p>
                                </div>
                            </div>

                            <form method="POST" action="{{ loc_route('account.password') }}" class="cust-form-grid">
                                @csrf
                                <div class="form-group" style="grid-column: 1 / -1;">
                                    <label class="form-label" for="current_password">{{ $isAr ? 'كلمة المرور الحالية' : 'Current Password' }} *</label>
                                    <input type="password" id="current_password" name="current_password" class="form-input" required autocomplete="current-password">
                                </div>

                                <div class="form-group">
                                    <label class="form-label" for="new_password">{{ $isAr ? 'كلمة المرور الجديدة' : 'New Password' }} *</label>
                                    <input type="password" id="new_password" name="password" class="form-input" required autocomplete="new-password">
                                    <small style="font-size: 0.75rem; color: var(--ink-3);">{{ $isAr ? '٨ أحرف على الأقل، تتضمن أرقام وحروف كبيرة وصغيرة.' : 'Min 8 chars with mixed case & numbers.' }}</small>
                                </div>

                                <div class="form-group">
                                    <label class="form-label" for="password_confirmation">{{ $isAr ? 'تأكيد كلمة المرور الجديدة' : 'Confirm New Password' }} *</label>
                                    <input type="password" id="password_confirmation" name="password_confirmation" class="form-input" required autocomplete="new-password">
                                </div>

                                <div style="grid-column: 1 / -1; display: flex; justify-content: flex-end;">
                                    <button type="submit" class="btn btn-primary btn-sm" style="min-width: 140px;">
                                        <span>{{ $isAr ? 'تحديث كلمة المرور' : 'Update Password' }}</span>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- ==========================================
                         TAB 7: ORDER SUPPORT & HELP TICKETS
                         ========================================== -->
                    <div id="tab-support" class="cust-tab-pane {{ $activeTab === 'support' ? 'active' : '' }}">
                        <div class="cust-panel-card">
                            <div class="cust-panel-header">
                                <div>
                                    <h3 class="cust-panel-title">{{ $isAr ? 'تذاكر الدعم الفني وخدمة العملاء' : 'Support Hub & Inquiries' }}</h3>
                                    <p class="cust-panel-sub">{{ $isAr ? 'هل لديك استفسار عن طلب معين أو منتج؟ فريقنا في خدمتك' : 'Have a question about a shipment or product? Submit an inquiry' }}</p>
                                </div>
                                <button type="button" class="btn btn-primary btn-sm" onclick="openNewSupportTicketModal()">
                                    <span>+ {{ $isAr ? 'طلب مساعدة جديد' : 'New Support Ticket' }}</span>
                                </button>
                            </div>

                            <div class="cust-tickets-list">
                                @forelse($supportTickets as $ticket)
                                    <div class="cust-ticket-card">
                                        <div class="cust-ticket-header">
                                            <div>
                                                <span class="cust-ticket-number">#{{ $ticket->ticket_number }}</span>
                                                <span class="cust-ticket-cat">{{ $ticket->category_label }}</span>
                                                @if($ticket->order)
                                                    <span class="cust-ticket-order-ref">({{ $isAr ? 'طلب' : 'Order' }} #{{ $ticket->order->order_number }})</span>
                                                @endif
                                            </div>
                                            <div>
                                                <span class="badge {{ $ticket->status_badge_class }}">{{ $ticket->status_label }}</span>
                                                <span class="cust-ticket-date">{{ $ticket->created_at->format('M d, Y') }}</span>
                                            </div>
                                        </div>

                                        <div class="cust-ticket-subject">{{ $ticket->subject }}</div>
                                        <p class="cust-ticket-msg">{{ $ticket->message }}</p>

                                        @if($ticket->admin_reply)
                                            <div class="cust-ticket-reply-box">
                                                <div class="cust-ticket-reply-header">
                                                    <span>✦ {{ $isAr ? 'رد فريق خدمة العملاء' : 'Ebadah Concierge Response' }}</span>
                                                    <span class="cust-ticket-reply-time">{{ $ticket->replied_at ? $ticket->replied_at->diffForHumans() : '' }}</span>
                                                </div>
                                                <p class="cust-ticket-reply-text">{{ $ticket->admin_reply }}</p>
                                            </div>
                                        @endif
                                    </div>
                                @empty
                                    <div class="cust-empty-state">
                                        <div class="cust-empty-icon">💬</div>
                                        <div class="cust-empty-title">{{ $isAr ? 'لا توجد تذاكر دعم فني سابقة' : 'No support inquiries yet' }}</div>
                                        <p class="cust-empty-sub">{{ $isAr ? 'إذا واجهتك أي مشكلة في طلب أو شحنة، يمكنك فتح تذكرة مساعدة وسنقوم بحلها فوراً.' : 'If you ever need help with an order, replacement or shipment, contact us here.' }}</p>
                                        <button type="button" class="btn btn-primary btn-sm" onclick="openNewSupportTicketModal()">
                                            <span>{{ $isAr ? 'فتح تذكرة مساعدة' : 'Open Support Ticket' }}</span>
                                        </button>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>

                </main>
            </div>

        </div>
    </div>

    <!-- ========================================================
         MODAL: SIMPLIFIED AJAX STAR RATING
         ======================================================== -->
    <div id="ajax-rating-modal-backdrop" class="modal-backdrop" aria-hidden="true" style="display: none; z-index: 9999;">
        <div class="cust-modal-box" style="max-width: 480px;">
            <div class="cust-modal-header">
                <div>
                    <h3 class="cust-modal-title" id="rating-modal-title">{{ $isAr ? 'تقييم المنتج' : 'Rate Product' }}</h3>
                    <p class="cust-modal-sub" id="rating-modal-product-name"></p>
                </div>
                <button type="button" class="btn-icon modal-close-btn" onclick="closeRatingModal()">&times;</button>
            </div>
            
            <form id="ajax-rating-form" onsubmit="event.preventDefault(); submitAjaxRating();">
                <input type="hidden" id="rating-product-id" name="product_id">
                
                <div style="text-align: center; margin: 1.5rem 0;">
                    <div class="interactive-star-rating" id="modal-star-container">
                        <button type="button" class="star-btn" data-star="1" onclick="setRatingValue(1)">★</button>
                        <button type="button" class="star-btn" data-star="2" onclick="setRatingValue(2)">★</button>
                        <button type="button" class="star-btn" data-star="3" onclick="setRatingValue(3)">★</button>
                        <button type="button" class="star-btn" data-star="4" onclick="setRatingValue(4)">★</button>
                        <button type="button" class="star-btn" data-star="5" onclick="setRatingValue(5)">★</button>
                    </div>
                    <input type="hidden" id="modal-rating-val" name="rating" value="5">
                    <div id="modal-rating-label" style="font-weight: 700; font-size: 0.9375rem; color: var(--gold); margin-top: 0.5rem;">
                        5 / 5 — {{ $isAr ? 'ممتاز واستثنائي' : 'Exceptional' }}
                    </div>
                </div>

                <div class="form-group" style="margin-bottom: 1rem;">
                    <label class="form-label" for="rating-comment">{{ $isAr ? 'رأيك بالمنتج (اختياري)' : 'Review Notes (Optional)' }}</label>
                    <textarea id="rating-comment" name="comment" rows="3" class="form-input" placeholder="{{ $isAr ? 'ما رأيك في جودة الخامات وسهولة الاستخدام؟' : 'What did you like about the craft and performance?' }}"></textarea>
                </div>

                <div style="display: flex; gap: 0.75rem; justify-content: flex-end;">
                    <button type="button" class="btn btn-secondary btn-sm" onclick="closeRatingModal()">{{ $isAr ? 'إلغاء' : 'Cancel' }}</button>
                    <button type="submit" class="btn btn-primary btn-sm" id="btn-submit-rating">
                        <span>{{ $isAr ? 'إرسال التقييم بنجاح' : 'Submit Rating' }}</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ========================================================
         MODAL: CANCEL ORDER CONFIRMATION
         ======================================================== -->
    <div id="cancel-order-modal-backdrop" class="modal-backdrop" aria-hidden="true" style="display: none; z-index: 9999;">
        <div class="cust-modal-box" style="max-width: 460px;">
            <div class="cust-modal-header">
                <div>
                    <h3 class="cust-modal-title" style="color: #ef4444;">{{ $isAr ? 'إلغاء الطلب' : 'Cancel Order' }}</h3>
                    <p class="cust-modal-sub" id="cancel-order-number-display"></p>
                </div>
                <button type="button" class="btn-icon modal-close-btn" onclick="closeCancelModal()">&times;</button>
            </div>
            
            <form id="cancel-order-form" method="POST" action="">
                @csrf
                <p style="font-size: 0.875rem; color: var(--ink-2); line-height: 1.5; margin-bottom: 1rem;">
                    {{ $isAr ? 'هل أنت متأكد من رغبتك في إلغاء هذا الطلب؟ سيتم إرجاع المنتجات إلى المخزن فوراً.' : 'Are you sure you want to cancel this pending order? This action cannot be undone.' }}
                </p>

                <div class="form-group" style="margin-bottom: 1.25rem;">
                    <label class="form-label" for="cancel_reason">{{ $isAr ? 'سبب الإلغاء (اختياري)' : 'Reason for cancellation (optional)' }}</label>
                    <select id="cancel_reason" name="reason" class="form-input">
                        <option value="Changed mind">{{ $isAr ? 'تغيير رأي العميل' : 'Changed my mind' }}</option>
                        <option value="Ordered by mistake">{{ $isAr ? 'تم الطلب بالخطأ' : 'Ordered by mistake' }}</option>
                        <option value="Change shipping address">{{ $isAr ? 'الرغبة في تعديل العنوان' : 'Need to change delivery address' }}</option>
                        <option value="Other">{{ $isAr ? 'سبب آخر' : 'Other reason' }}</option>
                    </select>
                </div>

                <div style="display: flex; gap: 0.75rem; justify-content: flex-end;">
                    <button type="button" class="btn btn-secondary btn-sm" onclick="closeCancelModal()">{{ $isAr ? 'تراجع' : 'Keep Order' }}</button>
                    <button type="submit" class="btn btn-primary btn-sm" style="background: #ef4444; border-color: #ef4444;">
                        <span>{{ $isAr ? 'تأكيد الإلغاء' : 'Confirm Cancellation' }}</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ========================================================
         MODAL: ADD / EDIT ADDRESS
         ======================================================== -->
    <div id="address-modal-backdrop" class="modal-backdrop" aria-hidden="true" style="display: none; z-index: 9999;">
        <div class="cust-modal-box" style="max-width: 520px;">
            <div class="cust-modal-header">
                <div>
                    <h3 class="cust-modal-title" id="addr-modal-title">{{ $isAr ? 'إضافة عنوان جديد' : 'Add New Address' }}</h3>
                    <p class="cust-modal-sub">{{ $isAr ? 'أدخل تفاصيل التوصيل الكاملة' : 'Enter recipient and delivery details' }}</p>
                </div>
                <button type="button" class="btn-icon modal-close-btn" onclick="closeAddressModal()">&times;</button>
            </div>
            
            <form id="address-form" method="POST" action="{{ loc_route('account.addresses.store') }}">
                @csrf
                <input type="hidden" id="addr_method" name="_method" value="POST">

                <div class="cust-form-grid" style="gap: 0.75rem;">
                    <div class="form-group">
                        <label class="form-label" for="addr_label">{{ $isAr ? 'نوع العنوان' : 'Address Label' }} *</label>
                        <select id="addr_label" name="label" class="form-input" required>
                            <option value="home">{{ $isAr ? 'المنزل' : 'Home' }}</option>
                            <option value="office">{{ $isAr ? 'العمل / المكتب' : 'Office' }}</option>
                            <option value="other">{{ $isAr ? 'عنوان آخر' : 'Other' }}</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="addr_name">{{ $isAr ? 'اسم المستلم' : 'Recipient Name' }} *</label>
                        <input type="text" id="addr_name" name="recipient_name" class="form-input" value="{{ $user->name }}" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="addr_phone">{{ $isAr ? 'رقم الهاتف' : 'Phone Number' }} *</label>
                        <input type="tel" id="addr_phone" name="phone" class="form-input" value="{{ $user->phone }}" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="addr_city">{{ $isAr ? 'المدينة / المحافظة' : 'City' }} *</label>
                        <input type="text" id="addr_city" name="city" class="form-input" placeholder="Cairo" required>
                    </div>

                    <div class="form-group" style="grid-column: 1 / -1;">
                        <label class="form-label" for="addr_line">{{ $isAr ? 'العنوان بالتفصيل (الشارع، البناية، الشقة)' : 'Street Address, Building, Apt' }} *</label>
                        <textarea id="addr_line" name="address_line" rows="2" class="form-input" required></textarea>
                    </div>

                    <div class="form-group" style="grid-column: 1 / -1;">
                        <label style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.8125rem; cursor: pointer;">
                            <input type="checkbox" id="addr_is_default_shipping" name="is_default_shipping" value="1">
                            <span>{{ $isAr ? 'تعيين كعنوان الشحن الافتراضي' : 'Set as default shipping address' }}</span>
                        </label>
                    </div>
                </div>

                <div style="display: flex; gap: 0.75rem; justify-content: flex-end; margin-top: 1.25rem;">
                    <button type="button" class="btn btn-secondary btn-sm" onclick="closeAddressModal()">{{ $isAr ? 'إلغاء' : 'Cancel' }}</button>
                    <button type="submit" class="btn btn-primary btn-sm">
                        <span id="addr-btn-submit-text">{{ $isAr ? 'حفظ العنوان' : 'Save Address' }}</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ========================================================
         MODAL: NEW SUPPORT TICKET
         ======================================================== -->
    <div id="support-modal-backdrop" class="modal-backdrop" aria-hidden="true" style="display: none; z-index: 9999;">
        <div class="cust-modal-box" style="max-width: 520px;">
            <div class="cust-modal-header">
                <div>
                    <h3 class="cust-modal-title">{{ $isAr ? 'فتح تذكرة مساعدة' : 'Submit Support Request' }}</h3>
                    <p class="cust-modal-sub">{{ $isAr ? 'تواصل مباشرة مع فريق خدمة العملاء' : 'Our team will respond to your inquiry promptly' }}</p>
                </div>
                <button type="button" class="btn-icon modal-close-btn" onclick="closeSupportModal()">&times;</button>
            </div>
            
            <form method="POST" action="{{ loc_route('account.support.store') }}">
                @csrf
                <div class="form-group" style="margin-bottom: 0.875rem;">
                    <label class="form-label" for="supp_order_id">{{ $isAr ? 'هل الاستفسار يخص طلباً معيناً؟' : 'Related Order (Optional)' }}</label>
                    <select id="supp_order_id" name="order_id" class="form-input">
                        <option value="">{{ $isAr ? '— استفسار عام (بدون طلب) —' : '— General Inquiry (No Order) —' }}</option>
                        @foreach($orders as $ord)
                            <option value="{{ $ord->id }}" {{ request('order_id') == $ord->id ? 'selected' : '' }}>#{{ $ord->order_number }} ({{ $ord->created_at->format('M d, Y') }} — EGP {{ number_format($ord->total, 0) }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group" style="margin-bottom: 0.875rem;">
                    <label class="form-label" for="supp_category">{{ $isAr ? 'نوع المشكلة أو الاستفسار' : 'Category' }} *</label>
                    <select id="supp_category" name="category" class="form-input" required>
                        <option value="delivery">{{ $isAr ? 'استفسار عن الشحن وموعد التوصيل' : 'Delivery & Shipping Question' }}</option>
                        <option value="not_received">{{ $isAr ? 'لم أستلم الشحنة بعد' : 'Order Not Received' }}</option>
                        <option value="damaged">{{ $isAr ? 'منتج متضرر أو به عيب' : 'Damaged / Defective Product' }}</option>
                        <option value="missing">{{ $isAr ? 'قطعة أو ملحق ناقص' : 'Missing Item / Part' }}</option>
                        <option value="wrong_item">{{ $isAr ? 'استلمت منتجاً خاطئاً' : 'Wrong Item Received' }}</option>
                        <option value="return_refund">{{ $isAr ? 'طلب إرجاع أو استبدال' : 'Return / Exchange Request' }}</option>
                        <option value="payment">{{ $isAr ? 'استفسار مالي أو يخص الدفع' : 'Payment Question' }}</option>
                        <option value="other">{{ $isAr ? 'استفسار آخر' : 'Other Inquiry' }}</option>
                    </select>
                </div>

                <div class="form-group" style="margin-bottom: 0.875rem;">
                    <label class="form-label" for="supp_subject">{{ $isAr ? 'عنوان الرسالة' : 'Subject' }} *</label>
                    <input type="text" id="supp_subject" name="subject" class="form-input" placeholder="{{ $isAr ? 'مثال: استفسار عن موعد وصول الشحنة' : 'e.g. When will my package arrive?' }}" required>
                </div>

                <div class="form-group" style="margin-bottom: 1.25rem;">
                    <label class="form-label" for="supp_message">{{ $isAr ? 'تفاصيل الرسالة أو المشكلة' : 'Description / Details' }} *</label>
                    <textarea id="supp_message" name="message" rows="4" class="form-input" placeholder="{{ $isAr ? 'يرجى كتابة التفاصيل لنتمكن من مساعدتك بأسرع وقت...' : 'Please describe the issue in detail...' }}" required></textarea>
                </div>

                <div style="display: flex; gap: 0.75rem; justify-content: flex-end;">
                    <button type="button" class="btn btn-secondary btn-sm" onclick="closeSupportModal()">{{ $isAr ? 'إلغاء' : 'Cancel' }}</button>
                    <button type="submit" class="btn btn-primary btn-sm">
                        <span>{{ $isAr ? 'إرسال تذكرة المساعدة' : 'Submit Ticket' }}</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Interactive Client Scripts -->
    <script>
        // Tab Switcher
        function switchCustomerTab(tabId) {
            document.querySelectorAll('.cust-nav-btn').forEach(btn => btn.classList.remove('active'));
            document.querySelectorAll('.cust-tab-pane').forEach(pane => pane.classList.remove('active'));

            const targetPane = document.getElementById('tab-' + tabId);
            if (targetPane) {
                targetPane.classList.add('active');
            }

            const targetBtn = document.querySelector(`.cust-nav-btn[onclick*="${tabId}"]`);
            if (targetBtn) {
                targetBtn.classList.add('active');
            }

            // Update URL without reload
            const url = new URL(window.location);
            url.searchParams.set('tab', tabId);
            window.history.replaceState({}, '', url);
        }

        // ==========================================
        // SIMPLIFIED AJAX STAR RATING
        // ==========================================
        let currentRatingProduct = null;

        function openAjaxRatingModal(productId, productName, currentRating = 5) {
            currentRatingProduct = productId;
            document.getElementById('rating-product-id').value = productId;
            document.getElementById('rating-modal-product-name').textContent = productName;
            setRatingValue(currentRating || 5);
            document.getElementById('ajax-rating-modal-backdrop').style.display = 'flex';
        }

        function closeRatingModal() {
            document.getElementById('ajax-rating-modal-backdrop').style.display = 'none';
        }

        function setRatingValue(val) {
            document.getElementById('modal-rating-val').value = val;
            const stars = document.querySelectorAll('#modal-star-container .star-btn');
            stars.forEach((s, idx) => {
                if (idx < val) {
                    s.classList.add('active');
                } else {
                    s.classList.remove('active');
                }
            });

            const isAr = document.documentElement.lang === 'ar';
            const labels = {
                1: isAr ? '1 / 5 — غير مرضي' : '1 / 5 — Poor',
                2: isAr ? '2 / 5 — مقبول' : '2 / 5 — Fair',
                3: isAr ? '3 / 5 — جيد' : '3 / 5 — Good',
                4: isAr ? '4 / 5 — ممتاز' : '4 / 5 — Great',
                5: isAr ? '5 / 5 — استثنائي وعالي الجودة' : '5 / 5 — Exceptional Quality',
            };
            document.getElementById('modal-rating-label').textContent = labels[val] || `${val} / 5`;
        }

        async function submitAjaxRating() {
            const productId = document.getElementById('rating-product-id').value;
            const rating = document.getElementById('modal-rating-val').value;
            const comment = document.getElementById('rating-comment').value;
            const btn = document.getElementById('btn-submit-rating');
            
            btn.disabled = true;
            btn.innerHTML = '<span>...</span>';

            try {
                const res = await fetch(`/products/${productId}/reviews`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ rating, comment })
                });

                const data = await res.json();
                if (data.success) {
                    // Update all buttons for this product in the UI immediately
                    document.querySelectorAll(`.btn-rate-trigger[data-product-id="${productId}"]`).forEach(b => {
                        b.classList.add('rated');
                        b.innerHTML = `<span>★ ${rating}/5</span><span style="opacity: 0.8; font-size: 0.7rem;">(${document.documentElement.lang === 'ar' ? 'تم التقييم' : 'Rated'})</span>`;
                    });

                    closeRatingModal();
                    alert(data.message);
                } else {
                    alert(data.message || 'Error submitting review');
                }
            } catch (err) {
                console.error(err);
                alert('Connection error');
            } finally {
                btn.disabled = false;
                btn.innerHTML = `<span>${document.documentElement.lang === 'ar' ? 'إرسال التقييم' : 'Submit Rating'}</span>`;
            }
        }

        // ==========================================
        // ORDER CANCELLATION MODAL
        // ==========================================
        function openCancelOrderModal(orderId, orderNumber) {
            const form = document.getElementById('cancel-order-form');
            form.action = `/account/orders/${orderId}/cancel`;
            document.getElementById('cancel-order-number-display').textContent = `#${orderNumber}`;
            document.getElementById('cancel-order-modal-backdrop').style.display = 'flex';
        }

        function closeCancelModal() {
            document.getElementById('cancel-order-modal-backdrop').style.display = 'none';
        }

        // ==========================================
        // ADDRESS MODAL
        // ==========================================
        function openAddressModal() {
            const form = document.getElementById('address-form');
            form.action = "{{ loc_route('account.addresses.store') }}";
            document.getElementById('addr_method').value = 'POST';
            document.getElementById('addr-modal-title').textContent = "{{ $isAr ? 'إضافة عنوان جديد' : 'Add New Address' }}";
            document.getElementById('addr_label').value = 'home';
            document.getElementById('addr_city').value = '';
            document.getElementById('addr_line').value = '';
            document.getElementById('addr_is_default_shipping').checked = false;
            document.getElementById('address-modal-backdrop').style.display = 'flex';
        }

        function editAddress(addr) {
            const form = document.getElementById('address-form');
            form.action = `/account/addresses/${addr.id}`;
            document.getElementById('addr_method').value = 'PUT';
            document.getElementById('addr-modal-title').textContent = "{{ $isAr ? 'تعديل العنوان' : 'Edit Address' }}";
            document.getElementById('addr_label').value = addr.label || 'home';
            document.getElementById('addr_name').value = addr.recipient_name || '';
            document.getElementById('addr_phone').value = addr.phone || '';
            document.getElementById('addr_city').value = addr.city || '';
            document.getElementById('addr_line').value = addr.address_line || '';
            document.getElementById('addr_is_default_shipping').checked = !!addr.is_default_shipping;
            document.getElementById('address-modal-backdrop').style.display = 'flex';
        }

        function closeAddressModal() {
            document.getElementById('address-modal-backdrop').style.display = 'none';
        }

        // ==========================================
        // SUPPORT TICKET MODAL
        // ==========================================
        function openNewSupportTicketModal(orderId = null) {
            if (orderId) {
                document.getElementById('supp_order_id').value = orderId;
            }
            document.getElementById('support-modal-backdrop').style.display = 'flex';
        }

        function closeSupportModal() {
            document.getElementById('support-modal-backdrop').style.display = 'none';
        }

        // Auto open tab from query parameter if present
        document.addEventListener('DOMContentLoaded', () => {
            const params = new URLSearchParams(window.location.search);
            const tab = params.get('tab');
            if (tab) {
                switchCustomerTab(tab);
            }
        });
    </script>
@endsection
