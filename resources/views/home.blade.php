<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Sistem Informasi Penggunaan AI Mahasiswa PCR</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        :root {
            --black: #0F172A;
            --brown: #005B6E;
            --rust: #006D84;
            --orange: #F51632;

            --white: #FFFFFF;
            --muted: #CBD5E1;

            --card: rgba(255, 255, 255, 0.06);
            --border: rgba(255, 255, 255, 0.12);
        }

        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            background: var(--black);
            color: var(--white);
        }

        .navbar {
            width: 100%;
            position: fixed;
            top: 0;
            z-index: 99;
            padding: 24px 8%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: rgba(12, 12, 12, 0.8);
            backdrop-filter: blur(14px);
            border-bottom: 1px solid var(--border);
        }

        .brand img {
            height: 50px;
            width: auto;
            object-fit: contain;
        }

        .nav-links a {
            color: var(--muted);
            text-decoration: none;
            margin-left: 28px;
            font-size: 15px;
        }

        .nav-links a:hover {
            color: var(--orange);
        }

        .hero {
            min-height: 100vh;
            padding: 130px 8% 70px;
            display: grid;
            grid-template-columns: 1fr 1.1fr;
            gap: 60px;
            align-items: center;
            background:
                radial-gradient(circle at 80% 35%, rgba(245, 22, 50, 0.22), transparent 32%),
                radial-gradient(circle at 10% 80%, rgba(0, 109, 132, 0.25), transparent 30%),
                linear-gradient(135deg, #03141A 0%, #062B34 55%, #005B6E 100%);
        }

        .hero-badge {
            color: var(--orange);
            letter-spacing: 4px;
            font-size: 13px;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 20px;
        }

        .hero h1 {
            font-size: clamp(42px, 6vw, 78px);
            line-height: 1.05;
            margin: 0 0 24px;
        }

        .hero h1 span {
            color: var(--orange);
        }

        .hero p {
            color: var(--muted);
            font-size: 19px;
            line-height: 1.8;
            max-width: 650px;
            margin-bottom: 34px;
        }

        .hero-actions {
            display: flex;
            gap: 18px;
            flex-wrap: wrap;
        }

        .btn-primary,
        .btn-outline {
            padding: 15px 28px;
            border-radius: 999px;
            text-decoration: none;
            font-weight: 700;
            transition: 0.25s;
        }

        .btn-primary {
            background: var(--orange);
            color: var(--white);
        }

        .btn-primary:hover {
            background: #ff7658;
            transform: translateY(-3px);
        }

        .btn-outline {
            border: 1px solid var(--border);
            color: var(--white);
        }

        .btn-outline:hover {
            border-color: var(--orange);
            color: var(--orange);
            transform: translateY(-3px);
        }

        .hero-image {
            position: relative;
        }

        .campus-card {
            width: 100%;
            height: 520px;
            border-radius: 32px;
            overflow: hidden;
            border: 1px solid var(--border);

            background:
                linear-gradient(rgba(12, 12, 12, 0.15),
                    rgba(12, 12, 12, 0.55)),
                url("{{ asset('images/lokasi-bg.webp') }}");

            background-size: cover;
            background-repeat: no-repeat;
            background-position: center center;

            box-shadow: 0 35px 80px rgba(0, 0, 0, 0.45);

            position: relative;
        }

        .image-note {
            position: absolute;
            left: -25px;
            bottom: 35px;
            background: var(--orange);
            color: var(--white);
            padding: 16px 22px;
            border-radius: 18px;
            font-weight: 800;
            box-shadow: 0 20px 40px rgba(242, 97, 63, 0.35);
        }

        .stats-row {
            margin-top: 60px;
            padding-top: 28px;
            border-top: 1px solid var(--border);
            display: flex;
            gap: 50px;
            flex-wrap: wrap;
        }

        .stat-number {
            font-size: 34px;
            font-weight: 800;
            color: var(--white);
        }

        .stat-label {
            color: var(--muted);
            font-size: 14px;
            margin-top: 4px;
        }

        .section {
            padding: 90px 8%;
        }

        .section-title {
            max-width: 760px;
            margin-bottom: 42px;
        }

        .section-title .sub {
            color: var(--orange);
            letter-spacing: 3px;
            text-transform: uppercase;
            font-size: 13px;
            font-weight: bold;
        }

        .section-title h2 {
            font-size: clamp(32px, 4vw, 50px);
            margin: 12px 0;
        }

        .section-title p {
            color: var(--muted);
            line-height: 1.7;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 22px;
        }

        .card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 26px;
            padding: 30px;
            min-height: 160px;
            transition: 0.25s;
        }

        .card:hover {
            transform: translateY(-8px);
            border-color: rgba(242, 97, 63, 0.5);
            background: rgba(242, 97, 63, 0.08);
        }

        .card-icon {
            width: 48px;
            height: 48px;
            border-radius: 16px;
            background: linear-gradient(135deg, var(--rust), var(--orange));
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 18px;
            font-size: 22px;
        }

        .card h3 {
            margin: 0 0 10px;
            color: var(--muted);
            font-size: 15px;
            font-weight: 500;
        }

        .card .number {
            font-size: 36px;
            font-weight: 900;
        }

        .info-box {
            margin-top: 28px;
            background: linear-gradient(135deg, rgba(72, 30, 20, 0.75), rgba(155, 57, 34, 0.45));
            border: 1px solid var(--border);
            border-radius: 28px;
            padding: 36px;
            line-height: 1.8;
        }

        .info-box b {
            color: var(--orange);
        }

        .form-section {
            background:
                radial-gradient(circle at 20% 20%, rgba(242, 97, 63, 0.18), transparent 28%),
                linear-gradient(180deg, #0C0C0C, #140f0d);
        }

        .form-wrapper {
            display: grid;
            grid-template-columns: 0.8fr 1.2fr;
            gap: 34px;
            align-items: start;
        }

        .result-card {
            background: linear-gradient(135deg, var(--rust), var(--orange));
            border-radius: 28px;
            padding: 34px;
            margin-bottom: 24px;
            box-shadow: 0 25px 50px rgba(242, 97, 63, 0.22);
        }

        .result-card p {
            margin: 0 0 10px;
            color: rgba(255, 255, 255, 0.85);
        }

        .result-card h2 {
            margin: 0;
            font-size: 32px;
        }

        .form-info {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 28px;
            padding: 34px;
            position: sticky;
            top: 110px;
        }

        .form-info h3 {
            font-size: 28px;
            margin-top: 0;
        }

        .form-info p {
            color: var(--muted);
            line-height: 1.8;
        }

        .level-list {
            margin-top: 26px;
        }

        .level-item {
            padding: 16px 0;
            border-top: 1px solid var(--border);
        }

        .level-item strong {
            color: var(--orange);
        }

        .form-box {
            background: rgba(255, 255, 255, 0.96);
            color: var(--black);
            border-radius: 30px;
            padding: 38px;
            box-shadow: 0 30px 70px rgba(0, 0, 0, 0.35);
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 22px;
        }

        .form-group.full {
            grid-column: 1 / -1;
        }

        label {
            display: block;
            margin-bottom: 9px;
            font-weight: 800;
            color: #151515;
        }

        input,
        select {
            width: 100%;
            padding: 15px 16px;
            border-radius: 16px;
            border: 1px solid #ddd;
            background: #f7f7f7;
            font-size: 15px;
            outline: none;
        }

        input:focus,
        select:focus {
            border-color: var(--orange);
            background: #fff;
            box-shadow: 0 0 0 4px rgba(242, 97, 63, 0.12);
        }

        button {
            width: 100%;
            margin-top: 26px;
            padding: 17px;
            background: linear-gradient(135deg, var(--rust), var(--orange));
            color: white;
            border: none;
            border-radius: 18px;
            font-size: 17px;
            font-weight: 900;
            cursor: pointer;
            transition: 0.25s;
        }

        button:hover {
            transform: translateY(-3px);
            box-shadow: 0 18px 35px rgba(242, 97, 63, 0.3);
        }

        footer {
            padding: 30px 8%;
            border-top: 1px solid var(--border);
            color: var(--muted);
            text-align: center;
        }

        @media (max-width: 900px) {
            .navbar {
                padding: 20px;
            }

            .nav-links {
                display: none;
            }

            .hero,
            .form-wrapper {
                grid-template-columns: 1fr;
            }

            .cards {
                grid-template-columns: 1fr 1fr;
            }

            .form-info {
                position: static;
            }
        }

        @media (max-width: 600px) {

            .cards,
            .form-grid {
                grid-template-columns: 1fr;
            }

            .hero {
                padding-top: 120px;
            }

            .campus-card {
                min-height: 320px;
            }

            .image-note {
                left: 20px;
            }
        }
    </style>
</head>

<body>

    <nav class="navbar">
        <div class="brand">
            <img src="{{ asset('images/LOGO RESMI PCR - RGB .png') }}" alt="Logo PCR">
        </div>
        <div class="nav-links">
            <a href="#informasi">Informasi</a>
            <a href="#form">Klasifikasi</a>
        </div>
    </nav>

    <section class="hero">
        <div>
            <div class="hero-badge">Decision Tree Rule-Based System</div>
            <h1>Sistem Informasi <span>Penggunaan AI</span> Mahasiswa PCR</h1>
            <p>
                Sistem ini membantu menentukan tingkat penggunaan Artificial Intelligence
                di kalangan mahasiswa Politeknik Caltex Riau berdasarkan hasil model
                Machine Learning Decision Tree yang diimplementasikan menjadi rule-based.
            </p>

            <div class="hero-actions">
                <a href="#form" class="btn-primary">Mulai Klasifikasi →</a>
                <a href="#informasi" class="btn-outline">Lihat Informasi</a>
            </div>

            <div class="stats-row">
                <div>
                    <div class="stat-number">{{ $total }}</div>
                    <div class="stat-label">Total Pengguna</div>
                </div>
                <div>
                    <div class="stat-number">3</div>
                    <div class="stat-label">Kategori Klasifikasi</div>
                </div>
                <div>
                    <div class="stat-number">DT</div>
                    <div class="stat-label">Decision Tree</div>
                </div>
            </div>
        </div>

        <div class="hero-image">
            <div class="campus-card"></div>
            <div class="image-note">Klasifikasi Pengguna AI</div>
        </div>
    </section>

    <section class="section" id="informasi">
        <div class="section-title">
            <div class="sub">Dashboard Ringkas</div>
            <h2>Informasi Tingkat Penggunaan AI</h2>
            <p>
                Data berikut berasal dari pengguna yang telah mengisi form klasifikasi.
                Setiap input akan disimpan ke database dan dihitung otomatis berdasarkan hasil label.
            </p>
        </div>

        <div class="cards">
            <div class="card">
                <div class="card-icon">👥</div>
                <h3>Total Pengguna</h3>
                <div class="number">{{ $total }}</div>
            </div>

            <div class="card">
                <div class="card-icon">🚀</div>
                <h3>Sangat Aktif</h3>
                <div class="number">{{ $sangatAktif }}</div>
            </div>

            <div class="card">
                <div class="card-icon">⚡</div>
                <h3>Aktif</h3>
                <div class="number">{{ $aktif }}</div>
            </div>

            <div class="card">
                <div class="card-icon">📊</div>
                <h3>Dasar</h3>
                <div class="number">{{ $moderat }}</div>
            </div>
        </div>

        <div class="info-box">
            <h2>Cara Kerja Sistem</h2>
            <p>
                Sistem ini menggunakan hasil model <b>Decision Tree</b> yang sebelumnya dibuat
                dari data training penggunaan AI mahasiswa PCR. Hasil pohon keputusan kemudian
                diubah menjadi aturan <b>IF ELSE</b> pada Laravel, sehingga sistem dapat
                menentukan kategori pengguna secara cepat.
            </p>
            <p>
                Kategori yang dihasilkan adalah <b>Pengguna AI Sangat Aktif</b>,
                <b>Pengguna AI Aktif</b>, dan <b>Pengguna AI Dasar</b>.
            </p>
        </div>
    </section>

    <section class="section form-section" id="form">
        <div class="section-title">
            <div class="sub">Kuesioner Singkat</div>
            <h2>Form Klasifikasi Penggunaan AI</h2>
            <p>
                Isi data berikut untuk mengetahui tingkat penggunaan AI Anda dalam kegiatan perkuliahan.
            </p>
        </div>

        <div class="form-wrapper">
            <div class="form-info">
                <h3>Hasil akan muncul setelah submit</h3>
                <p>
                    Sistem akan membaca input Anda, menjalankan aturan Decision Tree,
                    lalu menyimpan hasil klasifikasi ke database.
                </p>

                <div class="level-list">
                    <div class="level-item">
                        <strong>Sangat Aktif</strong><br>
                        Pengguna dengan intensitas pemanfaatan AI yang tinggi.
                    </div>
                    <div class="level-item">
                        <strong>Aktif</strong><br>
                        Pengguna yang cukup rutin memakai AI dalam perkuliahan.
                    </div>
                    <div class="level-item">
                        <strong>Dasar</strong><br>
                        Pengguna yang memakai AI pada kondisi tertentu saja.
                    </div>
                </div>
            </div>

            <div>
                @if(session('hasil'))
                    <div class="result-card">
                        <p>Hasil klasifikasi Anda:</p>
                        <h2>{{ session('hasil') }}</h2>
                    </div>
                @endif

                <div class="form-box">
                    <form action="{{ route('prediksi.store') }}" method="POST">
                        @csrf

                        <div class="form-grid">
                            <div class="form-group">
                                <label>Nama</label>
                                <input type="text" name="nama" placeholder="Masukkan nama Anda" required>
                            </div>

                            <div class="form-group">
                                <label>Jenis Kelamin</label>
                                <select name="jenis_kelamin" required>
                                    <option value="">Pilih jenis kelamin</option>
                                    <option value="Laki - Laki">Laki - Laki</option>
                                    <option value="Perempuan">Perempuan</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Program Studi</label>
                                <input type="text" name="jurusan" placeholder="Contoh: D4 Teknik Informatika" required>
                            </div>

                            <div class="form-group">
                                <label>Generasi</label>
                                <select name="generasi" required>
                                    <option value="">Pilih generasi</option>
                                    <option value="G22">G22</option>
                                    <option value="G23">G23</option>
                                    <option value="G24">G24</option>
                                    <option value="G25">G25</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Seberapa sering menggunakan AI?</label>
                                <select name="frekuensi_ai" required>
                                    <option value="">Pilih frekuensi</option>
                                    <option value="Sangat Sering">Sangat Sering</option>
                                    <option value="Sering">Sering</option>
                                    <option value="Kadang-kadang">Kadang-kadang</option>
                                    <option value="Jarang">Jarang</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Seberapa membantu AI?</label>
                                <select name="tingkat_bantuan_ai" required>
                                    <option value="">Pilih tingkat bantuan</option>
                                    <option value="Sangat membantu">Sangat membantu</option>
                                    <option value="Membantu">Membantu</option>
                                    <option value="Cukup membantu">Cukup membantu</option>
                                    <option value="Kurang membantu">Kurang membantu</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Jenis AI yang digunakan</label>
                                <select name="jenis_ai" required>
                                    <option value="">Pilih jenis AI</option>
                                    <option value="ChatGPT">ChatGPT</option>
                                    <option value="Gemini">Gemini</option>
                                    <option value="Copilot">Copilot</option>
                                    <option value="Perplexity">Perplexity</option>
                                    <option value="Lainnya">Lainnya</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Waktu menggunakan AI</label>
                                <select name="waktu_ai" required>
                                    <option value="">Pilih waktu penggunaan</option>
                                    <option value="Saat mengerjakan tugas">Saat mengerjakan tugas</option>
                                    <option value="Saat belajar mandiri">Saat belajar mandiri</option>
                                    <option value="Saat mencari referensi">Saat mencari referensi</option>
                                    <option value="Setiap dibutuhkan">Setiap dibutuhkan</option>
                                </select>
                            </div>
                        </div>

                        <button type="submit">Lihat Hasil Klasifikasi →</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <footer id="footer">
        Sistem Informasi Penggunaan AI Mahasiswa PCR © {{ date('Y') }} Kelompok 5
    </footer>

</body>

</html>
