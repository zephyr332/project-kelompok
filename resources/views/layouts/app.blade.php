<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Toko Kue Imu</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font (opsional tapi cakep) -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        body {
            background-color: #f6efe9; /* nude */
            font-family: 'Poppins', sans-serif;
        }

        /* NAVBAR */
        .navbar {
            background-color: #6f4e37; /* coklat */
        }

        .navbar-brand {
            font-weight: 600;
            color: #fff !important;
            letter-spacing: 0.5px;
        }

        /* CONTENT CONTAINER */
        .content-wrapper {
            background-color: transparent;
            padding-bottom: 40px;
        }
        /* CARD KUE */
.card {
    background-color: #fffaf6;
    border-radius: 18px;
    border: none;
    transition: all 0.3s ease;
}

.card:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 28px rgba(111, 78, 55, 0.25);
}

/* JUDUL KUE */
.card h5 {
    color: #5a3e2b;
    font-weight: 600;
}

/* HARGA */
.price {
    color: #a0522d;
    font-size: 18px;
}

/* BUTTON BELI */
.btn-brown {
    background-color: #6f4e37;
    color: #fff;
    padding: 8px 20px;
    border-radius: 10px;
}

.btn-brown:hover {
    background-color: #5a3e2b;
    color: #fff;
}

/* BUTTON DISABLED */
.btn-disabled {
    background-color: #d6c4b8;
    color: #fff;
    border-radius: 10px;
}
.hero-bg {
    background: radial-gradient(circle at top,
        rgba(111,78,55,0.12),
        transparent 60%);
    padding: 80px 0;
}
/* ANIMATION */
.fade-up {
    animation: fadeUp 0.8s ease forwards;
}

.delay-1 { animation-delay: 0.2s; }
.delay-2 { animation-delay: 0.4s; }

@keyframes fadeUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
.hero-bg {
    background-color: #f6efe9;
    background-image:
        radial-gradient(#e6d6c8 1px, transparent 1px);
    background-size: 24px 24px;
    padding: 90px 0;
}
.role-card {
    background-color: #fffaf6;
    border-radius: 24px;
    padding: 40px 30px;
    transition: all 0.4s ease;
}

.role-card:hover {
    transform: translateY(-12px);
    box-shadow: 0 25px 45px rgba(111,78,55,0.28);
}

.role-card:hover .role-icon {
    transform: scale(1.1) rotate(3deg);
}

.role-icon {
    transition: all 0.3s ease;
}
/* FRAME JUDUL LUCU */
.title-frame {
    background-color: #fffaf6;
    border: 2px dashed #d4b8a6;
    border-radius: 28px;
    padding: 30px 25px;
    position: relative;
    max-width: 560px;
    margin: 0 auto 50px;
}

/* ORNAMEN BULAT */
.title-frame::before,
.title-frame::after {
    content: "🍪";
    position: absolute;
    font-size: 26px;
}

.title-frame::before {
    top: -14px;
    left: -14px;
}

.title-frame::after {
    bottom: -14px;
    right: -14px;
}

/* JUDUL */
.title-frame h2 {
    color: #6f4e37;
    font-weight: 700;
}

/* TAGLINE */
.title-frame p {
    font-size: 15px;
    color: #8a6a55;
    margin-bottom: 0;
}

/* GARIS DEKOR */
.title-decor {
    width: 90px;
    height: 4px;
    background: linear-gradient(
        to right,
        transparent,
        #6f4e37,
        transparent
    );
    margin: 14px auto;
    border-radius: 10px;
}
/* FOOTER COPYRIGHT */
.footer {
    margin-top: 80px;
    padding: 20px 10px;
    text-align: center;
    font-size: 14px;
    color: #8a6a55;
}

.footer-box {
    display: inline-block;
    background-color: #fffaf6;
    border: 1.5px dashed #d4b8a6;
    border-radius: 18px;
    padding: 10px 22px;
}

.footer-box span {
    color: #6f4e37;
    font-weight: 600;
}

    </style>
</head>
<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg shadow-sm">
        <div class="container">
            <a href="{{ url('/') }}" class="navbar-brand text-decoration-none">
                🎂 Toko Kue Imu
            </a>
        </div>
    </nav>

    <!-- CONTENT -->
   <div class="hero-bg">
    <div class="container mt-5 content-wrapper">
        @yield('content')
    </div>
</div>


    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- FOOTER -->
<div class="footer">
    <div class="footer-box">
        © {{ date('Y') }} <span>Toko Kue Imu</span> · Made with 🤎 & 🍰
    </div>
</div>

</body>
</html>
