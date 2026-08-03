@props([
    'text' => 'Cargando',
    'size' => 'normal', // 'normal' o 'small'
    'fullPage' => false
])

<div class="{{ $fullPage ? 'page-loader' : ($size === 'small' ? 'section-loader' : 'loader-container') }}">
    <div class="loader-cupcake">
        {{-- Corazones flotantes --}}
        <div class="floating-hearts">
            <span class="heart">💖</span>
            <span class="heart">💕</span>
            <span class="heart">💗</span>
        </div>
        
        {{-- Cherry con hoja --}}
        <div class="cupcake-cherry">
            <span class="cherry-leaf"></span>
        </div>
        
        {{-- Frosting con capas y brillos --}}
        <div class="cupcake-frosting">
            <div class="frosting-layer"></div>
            <div class="frosting-layer"></div>
            <div class="frosting-layer"></div>
            <div class="frosting-layer"></div>
            {{-- Brillos --}}
            <div class="frosting-shine"></div>
            <div class="frosting-shine"></div>
            <div class="frosting-shine"></div>
        </div>
        
        {{-- Sprinkles / Confites --}}
        <div class="sprinkles-container">
            <div class="sprinkle"></div>
            <div class="sprinkle"></div>
            <div class="sprinkle"></div>
            <div class="sprinkle"></div>
            <div class="sprinkle"></div>
            <div class="sprinkle"></div>
        </div>
        
        {{-- Bizcocho visible --}}
        <div class="cupcake-cake"></div>
        
        {{-- Capacillo / Wrapper --}}
        <div class="cupcake-wrapper"></div>
        
        {{-- Platito decorativo --}}
        <div class="cupcake-plate"></div>
    </div>
    
    <p class="loader-text">
        {{ $text }}
        <span class="loader-dots">
            <span></span>
            <span></span>
            <span></span>
        </span>
    </p>
</div>
