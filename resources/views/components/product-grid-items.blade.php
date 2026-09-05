@forelse($products as $product)
    <x-product-card :product="$product" />
@empty
    <div class="catalog-empty-state" style="grid-column: 1 / -1; display: block;">
        <div class="empty-state-icon">
            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="11" cy="11" r="8"/><line x1="21" x2="16.65" y1="21" y2="16.65"/><line x1="8" x2="14" y1="11" y2="11"/></svg>
        </div>
        <h3 class="empty-state-title">{{ app()->getLocale() === 'ar' ? 'لا توجد منتجات مطابقة لاختياراتك' : 'No products match your current filters' }}</h3>
        <p class="empty-state-desc">{{ app()->getLocale() === 'ar' ? 'يرجى تجربة إعادة ضبط بعض الفلاتر لاستعراض الكتالوج بالكامل.' : 'Try resetting some of your selected filters to explore our full kitchen catalog.' }}</p>
        <a href="{{ route('products.index') }}" class="btn btn-primary" style="margin-top: 1rem;">{{ app()->getLocale() === 'ar' ? 'إعادة ضبط الفلاتر' : 'Reset All Filters' }}</a>
    </div>
@endforelse
