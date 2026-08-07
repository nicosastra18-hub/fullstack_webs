    </div><!-- /.main-scroll -->
</div><!-- /.app-shell -->

<script>
    /* ---------- Dark / Light mode ---------- */
    function toggleTheme() {
        document.body.classList.toggle('dark-mode');
        try { sessionStorage.setItem('theme', document.body.classList.contains('dark-mode') ? 'dark' : 'light'); } catch(e) {}
    }
    (function initTheme(){
        try {
            if (sessionStorage.getItem('theme') === 'dark') document.body.classList.add('dark-mode');
        } catch(e) {}
    })();

    /* ---------- Modal open/close dengan animasi ---------- */
    function openModal(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) requestAnimationFrame(() => modal.classList.add('open'));
    }
    function closeModal(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) modal.classList.remove('open');
    }
    document.querySelectorAll('.modal-overlay').forEach(overlay => {
        overlay.addEventListener('click', (e) => { if (e.target === overlay) overlay.classList.remove('open'); });
    });

    /* ---------- Konfirmasi hapus data ---------- */
    function confirmDelete(formId, namaData) {
        if (confirm('Yakin ingin menghapus data "' + namaData + '"? Tindakan ini tidak bisa dibatalkan.')) {
            document.getElementById(formId).submit();
        }
    }

    /* ---------- Ripple effect pada tombol ---------- */
    document.querySelectorAll('.btn-anim').forEach(btn => {
        btn.addEventListener('click', function(e) {
            const rect = this.getBoundingClientRect();
            const ripple = document.createElement('span');
            const size = Math.max(rect.width, rect.height);
            ripple.className = 'ripple-span';
            ripple.style.width = ripple.style.height = size + 'px';
            ripple.style.left = (e.clientX - rect.left - size / 2) + 'px';
            ripple.style.top = (e.clientY - rect.top - size / 2) + 'px';
            this.appendChild(ripple);
            setTimeout(() => ripple.remove(), 600);
        });
    });

    /* ---------- Count-up animasi untuk angka statistik ---------- */
    function animateCountUp() {
        document.querySelectorAll('.count-up').forEach(el => {
            const target = parseInt(el.dataset.target || el.innerText, 10);
            if (isNaN(target)) return;
            let current = 0;
            const step = Math.max(1, Math.ceil(target / 30));
            const timer = setInterval(() => {
                current += step;
                if (current >= target) { current = target; clearInterval(timer); }
                el.innerText = current;
            }, 20);
        });
    }
    document.addEventListener('DOMContentLoaded', animateCountUp);
</script>

<?php if (!empty($extraScript)) echo $extraScript; ?>

</body>
</html>
