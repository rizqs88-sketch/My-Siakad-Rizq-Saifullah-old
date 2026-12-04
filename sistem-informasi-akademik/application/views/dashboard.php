<style>
    /* Menggunakan font Poppins yang sangat modern dan cocok untuk tipografi besar */
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;800;900&display=swap');

    body {
        /* Background tetap dipertahankan */
        background: url('<?php echo base_url("backroundlogin.png"); ?>') no-repeat center center fixed !important;
        background-size: cover !important;
        font-family: 'Poppins', sans-serif;
        
        /* Mengunci halaman agar pas 1 layar dan menghilangkan scrollbar */
        overflow: hidden !important;
        height: 100vh !important;
    }
    
    #body-container {
        /* Menghapus padding/margin yang memicu munculnya scroll */
        padding: 0 !important;
        margin: 0 !important;
    }

    /* Container utama agar teks presisi di tengah sisa layar */
    .container-dashboard {
        height: calc(100vh - 150px); /* Menyesuaikan sisa tinggi setelah dipotong header/menu */
        display: flex;
        align-items: center;
        justify-content: center;
    }

    /* Pembungkus teks dengan animasi masuk yang halus */
    .text-wrapper {
        text-align: center;
        animation: fadeInScale 1.2s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards;
    }

    @keyframes fadeInScale {
        0% { opacity: 0; transform: scale(0.8) translateY(40px); }
        100% { opacity: 1; transform: scale(1) translateY(0); }
    }

    /* Gaya tulisan Selamat Datang yang Unik & Penuh Warna */
    .title-main {
        font-size: 80px;
        font-weight: 900;
        margin: 0;
        line-height: 1.1;
        letter-spacing: -2px;
        
        /* Sentuhan warna: Gradient dinamis dari Biru -> Ungu -> Cyan */
        background: linear-gradient(45deg, #0984e3, #6c5ce7, #00cec9, #0984e3);
        background-size: 300% auto;
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        
        /* Animasi warna yang bergerak (mengalir) */
        animation: gradientFlow 6s ease infinite;
        
        /* Drop shadow digunakan pada teks yang di-clip agar tetap terlihat jelas di atas gambar */
        filter: drop-shadow(0px 10px 20px rgba(0, 0, 0, 0.2));
    }

    @keyframes gradientFlow {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }

    /* Garis dekoratif kecil sebagai aksen manis */
    .decorative-line {
        width: 100px;
        height: 6px;
        /* Warna ceria yang kontras */
        background: linear-gradient(90deg, #fd79a8, #00b894);
        margin: 30px auto;
        border-radius: 20px;
        box-shadow: 0 4px 15px rgba(0, 184, 148, 0.4);
    }

    /* Subjudul */
    .subtitle-main {
        font-size: 28px;
        font-weight: 600;
        color: #2d3436;
        margin-top: 15px;
        letter-spacing: 1px;
        /* Glow putih agar terbaca jika bagian background gelap */
        text-shadow: 0px 0px 15px rgba(255, 255, 255, 0.9), 0px 2px 4px rgba(255, 255, 255, 1);
    }
</style>

<div id="body-container">
    <div class="container container-dashboard">
        <div class="text-wrapper">
            <h1 class="title-main">Selamat Datang</h1>
            <div class="decorative-line"></div>
            <p class="subtitle-main">di Sistem Informasi Akademik</p>
        </div>
    </div>
</div>