<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DulceGestión - Software de Gestión para Pastelerías</title>
    <meta name="description" content="El sistema más completo para gestionar tu pastelería. Recetas, costos, presupuestos y ventas en un solo lugar. ¡Empieza gratis!">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --pink-50: #fdf2f8;
            --pink-100: #fce7f3;
            --pink-200: #fbcfe8;
            --pink-300: #f9a8d4;
            --pink-400: #f472b6;
            --pink-500: #ec4899;
            --pink-600: #db2777;
            --fuchsia-500: #d946ef;
            --fuchsia-600: #c026d3;
            --purple-500: #a855f7;
            --purple-600: #9333ea;
            --cream: #fefcf3;
            --cream-100: #fef9e7;
            --text-dark: #4a3728;
            --text-muted: #6b5b4f;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        html {
            scroll-behavior: smooth;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: var(--cream);
            color: var(--text-dark);
            overflow-x: hidden;
        }
        
        .font-display {
            font-family: 'Playfair Display', serif;
        }
        
        /* Navbar */
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 100;
            padding: 1rem 2rem;
            transition: all 0.3s ease;
        }
        
        .navbar.scrolled {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
        }
        
        .navbar-content {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            text-decoration: none;
            color: var(--text-dark);
        }
        
        .logo-icon {
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, var(--pink-400), var(--fuchsia-500));
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }
        
        .logo-text {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            font-weight: 700;
        }
        
        .nav-links {
            display: flex;
            gap: 2rem;
            align-items: center;
        }
        
        .nav-links a {
            text-decoration: none;
            color: var(--text-dark);
            font-weight: 500;
            transition: color 0.3s;
        }
        
        .nav-links a:hover {
            color: var(--pink-500);
        }
        
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem 1.5rem;
            border-radius: 50px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            font-size: 0.95rem;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--pink-500), var(--fuchsia-500));
            color: white;
            box-shadow: 0 4px 20px rgba(236, 72, 153, 0.4);
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 30px rgba(236, 72, 153, 0.5);
        }
        
        .btn-secondary {
            background: white;
            color: var(--pink-600);
            border: 2px solid var(--pink-200);
        }
        
        .btn-secondary:hover {
            background: var(--pink-50);
            border-color: var(--pink-400);
        }
        
        .btn-lg {
            padding: 1rem 2rem;
            font-size: 1.1rem;
        }
        
        /* Hero */
        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            position: relative;
            padding: 8rem 2rem 4rem;
            overflow: hidden;
        }
        
        .hero::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 80%;
            height: 150%;
            background: linear-gradient(135deg, var(--pink-100), var(--fuchsia-500) 30%, var(--purple-500));
            border-radius: 50%;
            opacity: 0.15;
            filter: blur(80px);
            animation: float 20s ease-in-out infinite;
        }
        
        .hero::after {
            content: '';
            position: absolute;
            bottom: -30%;
            left: -10%;
            width: 60%;
            height: 100%;
            background: linear-gradient(135deg, var(--pink-300), var(--pink-500));
            border-radius: 50%;
            opacity: 0.1;
            filter: blur(60px);
            animation: float 15s ease-in-out infinite reverse;
        }
        
        @keyframes float {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            50% { transform: translate(30px, 20px) rotate(5deg); }
        }
        
        .hero-content {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            align-items: center;
            position: relative;
            z-index: 1;
        }
        
        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: linear-gradient(135deg, var(--pink-100), var(--fuchsia-500) 200%);
            padding: 0.5rem 1rem;
            border-radius: 50px;
            font-size: 0.85rem;
            color: var(--pink-600);
            font-weight: 600;
            margin-bottom: 1.5rem;
            animation: fadeInUp 0.8s ease;
        }
        
        .hero h1 {
            font-family: 'Playfair Display', serif;
            font-size: 3.5rem;
            line-height: 1.15;
            margin-bottom: 1.5rem;
            animation: fadeInUp 0.8s ease 0.1s both;
        }
        
        .hero h1 span {
            background: linear-gradient(135deg, var(--pink-500), var(--fuchsia-500));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .hero p {
            font-size: 1.2rem;
            color: var(--text-muted);
            margin-bottom: 2rem;
            line-height: 1.7;
            animation: fadeInUp 0.8s ease 0.2s both;
        }
        
        .hero-buttons {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
            animation: fadeInUp 0.8s ease 0.3s both;
        }
        
        .hero-stats {
            display: flex;
            gap: 2rem;
            margin-top: 3rem;
            animation: fadeInUp 0.8s ease 0.4s both;
        }
        
        .stat {
            text-align: center;
        }
        
        .stat-number {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--pink-500);
        }
        
        .stat-label {
            font-size: 0.9rem;
            color: var(--text-muted);
        }
        
        .hero-image {
            position: relative;
            animation: fadeInRight 1s ease 0.3s both;
        }
        
        .hero-image::before {
            content: '🧁';
            position: absolute;
            top: -20px;
            right: -20px;
            font-size: 4rem;
            animation: bounce 2s ease-in-out infinite;
            z-index: 10;
        }
        
        .hero-image::after {
            content: '🎂';
            position: absolute;
            bottom: -10px;
            left: -30px;
            font-size: 3rem;
            animation: bounce 2s ease-in-out infinite 0.5s;
            z-index: 10;
        }
        
        /* Dashboard Preview Mockup */
        .dashboard-preview {
            background: white;
            border-radius: 20px;
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.15);
            overflow: hidden;
        }
        
        .dashboard-header {
            background: linear-gradient(135deg, #1e1e2e, #2d2d3f);
            padding: 12px 16px;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .dashboard-dots {
            display: flex;
            gap: 6px;
        }
        
        .dashboard-dots span {
            width: 12px;
            height: 12px;
            border-radius: 50%;
        }
        
        .dashboard-title {
            color: white;
            font-size: 0.9rem;
            font-weight: 500;
            opacity: 0.8;
        }
        
        .dashboard-content {
            display: flex;
            min-height: 320px;
        }
        
        .dashboard-sidebar {
            background: linear-gradient(180deg, var(--pink-500), var(--fuchsia-500));
            padding: 16px 12px;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        
        .sidebar-item {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            cursor: pointer;
            transition: all 0.3s ease;
            background: rgba(255,255,255,0.1);
        }
        
        .sidebar-item.active {
            background: white;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }
        
        .dashboard-main {
            flex: 1;
            padding: 20px;
            background: #f8fafc;
        }
        
        .stat-cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            margin-bottom: 20px;
        }
        
        .mini-card {
            background: white;
            border-radius: 12px;
            padding: 16px;
            text-align: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }
        
        .mini-card.pink { border-top: 3px solid var(--pink-500); }
        .mini-card.purple { border-top: 3px solid var(--purple-500); }
        .mini-card.blue { border-top: 3px solid #3b82f6; }
        
        .mini-icon {
            font-size: 1.5rem;
            display: block;
            margin-bottom: 8px;
        }
        
        .mini-value {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--text-dark);
            display: block;
        }
        
        .mini-label {
            font-size: 0.7rem;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .chart-preview {
            background: white;
            border-radius: 12px;
            padding: 16px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }
        
        .chart-title {
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 16px;
        }
        
        .chart-bars {
            display: flex;
            align-items: flex-end;
            gap: 8px;
            height: 100px;
        }
        
        .chart-bar {
            flex: 1;
            background: linear-gradient(180deg, var(--pink-400), var(--fuchsia-500));
            border-radius: 4px 4px 0 0;
            animation: growBar 1s ease-out;
        }
        
        @keyframes growBar {
            from { height: 0 !important; }
        }
        
        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-15px); }
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes fadeInRight {
            from {
                opacity: 0;
                transform: translateX(50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        /* Features */
        .features {
            padding: 6rem 2rem;
            background: white;
        }
        
        .section-header {
            text-align: center;
            max-width: 700px;
            margin: 0 auto 4rem;
        }
        
        .section-badge {
            display: inline-block;
            background: linear-gradient(135deg, var(--pink-100), var(--pink-200));
            color: var(--pink-600);
            padding: 0.5rem 1.25rem;
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 1rem;
        }
        
        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: 2.75rem;
            margin-bottom: 1rem;
            color: var(--text-dark);
        }
        
        .section-subtitle {
            font-size: 1.1rem;
            color: var(--text-muted);
            line-height: 1.7;
        }
        
        .features-grid {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 2rem;
        }
        
        .feature-card {
            background: var(--cream);
            border-radius: 24px;
            padding: 2rem;
            transition: all 0.3s ease;
            border: 1px solid transparent;
        }
        
        .feature-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(236, 72, 153, 0.15);
            border-color: var(--pink-200);
        }
        
        .feature-icon {
            width: 64px;
            height: 64px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            margin-bottom: 1.5rem;
        }
        
        .feature-icon.pink { background: linear-gradient(135deg, var(--pink-100), var(--pink-200)); }
        .feature-icon.purple { background: linear-gradient(135deg, #f3e8ff, #e9d5ff); }
        .feature-icon.blue { background: linear-gradient(135deg, #e0f2fe, #bae6fd); }
        .feature-icon.green { background: linear-gradient(135deg, #dcfce7, #bbf7d0); }
        .feature-icon.orange { background: linear-gradient(135deg, #ffedd5, #fed7aa); }
        .feature-icon.yellow { background: linear-gradient(135deg, #fef9c3, #fef08a); }
        
        .feature-card h3 {
            font-size: 1.25rem;
            margin-bottom: 0.75rem;
            color: var(--text-dark);
        }
        
        .feature-card p {
            font-size: 0.95rem;
            color: var(--text-muted);
            line-height: 1.6;
        }
        
        /* How it works */
        .how-it-works {
            padding: 6rem 2rem;
            background: linear-gradient(180deg, var(--cream) 0%, var(--pink-50) 100%);
        }
        
        .steps-container {
            max-width: 1000px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 3rem;
        }
        
        .step {
            display: flex;
            gap: 2rem;
            align-items: center;
        }
        
        .step:nth-child(even) {
            flex-direction: row-reverse;
        }
        
        .step-number {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--pink-500), var(--fuchsia-500));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            font-weight: 700;
            color: white;
            flex-shrink: 0;
        }
        
        .step-content {
            flex: 1;
            background: white;
            padding: 2rem;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        }
        
        .step-content h3 {
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
            color: var(--text-dark);
        }
        
        .step-content p {
            color: var(--text-muted);
            line-height: 1.6;
        }
        
        /* Pricing */
        .pricing {
            padding: 6rem 2rem;
            background: white;
        }
        
        .pricing-grid {
            max-width: 1100px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 2rem;
            align-items: start;
        }
        
        .pricing-card {
            background: var(--cream);
            border-radius: 24px;
            padding: 2.5rem;
            text-align: center;
            position: relative;
            border: 2px solid transparent;
            transition: all 0.3s ease;
        }
        
        .pricing-card:hover {
            transform: translateY(-5px);
        }
        
        .pricing-card.popular {
            background: linear-gradient(135deg, var(--pink-500), var(--fuchsia-500));
            color: white;
            transform: scale(1.05);
            box-shadow: 0 30px 60px rgba(236, 72, 153, 0.3);
        }
        
        .pricing-card.popular:hover {
            transform: scale(1.05) translateY(-5px);
        }
        
        .popular-badge {
            position: absolute;
            top: -12px;
            left: 50%;
            transform: translateX(-50%);
            background: linear-gradient(135deg, #fbbf24, #f59e0b);
            color: #7c2d12;
            padding: 0.35rem 1rem;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
        }
        
        .pricing-card h3 {
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
        }
        
        .pricing-card .price {
            font-family: 'Playfair Display', serif;
            font-size: 3.5rem;
            font-weight: 700;
            margin: 1rem 0;
        }
        
        .pricing-card .price span {
            font-size: 1rem;
            font-weight: 400;
        }
        
        .pricing-card ul {
            list-style: none;
            text-align: left;
            margin: 2rem 0;
        }
        
        .pricing-card li {
            padding: 0.75rem 0;
            border-bottom: 1px solid rgba(0,0,0,0.05);
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        
        .pricing-card.popular li {
            border-color: rgba(255,255,255,0.2);
        }
        
        .pricing-card li::before {
            content: '✓';
            width: 20px;
            height: 20px;
            background: #dcfce7;
            color: #16a34a;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            font-weight: bold;
        }
        
        .pricing-card.popular li::before {
            background: rgba(255,255,255,0.2);
            color: white;
        }
        
        .pricing-card .btn {
            width: 100%;
            justify-content: center;
        }
        
        .pricing-card.popular .btn-primary {
            background: white;
            color: var(--pink-600);
        }
        
        /* Single Pricing Card */
        .pricing-single {
            max-width: 900px;
            margin: 0 auto;
        }
        
        .pricing-card-single {
            background: white;
            border-radius: 32px;
            overflow: hidden;
            box-shadow: 0 30px 60px rgba(236, 72, 153, 0.15);
            border: 2px solid var(--pink-200);
        }
        
        .pricing-header-single {
            background: linear-gradient(135deg, var(--pink-500), var(--fuchsia-500), var(--purple-500));
            padding: 3rem;
            text-align: center;
            color: white;
        }
        
        .pricing-badge-single {
            display: inline-block;
            background: rgba(255,255,255,0.2);
            padding: 0.5rem 1.25rem;
            border-radius: 50px;
            font-size: 0.9rem;
            font-weight: 600;
            margin-bottom: 1rem;
        }
        
        .pricing-header-single h3 {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
        }
        
        .pricing-header-single > p {
            opacity: 0.9;
            font-size: 1.1rem;
        }
        
        .price-single {
            display: flex;
            align-items: baseline;
            justify-content: center;
            gap: 4px;
            margin: 1.5rem 0 0.5rem;
        }
        
        .price-currency {
            font-size: 2rem;
            font-weight: 600;
        }
        
        .price-amount {
            font-family: 'Playfair Display', serif;
            font-size: 5rem;
            font-weight: 700;
            line-height: 1;
        }
        
        .price-period {
            font-size: 1.25rem;
            opacity: 0.8;
        }
        
        .price-note {
            font-size: 0.9rem;
            opacity: 0.8;
        }
        
        .pricing-features-single {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 2rem;
            padding: 3rem;
            background: var(--cream);
        }
        
        .features-column h4 {
            font-size: 1rem;
            margin-bottom: 1rem;
            color: var(--text-dark);
        }
        
        .features-column ul {
            list-style: none;
        }
        
        .features-column li {
            padding: 0.5rem 0;
            font-size: 0.9rem;
            color: var(--text-muted);
        }
        
        .pricing-cta-single {
            padding: 2rem 3rem 3rem;
            text-align: center;
            background: white;
        }
        
        .pricing-cta-single .btn {
            padding: 1.25rem 3rem;
            font-size: 1.15rem;
        }
        
        .guarantee {
            margin-top: 1rem;
            font-size: 0.9rem;
            color: var(--text-muted);
        }
        
        @media (max-width: 768px) {
            .pricing-features-single {
                grid-template-columns: repeat(2, 1fr);
                gap: 1.5rem;
                padding: 2rem;
            }
            
            .price-amount {
                font-size: 4rem;
            }
            
            .pricing-header-single h3 {
                font-size: 2rem;
            }
        }
        
        @media (max-width: 480px) {
            .pricing-features-single {
                grid-template-columns: 1fr;
            }
        }
        
        /* Testimonials */
        .testimonials {
            padding: 6rem 2rem;
            background: linear-gradient(135deg, var(--pink-50), var(--cream));
        }
        
        .testimonials-grid {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 2rem;
        }
        
        .testimonial-card {
            background: white;
            border-radius: 24px;
            padding: 2rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        }
        
        .testimonial-header {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }
        
        .testimonial-avatar {
            width: 56px;
            height: 56px;
            border-radius: 50%;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(236, 72, 153, 0.3);
        }
        
        .testimonial-avatar svg {
            width: 100%;
            height: 100%;
        }
        
        .testimonial-info h4 {
            font-size: 1rem;
            margin-bottom: 0.25rem;
        }
        
        .testimonial-info span {
            font-size: 0.85rem;
            color: var(--text-muted);
        }
        
        .testimonial-stars {
            color: #fbbf24;
            font-size: 1.1rem;
            margin-bottom: 1rem;
        }
        
        .testimonial-card p {
            color: var(--text-muted);
            line-height: 1.7;
            font-style: italic;
        }
        
        /* CTA */
        .cta {
            padding: 6rem 2rem;
            background: linear-gradient(135deg, var(--pink-500), var(--fuchsia-500), var(--purple-500));
            text-align: center;
            color: white;
            position: relative;
            overflow: hidden;
        }
        
        .cta::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
            animation: slide 30s linear infinite;
        }
        
        @keyframes slide {
            from { transform: translateX(0); }
            to { transform: translateX(60px); }
        }
        
        .cta-content {
            max-width: 700px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
        }
        
        .cta h2 {
            font-family: 'Playfair Display', serif;
            font-size: 3rem;
            margin-bottom: 1rem;
        }
        
        .cta p {
            font-size: 1.2rem;
            opacity: 0.9;
            margin-bottom: 2rem;
        }
        
        .cta .btn {
            background: white;
            color: var(--pink-600);
            font-size: 1.1rem;
            padding: 1rem 2.5rem;
        }
        
        .cta .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }
        
        /* Footer */
        .footer {
            background: var(--text-dark);
            color: white;
            padding: 4rem 2rem 2rem;
        }
        
        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 3rem;
        }
        
        .footer-brand p {
            color: rgba(255,255,255,0.7);
            margin-top: 1rem;
            line-height: 1.7;
        }
        
        .footer h4 {
            font-size: 1rem;
            margin-bottom: 1.5rem;
        }
        
        .footer ul {
            list-style: none;
        }
        
        .footer ul li {
            margin-bottom: 0.75rem;
        }
        
        .footer ul a {
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            transition: color 0.3s;
        }
        
        .footer ul a:hover {
            color: var(--pink-400);
        }
        
        .footer-bottom {
            max-width: 1200px;
            margin: 3rem auto 0;
            padding-top: 2rem;
            border-top: 1px solid rgba(255,255,255,0.1);
            text-align: center;
            color: rgba(255,255,255,0.5);
            font-size: 0.9rem;
        }
        
        /* Responsive */
        @media (max-width: 1024px) {
            .hero-content {
                grid-template-columns: 1fr;
                text-align: center;
            }
            
            .hero h1 {
                font-size: 2.75rem;
            }
            
            .hero-buttons {
                justify-content: center;
            }
            
            .hero-stats {
                justify-content: center;
            }
            
            .hero-image {
                max-width: 500px;
                margin: 0 auto;
            }
            
            .features-grid,
            .pricing-grid,
            .testimonials-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .pricing-card.popular {
                transform: none;
            }
            
            .footer-content {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        
        @media (max-width: 768px) {
            .nav-links {
                display: none;
            }
            
            .hero h1 {
                font-size: 2.25rem;
            }
            
            .section-title {
                font-size: 2rem;
            }
            
            .features-grid,
            .pricing-grid,
            .testimonials-grid {
                grid-template-columns: 1fr;
            }
            
            .step {
                flex-direction: column !important;
                text-align: center;
            }
            
            .cta h2 {
                font-size: 2rem;
            }
            
            .footer-content {
                grid-template-columns: 1fr;
                text-align: center;
            }
        }
        
        /* Mobile menu toggle */
        .mobile-menu-btn {
            display: none;
            background: none;
            border: none;
            cursor: pointer;
            padding: 0.5rem;
        }
        
        @media (max-width: 768px) {
            .mobile-menu-btn {
                display: block;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar" id="navbar">
        <div class="navbar-content">
            <a href="#" class="logo">
                <div class="logo-icon">🧁</div>
                <span class="logo-text">DulceGestión</span>
            </a>
            
            <div class="nav-links">
                <a href="#features">Características</a>
                <a href="#pricing">Precios</a>
                <a href="#testimonials">Testimonios</a>
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-primary">Ir al Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-secondary">Iniciar Sesión</a>
                    <a href="{{ route('register') }}" class="btn btn-primary">Registrarse</a>
                @endauth
            </div>
            
            <button class="mobile-menu-btn">
                <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
        </div>
    </nav>
    
    <!-- Hero -->
    <section class="hero">
        <div class="hero-content">
            <div>
                <div class="hero-badge">
                    ✨ El software #1 para pastelerías
                </div>
                <h1>Gestiona tu pastelería de forma <span>dulce y sencilla</span></h1>
                <p>Controla tus recetas, calcula costos automáticamente, genera presupuestos profesionales y lleva el control de tus ventas. Todo en un solo lugar, diseñado especialmente para ti.</p>
                
                <div class="hero-buttons">
                    <a href="{{ route('register') }}" class="btn btn-primary btn-lg">
                        🚀 Comenzar Ahora
                    </a>
                    <a href="#pricing" class="btn btn-secondary btn-lg">
                        Ver Precio
                    </a>
                </div>
                
                <div class="hero-stats">
                    <div class="stat">
                        <div class="stat-number">500+</div>
                        <div class="stat-label">Pasteleras felices</div>
                    </div>
                    <div class="stat">
                        <div class="stat-number">10K+</div>
                        <div class="stat-label">Recetas creadas</div>
                    </div>
                    <div class="stat">
                        <div class="stat-number">$2M+</div>
                        <div class="stat-label">En ventas gestionadas</div>
                    </div>
                </div>
            </div>
            
            <div class="hero-image">
                <div class="dashboard-preview">
                    <div class="dashboard-header">
                        <div class="dashboard-dots">
                            <span style="background: #ef4444;"></span>
                            <span style="background: #fbbf24;"></span>
                            <span style="background: #22c55e;"></span>
                        </div>
                        <span class="dashboard-title">DulceGestión</span>
                    </div>
                    <div class="dashboard-content">
                        <div class="dashboard-sidebar">
                            <div class="sidebar-item active">📊</div>
                            <div class="sidebar-item">📋</div>
                            <div class="sidebar-item">🧁</div>
                            <div class="sidebar-item">💰</div>
                            <div class="sidebar-item">👥</div>
                        </div>
                        <div class="dashboard-main">
                            <div class="stat-cards">
                                <div class="mini-card pink">
                                    <span class="mini-icon">🎂</span>
                                    <span class="mini-value">24</span>
                                    <span class="mini-label">Recetas</span>
                                </div>
                                <div class="mini-card purple">
                                    <span class="mini-icon">💵</span>
                                    <span class="mini-value">$4,250</span>
                                    <span class="mini-label">Ventas</span>
                                </div>
                                <div class="mini-card blue">
                                    <span class="mini-icon">📄</span>
                                    <span class="mini-value">12</span>
                                    <span class="mini-label">Presupuestos</span>
                                </div>
                            </div>
                            <div class="chart-preview">
                                <div class="chart-title">Ventas del mes</div>
                                <div class="chart-bars">
                                    <div class="chart-bar" style="height: 40%;"></div>
                                    <div class="chart-bar" style="height: 65%;"></div>
                                    <div class="chart-bar" style="height: 45%;"></div>
                                    <div class="chart-bar" style="height: 80%;"></div>
                                    <div class="chart-bar" style="height: 55%;"></div>
                                    <div class="chart-bar" style="height: 90%;"></div>
                                    <div class="chart-bar" style="height: 70%;"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Features -->
    <section class="features" id="features">
        <div class="section-header">
            <div class="section-badge">✨ Características</div>
            <h2 class="section-title">Todo lo que necesitas para tu negocio</h2>
            <p class="section-subtitle">Herramientas diseñadas específicamente para emprendedoras de la pastelería que quieren crecer y profesionalizar su negocio.</p>
        </div>
        
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon pink">📋</div>
                <h3>Gestión de Recetas</h3>
                <p>Organiza todas tus recetas con ingredientes, pasos detallados y fotos. Calcula automáticamente el costo de cada preparación.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon purple">🧮</div>
                <h3>Costeo Automático</h3>
                <p>Define tus ingredientes una vez y el sistema calculará automáticamente el costo de cada receta. ¡Adiós a las hojas de Excel!</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon blue">📄</div>
                <h3>Presupuestos Profesionales</h3>
                <p>Genera presupuestos elegantes en PDF con tu logo para enviar a tus clientes. Profesionaliza tu imagen de marca.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon green">💰</div>
                <h3>Control de Ventas</h3>
                <p>Registra todas tus ventas, métodos de pago y fechas de entrega. Convierte presupuestos aprobados en ventas con un clic.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon orange">👥</div>
                <h3>Base de Clientes</h3>
                <p>Mantén un registro de todos tus clientes, su historial de compras y datos de contacto para fidelizarlos.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon yellow">📊</div>
                <h3>Reportes y Estadísticas</h3>
                <p>Visualiza el rendimiento de tu negocio con gráficos claros. Ventas por período, productos más vendidos y más.</p>
            </div>
        </div>
    </section>
    
    <!-- How it works -->
    <section class="how-it-works">
        <div class="section-header">
            <div class="section-badge">🚀 Cómo funciona</div>
            <h2 class="section-title">Empieza en 3 simples pasos</h2>
            <p class="section-subtitle">Configurar tu negocio es más fácil de lo que imaginas</p>
        </div>
        
        <div class="steps-container">
            <div class="step">
                <div class="step-number">1</div>
                <div class="step-content">
                    <h3>Registra tus ingredientes</h3>
                    <p>Agrega los ingredientes que usas en tu cocina con sus precios y unidades. El sistema los recordará para siempre.</p>
                </div>
            </div>
            
            <div class="step">
                <div class="step-number">2</div>
                <div class="step-content">
                    <h3>Crea tus recetas</h3>
                    <p>Arma tus recetas seleccionando ingredientes. El costo se calcula automáticamente y tú defines tu precio de venta.</p>
                </div>
            </div>
            
            <div class="step">
                <div class="step-number">3</div>
                <div class="step-content">
                    <h3>¡Vende y crece!</h3>
                    <p>Genera presupuestos profesionales, registra tus ventas y mira cómo tu negocio florece con datos claros.</p>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Pricing -->
    <section class="pricing" id="pricing">
        <div class="section-header">
            <div class="section-badge">💎 Precio</div>
            <h2 class="section-title">Un solo plan, todo incluido</h2>
            <p class="section-subtitle">Sin límites, sin sorpresas. Accede a todas las funciones por un precio único.</p>
        </div>
        
        <div class="pricing-single">
            <div class="pricing-card-single">
                <div class="pricing-header-single">
                    <div class="pricing-badge-single">✨ Acceso Completo</div>
                    <h3>DulceGestión Full</h3>
                    <p>Todo lo que necesitas para tu pastelería</p>
                    <div class="price-single">
                        <span class="price-currency">$</span>
                        <span class="price-amount">10</span>
                        <span class="price-period">/mes</span>
                    </div>
                    <p class="price-note">o $100/año (ahorra 2 meses)</p>
                </div>
                
                <div class="pricing-features-single">
                    <div class="features-column">
                        <h4>📋 Gestión de Recetas</h4>
                        <ul>
                            <li>✓ Recetas ilimitadas</li>
                            <li>✓ Ingredientes ilimitados</li>
                            <li>✓ Costeo automático</li>
                            <li>✓ Pasos detallados con fotos</li>
                            <li>✓ Cálculo de márgenes</li>
                        </ul>
                    </div>
                    
                    <div class="features-column">
                        <h4>💼 Ventas y Presupuestos</h4>
                        <ul>
                            <li>✓ Presupuestos ilimitados</li>
                            <li>✓ PDFs profesionales con tu logo</li>
                            <li>✓ Registro de ventas</li>
                            <li>✓ Control de entregas</li>
                            <li>✓ Métodos de pago</li>
                        </ul>
                    </div>
                    
                    <div class="features-column">
                        <h4>📊 Reportes y Clientes</h4>
                        <ul>
                            <li>✓ Dashboard completo</li>
                            <li>✓ Reportes de ventas</li>
                            <li>✓ Base de clientes</li>
                            <li>✓ Historial de compras</li>
                            <li>✓ Exportar a CSV/PDF</li>
                        </ul>
                    </div>
                    
                    <div class="features-column">
                        <h4>🎁 Extras Incluidos</h4>
                        <ul>
                            <li>✓ Tu marca en documentos</li>
                            <li>✓ Soporte prioritario</li>
                            <li>✓ Actualizaciones gratis</li>
                            <li>✓ Capacitación inicial</li>
                            <li>✓ Sin límites de uso</li>
                        </ul>
                    </div>
                </div>
                
                <div class="pricing-cta-single">
                    <a href="{{ route('register') }}" class="btn btn-primary btn-lg">
                        🚀 Comenzar Ahora
                    </a>
                    <p class="guarantee">💝 Garantía de satisfacción 30 días</p>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Testimonials -->
    <section class="testimonials" id="testimonials">
        <div class="section-header">
            <div class="section-badge">💕 Testimonios</div>
            <h2 class="section-title">Lo que dicen nuestras pasteleras</h2>
            <p class="section-subtitle">Historias reales de emprendedoras como tú</p>
        </div>
        
        <div class="testimonials-grid">
            <div class="testimonial-card">
                <div class="testimonial-header">
                    <div class="testimonial-avatar">
                        <svg viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="50" cy="50" r="50" fill="url(#grad1)"/>
                            <circle cx="50" cy="38" r="18" fill="#fde68a"/>
                            <path d="M50 60c-20 0-32 12-32 25v15h64v-15c0-13-12-25-32-25z" fill="#fde68a"/>
                            <circle cx="50" cy="38" r="14" fill="#d97706"/>
                            <defs><linearGradient id="grad1" x1="0" y1="0" x2="100" y2="100"><stop stop-color="#f472b6"/><stop offset="1" stop-color="#c026d3"/></linearGradient></defs>
                        </svg>
                    </div>
                    <div class="testimonial-info">
                        <h4>María González</h4>
                        <span>Dulce María Pastelería 🧁</span>
                    </div>
                </div>
                <div class="testimonial-stars">★★★★★</div>
                <p>"Antes perdía horas calculando costos en Excel. Ahora en segundos sé exactamente cuánto me cuesta cada pastel y cuánto debo cobrar. ¡Mi negocio es más rentable!"</p>
            </div>
            
            <div class="testimonial-card">
                <div class="testimonial-header">
                    <div class="testimonial-avatar">
                        <svg viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="50" cy="50" r="50" fill="url(#grad2)"/>
                            <circle cx="50" cy="38" r="18" fill="#fde68a"/>
                            <path d="M50 60c-20 0-32 12-32 25v15h64v-15c0-13-12-25-32-25z" fill="#fde68a"/>
                            <circle cx="50" cy="38" r="14" fill="#92400e"/>
                            <defs><linearGradient id="grad2" x1="0" y1="0" x2="100" y2="100"><stop stop-color="#a78bfa"/><stop offset="1" stop-color="#7c3aed"/></linearGradient></defs>
                        </svg>
                    </div>
                    <div class="testimonial-info">
                        <h4>Carolina Martínez</h4>
                        <span>Caro's Cupcakes 🎂</span>
                    </div>
                </div>
                <div class="testimonial-stars">★★★★★</div>
                <p>"Los presupuestos en PDF son hermosos. Mis clientes siempre me dicen que se ven muy profesionales. Ha elevado la imagen de mi marca al siguiente nivel."</p>
            </div>
            
            <div class="testimonial-card">
                <div class="testimonial-header">
                    <div class="testimonial-avatar">
                        <svg viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="50" cy="50" r="50" fill="url(#grad3)"/>
                            <circle cx="50" cy="38" r="18" fill="#fde68a"/>
                            <path d="M50 60c-20 0-32 12-32 25v15h64v-15c0-13-12-25-32-25z" fill="#fde68a"/>
                            <circle cx="50" cy="38" r="14" fill="#78350f"/>
                            <defs><linearGradient id="grad3" x1="0" y1="0" x2="100" y2="100"><stop stop-color="#f9a8d4"/><stop offset="1" stop-color="#ec4899"/></linearGradient></defs>
                        </svg>
                    </div>
                    <div class="testimonial-info">
                        <h4>Ana Rodríguez</h4>
                        <span>Delicias de Ana 🍰</span>
                    </div>
                </div>
                <div class="testimonial-stars">★★★★★</div>
                <p>"Por fin tengo todo organizado en un solo lugar. Mis recetas, clientes, ventas... Es como tener una asistente virtual que nunca se equivoca."</p>
            </div>
        </div>
    </section>
    
    <!-- CTA -->
    <section class="cta">
        <div class="cta-content">
            <h2>¿Lista para endulzar tu negocio? 🧁</h2>
            <p>Únete a cientos de pasteleras que ya están creciendo con DulceGestión. Profesionaliza tu pastelería hoy.</p>
            <a href="{{ route('register') }}" class="btn">
                ✨ Comenzar Ahora
            </a>
        </div>
    </section>
    
    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-brand">
                <a href="#" class="logo" style="color: white;">
                    <div class="logo-icon">🧁</div>
                    <span class="logo-text">DulceGestión</span>
                </a>
                <p>El software de gestión diseñado especialmente para pastelerías. Simplifica tu negocio y enfócate en lo que más amas: crear deliciosos postres.</p>
            </div>
            
            <div>
                <h4>Producto</h4>
                <ul>
                    <li><a href="#features">Características</a></li>
                    <li><a href="#pricing">Precios</a></li>
                    <li><a href="#testimonials">Testimonios</a></li>
                    <li><a href="#">Actualizaciones</a></li>
                </ul>
            </div>
            
            <div>
                <h4>Soporte</h4>
                <ul>
                    <li><a href="#">Centro de ayuda</a></li>
                    <li><a href="#">Contacto</a></li>
                    <li><a href="#">Tutoriales</a></li>
                    <li><a href="#">Comunidad</a></li>
                </ul>
            </div>
            
            <div>
                <h4>Legal</h4>
                <ul>
                    <li><a href="#">Términos de uso</a></li>
                    <li><a href="#">Privacidad</a></li>
                    <li><a href="#">Cookies</a></li>
                </ul>
            </div>
        </div>
        
        <div class="footer-bottom">
            <p>© {{ date('Y') }} DulceGestión. Hecho con 💕 para pasteleras emprendedoras.</p>
            <p style="margin-top: 0.5rem;"><a href="{{ route('admin') }}" style="color: rgba(255,255,255,0.4); text-decoration: none; font-size: 0.8rem;">Acceso Administrador</a></p>
        </div>
    </footer>
    
    <script>
        // Navbar scroll effect
        const navbar = document.getElementById('navbar');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
        
        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
        
        // Animate on scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);
        
        document.querySelectorAll('.feature-card, .pricing-card, .testimonial-card, .step').forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(30px)';
            el.style.transition = 'all 0.6s ease';
            observer.observe(el);
        });
    </script>
</body>
</html>
