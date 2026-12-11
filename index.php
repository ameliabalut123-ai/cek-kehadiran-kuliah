<?php
require __DIR__ . '/includes/kehadiran.php';

$contoh = [
    'total'    => '16',
    'berjalan' => '8',
    'hadir'    => '7',
];

$nilai  = $contoh;
$hasil  = null;
$error  = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nilai = [
        'total'    => isset($_POST['total']) ? trim((string) $_POST['total']) : '',
        'berjalan' => isset($_POST['berjalan']) ? trim((string) $_POST['berjalan']) : '',
        'hadir'    => isset($_POST['hadir']) ? trim((string) $_POST['hadir']) : '',
    ];

    $hasil = cek_kelayakan_uas($nilai['total'], $nilai['berjalan'], $nilai['hadir']);

    if (!$hasil['ok']) {
        $error = $hasil['pesan'];
    }
}

$label_status = [
    'aman'        => 'Aman',
    'waspada'     => 'Waspada',
    'kritis'      => 'Kritis',
    'tidak_layak' => 'Tidak Layak',
];

$saran_status = [
    'aman'        => 'Kehadiranmu aman, pertahankan.',
    'waspada'     => 'Tinggal satu kali absen yang aman. Jaga kehadiranmu.',
    'kritis'      => 'Kamu tidak boleh absen lagi sampai akhir semester.',
    'tidak_layak' => 'Absenmu melewati batas. Hubungi dosen atau akademik untuk kebijakan susulan.',
];

$arti_status = [
    'aman' => [
        'nama' => 'Aman',
        'arti' => 'Sisa absen 2 atau lebih.',
    ],
    'waspada' => [
        'nama' => 'Waspada',
        'arti' => 'Sisa absen tinggal 1.',
    ],
    'kritis' => [
        'nama' => 'Kritis',
        'arti' => 'Jatah absen sudah habis.',
    ],
    'tidak_layak' => [
        'nama' => 'Tidak layak',
        'arti' => 'Kehadiran di bawah 75%.',
    ],
];

$tombol_contoh = [
    ['status' => 'aman', 'nama' => 'Aman', 'total' => 16, 'berjalan' => 8, 'hadir' => 7],
    ['status' => 'waspada', 'nama' => 'Waspada', 'total' => 16, 'berjalan' => 8, 'hadir' => 5],
    ['status' => 'kritis', 'nama' => 'Kritis', 'total' => 16, 'berjalan' => 8, 'hadir' => 4],
    ['status' => 'tidak_layak', 'nama' => 'Tidak memenuhi syarat', 'total' => 16, 'berjalan' => 8, 'hadir' => 3],
];

