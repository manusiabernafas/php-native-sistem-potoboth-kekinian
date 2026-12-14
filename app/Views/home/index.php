<?php require APPROOT . '/Views/layouts/header.php'; ?>

<div class="groovy-site">
    <header class="groovy-nav">
        <a href="<?= BASEURL; ?>/" class="groovy-logo" aria-label="Mobooth beranda"><span aria-hidden="true"></span>Mobooth</a>
        <nav aria-label="Navigasi utama">
            <a href="<?= BASEURL; ?>/home/about">Tentang</a>
            <a href="<?= BASEURL; ?>/home/contact">Kontak</a>
            <a href="<?= BASEURL; ?>/home/donate">Dukung Mobooth</a>
        </nav>
        <a class="groovy-btn nav-cta" href="<?= BASEURL; ?>/home/playground">Buka booth <span aria-hidden="true">&#8599;</span></a>
    </header>

    <main>
        <section class="groovy-hero" aria-labelledby="hero-title">
            <div class="groovy-intro">
                <p class="groovy-kicker"><i data-lucide="camera" aria-hidden="true"></i> Photobooth web</p>
                <h1 id="hero-title">Siap, <span>jepret!</span></h1>
                <p>Pilih bingkai, ambil foto atau unggah dari galeri, lalu unduh hasilnya sebagai strip foto atau GIF.</p>
                <div class="groovy-actions">
                    <a class="groovy-btn primary" href="<?= BASEURL; ?>/home/playground">Mulai foto <span aria-hidden="true">&#8599;</span></a>
                    <a class="groovy-btn" href="#kios">Lihat lokasi kios</a>
                </div>
                <button type="button" class="btn-google-login groovy-google">Masuk dengan Google</button>
            </div>
            <div class="groovy-art">
                <img src="<?= BASEURL; ?>/assets/img/camera-mascot.webp" alt="" width="720" height="720" fetchpriority="high">
                <div class="groovy-stamp"><span>GRATIS<br>TANPA AKUN</span></div>
            </div>
        </section>

        <section class="groovy-stations" id="kios" aria-labelledby="kios-title">
            <h2 id="kios-title">Kios aktif</h2>
            <?php if ($activeBooths): ?>
                <div class="groovy-station-list">
                    <?php foreach ($activeBooths as $booth): ?>
                        <article>
                            <i data-lucide="map-pin" aria-hidden="true"></i>
                            <div>
                                <h3><?= htmlspecialchars($booth['name']); ?></h3>
                                <p><?= htmlspecialchars($booth['location']); ?></p>
                                <?php if (!empty($booth['notes'])): ?><p><?= htmlspecialchars($booth['notes']); ?></p><?php endif; ?>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p>Saat ini belum ada kios aktif.</p>
            <?php endif; ?>
        </section>
    </main>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    // Load Google Identity Services Script dynamically if not exists
    if (!document.querySelector('script[src="https://accounts.google.com/gsi/client"]')) {
        const script = document.createElement('script');
        script.src = 'https://accounts.google.com/gsi/client';
        script.async = true;
        script.defer = true;
        document.head.appendChild(script);
    }

    // Handle Google SSO Login Button (Real OAuth Integration)
    const btnGoogleLogin = document.querySelector('.btn-google-login');
    if (btnGoogleLogin) {
        btnGoogleLogin.addEventListener('click', () => {
            if (typeof google === 'undefined' || !google.accounts) {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal Memuat Script',
                    text: 'Pastikan koneksi internet Anda stabil untuk memuat Google OAuth Services.'
                });
                return;
            }

            const clientId = '675372273842-lkc0n2ts6g0uudep3d2lo1qb9oc40j7o.apps.googleusercontent.com';

            const tokenClient = google.accounts.oauth2.initTokenClient({
                client_id: clientId,
                scope: 'https://www.googleapis.com/auth/userinfo.profile https://www.googleapis.com/auth/userinfo.email',
                callback: (tokenResponse) => {
                    if (tokenResponse && tokenResponse.access_token) {
                        Swal.fire({
                            title: 'Authenticating...',
                            text: 'Memverifikasi akun Google Anda...',
                            allowOutsideClick: false,
                            didOpen: () => { Swal.showLoading(); }
                        });

                        // Fetch user info from Google using the access token
                        fetch('https://www.googleapis.com/oauth2/v3/userinfo', {
                            headers: { Authorization: `Bearer ${tokenResponse.access_token}` }
                        })
                        .then(res => res.json())
                        .then(data => {
                            if (data.name && data.email) {
                                // Save to our database
                                fetch(window.BASEURL + '/home/player_login', {
                                    method: 'POST',
                                    headers: { 'Content-Type': 'application/json' },
                                    body: JSON.stringify({ name: data.name, type: 'Google', email: data.email })
                                }).then(() => {
                                    Swal.close();
                                    window.location.assign(window.BASEURL + '/home/playground');
                                }).catch(() => {
                                    Swal.close();
                                    window.location.assign(window.BASEURL + '/home/playground');
                                });
                            }
                        })
                        .catch(() => {
                            Swal.fire('Error', 'Gagal mengambil data profil Google.', 'error');
                        });
                    }
                },
            });

            // Trigger the Google popup
            tokenClient.requestAccessToken();
        });
    }

});
</script>
<?php require APPROOT . '/Views/layouts/footer.php'; ?>
