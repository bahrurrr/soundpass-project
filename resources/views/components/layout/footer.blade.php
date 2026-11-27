<footer class="site-footer">
    <div class="footer-main">
        <div class="footer-brand">
            <span class="brand-symbol brand-symbol-light"><i></i><i></i><i></i></span>
            <strong>sound<span>pass</span></strong>
        </div>
        @if($variant === 'admin')
            <p>Panel Manajemen &amp; Operasional Tiket Konser<br>Laravel 12 + PostgreSQL.</p>
            <div class="footer-social">ADMIN <span>·</span> PETUGAS <span>·</span> API</div>
        @else
            <p>Tempat musik mempertemukan<br>kita, satu momen pada satu waktu.</p>
            <div class="footer-social">INSTAGRAM <span>·</span> TIKTOK <span>·</span> X</div>
        @endif
    </div>
    <div class="footer-bottom">
        @if($variant === 'admin')
            <span>© 2026 SOUNDPASS STAFF PORTAL.</span>
            <span>INTERNAL MANAGEMENT</span>
        @else
            <span>© 2026 SOUNDPASS. DIBUAT UNTUK PECINTA MUSIK.</span>
            <span>SYARAT &amp; KETENTUAN <i>·</i> PRIVASI</span>
        @endif
    </div>
</footer>
