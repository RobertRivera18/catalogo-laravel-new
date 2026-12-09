{{-- Efecto de temporada (copos) --}}
<div aria-hidden="true">
    @for ($i = 0; $i < 22; $i++)
        <span class="snowflake" style="left: {{ mt_rand(0, 1000) / 10 }}%; animation-duration: {{ 9 + mt_rand(0, 100) / 10 }}s; animation-delay: -{{ mt_rand(0, 180) / 10 }}s; font-size: {{ 8 + mt_rand(0, 10) }}px; color: {{ $i % 3 === 0 ? 'var(--brand)' : '#93c5fd' }}; opacity: .55">✻</span>
    @endfor
</div>