function e($teks)
{
    return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>HadirKu &mdash; Pantau kehadiran, aman sampai UAS</title>
<style>
    @property --p {
        syntax: "<number>";
        inherits: false;
        initial-value: 0;
    }

    :root {
        --ink: #0B1F3A;
        --muted: #55707A;
        --page: #F2F7F7;
        --teal: #0E7490;
        --mint: #34D399;
        --accent: #FFB547;
        --line: #DCE8E8;
        --card: #FFFFFF;
        --aman: #16A34A;
        --waspada: #D97706;
        --kritis: #EA580C;
        --tidak-layak: #DC2626;
        --font: "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
    }

    * { box-sizing: border-box; }

    html, body {
        margin: 0;
        min-height: 100vh;
    }

    body {
        background: #FFFFFF;
        color: var(--ink);
        font-family: var(--font);
        line-height: 1.55;
    }

    h1, h2, p { margin-top: 0; }

    .layout {
        display: grid;
        grid-template-columns: 45% 55%;
        grid-template-rows: minmax(0, 1fr) auto;
        min-height: 100vh;
        width: 100%;
    }

    /* ---------- Kolom kiri: hero ---------- */

    .hero {
        grid-column: 1;
        grid-row: 1 / -1;
        position: relative;
        isolation: isolate;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        padding:
            clamp(26px, 3vw, 56px)
            clamp(24px, 3.4vw, 64px)
            calc(clamp(26px, 3vw, 56px) + 54px);
        color: #FFFFFF;
        background: linear-gradient(135deg, #0B1F3A 0%, #0E7490 68%, #34D399 100%);
    }

    .hero::before {
        content: "";
        position: absolute;
        inset: 0;
        z-index: -1;
        background:
            radial-gradient(620px 420px at 8% 0%, rgba(255, 255, 255, 0.13), transparent 62%),
            repeating-linear-gradient(135deg, rgba(255, 255, 255, 0.045) 0 1px, transparent 1px 16px);
    }

    .hero::after {
        content: "";
        position: absolute;
        right: -150px;
        bottom: 4%;
        z-index: -1;
        width: 380px;
        height: 380px;
        border-radius: 50%;
        background: conic-gradient(from 205deg, rgba(255, 255, 255, 0.3) 0 61%, rgba(255, 255, 255, 0.06) 61% 100%);
        -webkit-mask: radial-gradient(circle, transparent 0 57%, #000 58%);
        mask: radial-gradient(circle, transparent 0 57%, #000 58%);
    }

    .brand {
        display: flex;
        align-items: center;
        gap: 11px;
    }

    .brand-mark {
        display: grid;
        place-items: center;
        width: 38px;
        height: 38px;
        border-radius: 12px;
        background: var(--accent);
        color: var(--ink);
        font-size: 1.05rem;
        font-weight: 800;
        box-shadow: 0 10px 22px -12px rgba(0, 0, 0, 0.65);
    }

    .brand-word {
        font-size: 1.2rem;
        font-weight: 700;
        letter-spacing: -0.02em;
    }

    .hero-title {
        margin: clamp(30px, 4.5vh, 54px) 0 14px;
        font-size: clamp(2.2rem, 3.05vw, 3.2rem);
        font-weight: 800;
        line-height: 1.02;
        letter-spacing: -0.045em;
    }

    .hero-lead {
        max-width: 46ch;
        margin: 0;
        color: #D9EFEC;
        font-size: 0.96rem;
    }

    .rules {
        margin: clamp(24px, 3.6vh, 38px) 0 0;
        padding: 0;
        list-style: none;
        display: grid;
        gap: 12px;
        max-width: 54ch;
    }

    .rules li {
        display: grid;
        grid-template-columns: 30px minmax(0, 1fr);
        gap: 12px;
        padding-top: 12px;
        border-top: 1px solid rgba(255, 255, 255, 0.18);
    }

    .rules .num {
        display: grid;
        place-items: center;
        width: 28px;
        height: 28px;
        border: 1px solid rgba(255, 255, 255, 0.34);
        border-radius: 9px;
        color: var(--accent);
        font-size: 0.73rem;
        font-weight: 700;
        font-variant-numeric: tabular-nums;
    }

    .rules strong {
        display: block;
        font-size: 0.9rem;
        font-weight: 700;
        letter-spacing: -0.01em;
    }

    .rules .desc {
        display: block;
        margin-top: 2px;
        color: #CDE6E3;
        font-size: 0.8rem;
        line-height: 1.45;
    }

    /* Daftar arti status di dalam hero */

    .status-key {
        margin-top: auto;
        padding-top: clamp(24px, 3.6vh, 38px);
    }

    .status-key h2 {
        margin: 0 0 10px;
        color: #E8F8F4;
        font-size: 0.92rem;
        font-weight: 700;
        letter-spacing: -0.01em;
    }

    .status-key ul {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px 18px;
        max-width: 54ch;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .status-key li {
        padding: 8px 0 0;
        border-top: 1px solid rgba(255, 255, 255, 0.16);
    }

    .key-name {
        display: flex;
        align-items: center;
        gap: 7px;
        color: #FFFFFF;
        font-size: 0.8rem;
        font-weight: 700;
    }

    .key-arti {
        display: block;
        margin-top: 1px;
        padding-left: 17px;
        color: #CDE6E3;
        font-size: 0.75rem;
        line-height: 1.4;
    }

    .dot {
        flex: none;
        width: 9px;
        height: 9px;
        border-radius: 50%;
        background: var(--c);
        box-shadow: 0 0 0 2px rgba(255, 255, 255, 0.3);
    }

    /* ---------- Kolom kanan: formulir & hasil ---------- */

    .workspace {
        grid-column: 2;
        grid-row: 1;
        display: flex;
        flex-direction: column;
        min-width: 0;
        padding: clamp(24px, 3.4vw, 64px);
        background: #FFFFFF;
    }

    .form-head h2 {
        margin: 0 0 6px;
        font-size: clamp(1.5rem, 2.1vw, 1.95rem);
        font-weight: 800;
        letter-spacing: -0.03em;
        line-height: 1.15;
    }

    .form-head p {
        max-width: 62ch;
        margin: 0;
        color: var(--muted);
        font-size: 0.9rem;
    }

    .fields {
        display: grid;
        grid-template-columns: 1fr;
        gap: 14px;
        margin-top: 22px;
    }

    .field label {
        display: flex;
        justify-content: space-between;
        align-items: baseline;
        gap: 10px;
        margin-bottom: 6px;
        font-size: 0.89rem;
        font-weight: 650;
    }

    .field .range {
        color: var(--muted);
        font-size: 0.73rem;
        font-weight: 500;
        font-variant-numeric: tabular-nums;
    }

    input[type="number"] {
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #CFE0E0;
        border-radius: 10px;
        background: #FBFDFD;
        color: var(--ink);
        font-family: inherit;
        font-size: 1rem;
        transition: border-color 0.15s ease, box-shadow 0.15s ease, background-color 0.15s ease;
    }

    input[type="number"]:focus {
        outline: none;
        border-color: var(--teal);
        background: #FFFFFF;
        box-shadow: 0 0 0 4px rgba(14, 116, 144, 0.14);
    }

    .hint {
        margin: 6px 0 0;
        color: var(--muted);
        font-size: 0.76rem;
        line-height: 1.4;
    }

    .btn-primary {
        width: 100%;
        margin-top: 18px;
        padding: 13px 20px;
        border: 1px solid rgba(11, 31, 58, 0.08);
        border-radius: 11px;
        background: var(--accent);
        color: var(--ink);
        font-family: inherit;
        font-size: 0.98rem;
        font-weight: 750;
        letter-spacing: -0.01em;
        cursor: pointer;
        box-shadow: 0 14px 26px -18px rgba(180, 110, 0, 0.9);
        transition: background-color 0.15s ease, transform 0.12s ease;
    }

    .btn-primary:hover { background: #FFAC33; }
    .btn-primary:active { transform: translateY(1px); }

    .contoh {
        margin-top: 24px;
        padding-top: 18px;
        border-top: 1px solid var(--line);
    }

    .contoh-head {
        display: flex;
        justify-content: space-between;
        align-items: baseline;
        gap: 10px;
        margin-bottom: 10px;
    }

    .contoh-title {
        margin: 0;
        font-size: 0.87rem;
        font-weight: 700;
    }

    .contoh-note {
        margin: 0;
        color: var(--muted);
        font-size: 0.73rem;
    }

    .contoh-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(155px, 1fr));
        gap: 8px;
    }

    .btn-contoh {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 1px;
        padding: 9px 11px;
        border: 1px solid var(--line);
        border-radius: 9px;
        background: #FBFDFD;
        color: var(--ink);
        font-family: inherit;
        text-align: left;
        cursor: pointer;
        transition: border-color 0.15s ease, background-color 0.15s ease;
    }

    .btn-contoh:hover {
        border-color: var(--c);
        background: var(--tint);
    }

    .btn-contoh .nama {
        display: flex;
        align-items: center;
        gap: 7px;
        font-size: 0.81rem;
        font-weight: 650;
        line-height: 1.3;
    }

    .btn-contoh .angka {
        padding-left: 15px;
        color: var(--muted);
        font-size: 0.72rem;
        font-variant-numeric: tabular-nums;
    }

    .btn-contoh .dot { box-shadow: none; }

    /* Varian warna status */

    .is-aman { --c: var(--aman); --c-ink: #15803D; --tint: #E9F8EF; }
    .is-waspada { --c: var(--waspada); --c-ink: #B45309; --tint: #FCF1DF; }
    .is-kritis { --c: var(--kritis); --c-ink: #C2410C; --tint: #FDEEE4; }
    .is-tidak_layak { --c: var(--tidak-layak); --c-ink: #B91C1C; --tint: #FCEAEA; }

    /* ---------- Hasil ---------- */

    .result {
        margin-top: 26px;
        padding: clamp(20px, 2.4vw, 28px);
        border: 1px solid var(--line);
        border-radius: 20px;
        background: #F7FBFB;
    }

    .result-head {
        display: flex;
        justify-content: space-between;
        align-items: baseline;
        gap: 14px;
        flex-wrap: wrap;
        margin-bottom: 20px;
    }

    .result-head h2 {
        margin: 0;
        font-size: clamp(1.15rem, 1.6vw, 1.35rem);
        font-weight: 750;
        letter-spacing: -0.025em;
    }

    .result-meta {
        margin: 0;
        color: var(--muted);
        font-size: 0.77rem;
        font-variant-numeric: tabular-nums;
    }

    .result-body {
        display: grid;
        grid-template-columns: 1fr;
        justify-items: center;
        gap: 22px;
    }

    .donut {
        --p: 0;
        --ring: var(--c, var(--aman));
        display: grid;
        place-items: center;
        width: 190px;
        height: 190px;
        border-radius: 50%;
        background: conic-gradient(from -90deg, var(--ring) calc(var(--p) * 1%), #E2EDEC 0);
    }

    .donut.is-animated {
        transition: --p 1.1s cubic-bezier(0.2, 0.75, 0.25, 1);
    }

    .donut-hole {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        width: 144px;
        height: 144px;
        border-radius: 50%;
        background: #F7FBFB;
        box-shadow: inset 0 1px 5px rgba(11, 31, 58, 0.07);
    }

    .donut-num {
        color: var(--ink);
        font-size: 1.95rem;
        font-weight: 800;
        line-height: 1;
        letter-spacing: -0.04em;
        font-variant-numeric: tabular-nums;
    }

    .donut-num span {
        margin-left: 1px;
        color: var(--muted);
        font-size: 0.95rem;
        font-weight: 700;
    }

    .donut-cap {
        margin-top: 5px;
        color: var(--muted);
        font-size: 0.7rem;
        font-weight: 600;
    }

    .stats {
        width: 100%;
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
    }

    .stat {
        padding: 14px 16px;
        border: 1px solid #E4EEEE;
        border-radius: 14px;
        background: #FFFFFF;
    }

    .stat-label {
        margin: 0 0 4px;
        color: var(--muted);
        font-size: 0.73rem;
        font-weight: 650;
    }

    .stat-value {
        margin: 0;
        color: var(--ink);
        font-size: clamp(1.15rem, 1.5vw, 1.3rem);
        font-weight: 750;
        line-height: 1.2;
        letter-spacing: -0.02em;
        font-variant-numeric: tabular-nums;
    }

    .stat-value small {
        margin-left: 2px;
        color: var(--muted);
        font-size: 0.76rem;
        font-weight: 600;
        letter-spacing: 0;
    }

    .stat.status-box {
        border-color: var(--tint);
        background: var(--tint);
        box-shadow: inset 3px 0 0 var(--c);
    }

    .stat.status-box .stat-value { color: var(--c-ink); }

    .advice {
        margin: 20px 0 0;
        padding: 13px 16px;
        border-left: 3px solid var(--c);
        border-radius: 6px 12px 12px 6px;
        background: var(--tint);
        color: var(--ink);
        font-size: 0.89rem;
        line-height: 1.5;
    }

    .advice strong {
        color: var(--c-ink);
        font-weight: 750;
    }

    /* ---------- Galat ---------- */

    .error-box {
        margin-top: 18px;
        padding: 14px 16px;
        border: 1px solid #F3C4C4;
        border-left: 4px solid var(--tidak-layak);
        border-radius: 12px;
        background: #FEF2F2;
        color: #8F1D1D;
    }

    .error-box h2 {
        margin: 0 0 3px;
        color: #991B1B;
        font-size: 0.95rem;
        font-weight: 750;
        letter-spacing: -0.01em;
    }

    .error-box p {
        margin: 0;
        font-size: 0.88rem;
    }

    /* ---------- Footer selebar layar ---------- */

    .site-footer {
        grid-column: 1 / -1;
        grid-row: 2;
        position: relative;
        z-index: 2;
        display: flex;
        align-items: center;
        min-height: 54px;
        background: linear-gradient(90deg, rgba(11, 31, 58, 0) 0 45%, #FFFFFF 45% 100%);
        font-size: 0.76rem;
    }

    .foot-brand {
        width: 45%;
        display: flex;
        flex-wrap: wrap;
        align-items: baseline;
        gap: 6px;
        padding: 13px clamp(24px, 3.4vw, 64px);
        border-top: 1px solid rgba(255, 255, 255, 0.22);
        color: rgba(255, 255, 255, 0.8);
    }

    .foot-brand strong {
        color: #FFFFFF;
        font-weight: 750;
    }

    .foot-task {
        flex: 1;
        padding: 13px clamp(24px, 3.4vw, 64px);
        border-top: 1px solid var(--line);
        color: var(--muted);
    }

    /* ---------- Fokus & gerak ---------- */

    a:focus-visible,
    button:focus-visible,
    input:focus-visible {
        outline: 3px solid var(--ink);
        outline-offset: 2px;
    }

    @media (prefers-reduced-motion: reduce) {
        .donut.is-animated { transition: none; }
        .btn-primary, .btn-contoh, input[type="number"] { transition: none; }
    }

    /* ---------- Layar lebar ---------- */

    @media (min-width: 900px) and (max-height: 820px) {
        .hero-title { margin-top: 24px; }
        .rules { margin-top: 18px; gap: 10px; }
        .rules li { padding-top: 10px; }
        .status-key { padding-top: 18px; }
    }

    @media (min-width: 1100px) {
        .fields { grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 16px; }
        .field .range { white-space: nowrap; }
        .result-body {
            grid-template-columns: 190px minmax(0, 1fr);
            justify-items: stretch;
            align-items: center;
            gap: clamp(22px, 2.2vw, 34px);
        }
    }

    /* ---------- Satu kolom ---------- */

    @media (max-width: 899px) {
        .layout {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .hero {
            padding: 28px 22px 30px;
        }

        .hero-title {
            margin: 26px 0 12px;
            font-size: clamp(2rem, 7vw, 2.6rem);
        }

        .hero::after {
            width: 280px;
            height: 280px;
            right: -110px;
        }

        .rules { margin-top: 28px; }

        .status-key {
            padding-top: 28px;
        }

        .status-key ul {
            grid-template-columns: 1fr;
            gap: 4px;
        }

        .status-key li {
            padding: 7px 0;
            border-top: 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.14);
        }

        .workspace {
            flex: 1 1 auto;
            padding: 28px 22px 34px;
        }

        .site-footer {
            flex-direction: column;
            align-items: stretch;
            gap: 0;
            background: #0B1F3A;
        }

        .foot-brand {
            width: 100%;
            padding: 14px 22px 2px;
            border-top: 0;
            color: rgba(255, 255, 255, 0.75);
        }

        .foot-task {
            padding: 2px 22px 14px;
            border-top: 0;
            color: rgba(255, 255, 255, 0.6);
        }
    }

    @media (max-width: 560px) {
        .contoh-grid { grid-template-columns: 1fr 1fr; }
        .stats { grid-template-columns: 1fr; }
        .contoh-note { display: none; }
    }

    @media (max-width: 400px) {
        .contoh-grid { grid-template-columns: 1fr; }
    }
</style>
</head>
<body>
<div class="layout">
    <aside class="hero" aria-labelledby="judul-hero">
        <header class="brand">
            <span class="brand-mark" aria-hidden="true">H</span>
            <span class="brand-word">HadirKu</span>
        </header>

        <h1 class="hero-title" id="judul-hero">Pantau kehadiran, aman sampai UAS</h1>

        <p class="hero-lead">Hitung sisa jatah absenmu dari total pertemuan satu semester, lalu ketahui apakah kamu masih layak mengikuti UAS.</p>

        <ol class="rules">
            <li>
                <span class="num" aria-hidden="true">01</span>
                <div class="rule-body">
                    <strong>Syarat minimal 75%</strong>
                    <span class="desc">Kehadiran dihitung dari total pertemuan satu semester, bukan hanya yang sudah berjalan.</span>
                </div>
            </li>
            <li>
                <span class="num" aria-hidden="true">02</span>
                <div class="rule-body">
                    <strong>Rumus sisa absen</strong>
                    <span class="desc">Batas absen dikurangi absen yang sudah dipakai. Semua angka dihitung bulat.</span>
                </div>
            </li>
            <li>
                <span class="num" aria-hidden="true">03</span>
                <div class="rule-body">
                    <strong>Cara memakai</strong>
                    <span class="desc">Isi tiga angka di formulir. Persentase, status, dan saran keluar seketika.</span>
                </div>
            </li>
        </ol>

        <section class="status-key" aria-labelledby="judul-arti">
            <h2 id="judul-arti">Arti setiap status</h2>
            <ul>
                <?php foreach ($arti_status as $kunci => $item): ?>
                    <li class="is-<?php echo e($kunci); ?>">
                        <span class="key-name"><span class="dot" aria-hidden="true"></span><?php echo e($item['nama']); ?></span>
                        <span class="key-arti"><?php echo e($item['arti']); ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>
    </aside>

    <main class="workspace">
        <header class="form-head">
            <h2>Cek kelayakan UAS</h2>
            <p>Masukkan data kehadiran satu semester. Hasil langsung dihitung tanpa disimpan.</p>
        </header>

        <?php if ($error !== ''): ?>
            <div class="error-box" role="alert">
                <h2>Isian belum bisa dihitung</h2>
                <p><?php echo e($error); ?></p>
            </div>
        <?php endif; ?>

        <form method="post" action="" id="form-cek">
            <div class="fields">
                <div class="field">
                    <label for="total">
                        Total pertemuan
                        <span class="range">1&ndash;32</span>
                    </label>
                    <input type="number" id="total" name="total" min="1" max="32" step="1"
                           inputmode="numeric" value="<?php echo e($nilai['total']); ?>" required>
                    <p class="hint">Jumlah pertemuan terjadwal satu semester.</p>
                </div>

                <div class="field">
                    <label for="berjalan">
                        Sudah berlangsung
                        <span class="range">0&ndash;total</span>
                    </label>
                    <input type="number" id="berjalan" name="berjalan" min="0" step="1"
                           inputmode="numeric" value="<?php echo e($nilai['berjalan']); ?>" required>
                    <p class="hint">Pertemuan yang sudah digelar, termasuk hari ini.</p>
                </div>

                <div class="field">
                    <label for="hadir">
                        Sudah dihadiri
                        <span class="range">0&ndash;berlangsung</span>
                    </label>
                    <input type="number" id="hadir" name="hadir" min="0" step="1"
                           inputmode="numeric" value="<?php echo e($nilai['hadir']); ?>" required>
                    <p class="hint">Pertemuan yang benar-benar kamu hadiri.</p>
                </div>
            </div>

            <button type="submit" class="btn-primary">Cek kelayakan UAS</button>
        </form>

        <div class="contoh">
            <div class="contoh-head">
                <p class="contoh-title">Coba contoh</p>
                <p class="contoh-note">Sekali klik langsung diperiksa</p>
            </div>
            <div class="contoh-grid">
                <?php foreach ($tombol_contoh as $tombol): ?>
                    <button type="button"
                            class="btn-contoh is-<?php echo e($tombol['status']); ?>"
                            data-total="<?php echo e($tombol['total']); ?>"
                            data-berjalan="<?php echo e($tombol['berjalan']); ?>"
                            data-hadir="<?php echo e($tombol['hadir']); ?>"
                            aria-label="Isi contoh <?php echo e($tombol['nama']); ?>: total <?php echo e($tombol['total']); ?>, berjalan <?php echo e($tombol['berjalan']); ?>, hadir <?php echo e($tombol['hadir']); ?>">
                        <span class="nama"><span class="dot" aria-hidden="true"></span><?php echo e($tombol['nama']); ?></span>
                        <span class="angka"><?php echo e($tombol['total']); ?>, <?php echo e($tombol['berjalan']); ?>, <?php echo e($tombol['hadir']); ?></span>
                    </button>
                <?php endforeach; ?>
            </div>
        </div>

        <?php if ($hasil !== null && $hasil['ok']): ?>
            <section class="result is-<?php echo e($hasil['status']); ?>" aria-labelledby="judul-hasil">
                <div class="result-head">
                    <h2 id="judul-hasil">Hasil pengecekan</h2>
                    <p class="result-meta">
                        Total <?php echo e($nilai['total']); ?> &middot;
                        Berlangsung <?php echo e($nilai['berjalan']); ?> &middot;
                        Hadir <?php echo e($nilai['hadir']); ?>
                    </p>
                </div>

                <div class="result-body">
                    <div class="donut" id="donut"
                         data-value="<?php echo e(number_format($hasil['persen'], 1, '.', '')); ?>"
                         style="--p: <?php echo e(number_format($hasil['persen'], 1, '.', '')); ?>"
                         role="img"
                         aria-label="Persentase kehadiran <?php echo e(number_format($hasil['persen'], 1, '.', '')); ?> persen">
                        <div class="donut-hole">
                            <span class="donut-num"><?php echo e(number_format($hasil['persen'], 1, '.', '')); ?><span>%</span></span>
                            <span class="donut-cap">kehadiran</span>
                        </div>
                    </div>

                    <div class="stats">
                        <div class="stat">
                            <p class="stat-label">Persentase</p>
                            <p class="stat-value"><?php echo e(number_format($hasil['persen'], 1, '.', '')); ?> <small>%</small></p>
                        </div>

                        <div class="stat">
                            <p class="stat-label">Minimal hadir</p>
                            <p class="stat-value"><?php echo e($hasil['min_hadir']); ?> <small>pertemuan</small></p>
                        </div>

                        <div class="stat">
                            <p class="stat-label">Sisa jatah absen</p>
                            <p class="stat-value"><?php echo e($hasil['sisa_absen']); ?> <small>kali</small></p>
                        </div>

                        <div class="stat status-box">
                            <p class="stat-label">Status</p>
                            <p class="stat-value"><?php echo e($label_status[$hasil['status']]); ?></p>
                        </div>
                    </div>
                </div>

                <p class="advice"><strong>Saran:</strong> <?php echo e($saran_status[$hasil['status']]); ?></p>
            </section>
        <?php endif; ?>
    </main>

    <footer class="site-footer">
        <div class="foot-brand"><strong>HadirKu</strong> <span>Pantau kehadiran, aman sampai UAS.</span></div>
        <div class="foot-task">Tugas Implementasi dan Pengujian Perangkat Lunak</div>
    </footer>
</div>

<script>
(function () {
    var form = document.getElementById('form-cek');
    if (!form) {
        return;
    }

    var total = document.getElementById('total');
    var berjalan = document.getElementById('berjalan');
    var hadir = document.getElementById('hadir');
    var tombolContoh = document.querySelectorAll('.btn-contoh');

    Array.prototype.forEach.call(tombolContoh, function (tombol) {
        tombol.addEventListener('click', function () {
            total.value = tombol.getAttribute('data-total');
            berjalan.value = tombol.getAttribute('data-berjalan');
            hadir.value = tombol.getAttribute('data-hadir');

            if (typeof form.requestSubmit === 'function') {
                form.requestSubmit();
            } else {
                form.submit();
            }
        });
    });

    var donut = document.getElementById('donut');
    if (donut) {
        var target = donut.getAttribute('data-value');
        donut.style.setProperty('--p', '0');
        void donut.offsetWidth;
        donut.classList.add('is-animated');
        requestAnimationFrame(function () {
            donut.style.setProperty('--p', target);
        });
    }
})();
</script>
</body>
</html>
