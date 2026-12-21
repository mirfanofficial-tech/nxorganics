<div class="nx-drawer" id="cartDrawer" data-url="{{ route('cart.drawer') }}" aria-hidden="true">
    <div class="nx-drawer__overlay" data-cart-close></div>
    <aside class="nx-drawer__panel" role="dialog" aria-modal="true" aria-labelledby="cartDrawerTitle">
        <header class="nx-drawer__head">
            <h2 id="cartDrawerTitle">Cart <span class="nx-drawer__count" data-cart-count>{{ collect(session('cart', []))->sum() }}</span></h2>
            <button type="button" class="nx-drawer__close" data-cart-close aria-label="Close cart">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M6 6l12 12M18 6L6 18"/></svg>
            </button>
        </header>
        <div class="nx-drawer__msg" data-cart-msg hidden></div>
        <div class="nx-drawer__content" id="cartDrawerBody" aria-live="polite">
            <div class="nx-drawer__loading"><span class="nx-spinner"></span></div>
        </div>
    </aside>
</div>
