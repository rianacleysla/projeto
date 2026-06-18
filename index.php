<html>
<head>
    <title>Marketplace</title>
    <style>
        :root {
            --navy: #0a1628;
            --navy-mid: #0f2040;
            --navy-card: #132952;
            --gold: #c9a84c;
            --gold-light: #e8c97a;
            --gold-dim: #a07c32;
            --text-main: #f0eadc;
            --text-muted: #8fa3bf;
            --border: rgba(201, 168, 76, 0.25); 
            --border-hover: rgba(201, 168, 76, 0.5);
            --success: #3aaf85;
            --radius: 20px; 
            --sidebar-width: 280px;
            --sidebar-collapsed-width: 70px;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'DM Sans', sans-serif;
            background-color: var(--navy);
            color: var(--text-main);
            min-height: 100vh;
            background-image:
                radial-gradient(ellipse 80% 60% at 10% 10%, rgba(201,168,76,0.06) 0%, transparent 60%),
                radial-gradient(ellipse 60% 50% at 90% 90%, rgba(15,32,64,0.8) 0%, transparent 60%);
            display: flex;
            flex-direction: column;
        }

        .app-container {
            display: flex;
            flex: 1;
            min-height: calc(100vh - 64px);
        }

        .topbar {
            background: rgba(10, 22, 40, 0.92);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--border);
            padding: 0 40px;
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .logo {
            font-family: 'Playfair Display', serif;
            color: var(--gold);
            font-size: 20px;
            letter-spacing: 0.5px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logo-dot {
            width: 8px;
            height: 8px;
            background: var(--gold);
            border-radius: 50%;
            box-shadow: 0 0 6px var(--gold);
        }

        .sidebar {
            width: var(--sidebar-width);
            background: rgba(15, 32, 64, 0.95);
            border-right: 1px solid var(--border);
            padding: 20px 15px;
            display: flex;
            flex-direction: column;
            gap: 10px;
            transition: width 0.3s ease;
            overflow: hidden;
            white-space: nowrap;
            z-index: 10;
        }

        .sidebar.collapsed {
            width: var(--sidebar-collapsed-width);
            padding: 20px 10px;
            align-items: center;
        }

        .sidebar.collapsed .nav-item span {
            display: none;
        }

        .toggle-btn {
            background: transparent;
            border: 1px solid var(--border);
            color: var(--gold);
            padding: 10px;
            border-radius: 12px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background 0.2s;
            margin-bottom: 15px;
            width: 100%;
        }

        .toggle-btn:hover {
            background: rgba(201,168,76,0.1);
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 15px;
            color: var(--text-muted);
            text-decoration: none;
            padding: 14px;
            border-radius: 12px;
            transition: all 0.2s ease;
            width: 100%;
        }

        .nav-item:hover {
            color: var(--text-main);
            background: rgba(201,168,76,0.08);
            border-left: 3px solid var(--gold);
        }

        .nav-item svg {
            width: 22px;
            height: 22px;
            flex-shrink: 0;
            color: var(--gold);
        }

        .nav-item span {
            font-size: 13px;
            font-weight: 500;
            letter-spacing: 0.5px;
        }

        .main-content {
            flex: 1;
            padding: 40px;
            display: flex;
            flex-direction: column;
            justify-content: center; 
            align-items: center;     
            position: relative;
        }

        .hero {
            text-align: center;      
            max-width: 740px;
            padding: 60px 50px;
            
            background: rgba(11, 23, 44, 0.85);
            backdrop-filter: blur(20px);
            
            border: 1px solid rgba(201, 168, 76, 0.4);
            border-radius: var(--radius);
            
            box-shadow: 
                0 0 30px rgba(201, 168, 76, 0.15), 
                0 0 60px rgba(201, 168, 76, 0.08),
                inset 0 0 20px rgba(201, 168, 76, 0.05);
                
            animation: fadeInGlow 1s ease-out forwards;
        }

        @keyframes fadeInGlow {
            from { 
                opacity: 0; 
                transform: translateY(20px);
                box-shadow: 0 0 10px rgba(201, 168, 76, 0);
            }
            to { 
                opacity: 1; 
                transform: translateY(0);
                box-shadow: 
                    0 0 35px rgba(201, 168, 76, 0.2), 
                    0 0 70px rgba(201, 168, 76, 0.1),
                    inset 0 0 20px rgba(201, 168, 76, 0.05);
            }
        }

        .hero-label {
            font-size: 12px;
            letter-spacing: 5px;
            text-transform: uppercase;
            color: var(--gold-light);
            font-weight: 600;
            margin-bottom: 22px;
            display: inline-block;
            text-shadow: 0 0 8px rgba(232, 201, 122, 0.4);
        }

        .hero h1 {
            font-family: 'Playfair Display', serif;
            font-size: 48px; 
            font-weight: 700;
            color: var(--text-main);
            line-height: 1.25;
            margin-bottom: 22px;
        }

        .hero h1 span { 
            background: linear-gradient(135deg, #ffeebb 0%, var(--gold) 50%, var(--gold-dim) 100%);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            filter: drop-shadow(0 2px 8px rgba(201,168,76,0.3));
        }

        .hero p {
            color: var(--text-muted);
            font-size: 17px;
            font-weight: 300;
            line-height: 1.8;
            max-width: 620px;
            margin: 0 auto;
        }

        .btn-sair {
            background: transparent;
            border: 1px solid var(--border-hover);
            color: var(--gold);
            padding: 8px 18px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 500;
            font-family: 'DM Sans', sans-serif;
            text-decoration: none;
            letter-spacing: 0.5px;
            transition: background 0.2s, border-color 0.2s;
            display: flex;
            align-items: center;
            gap: 7px;
            cursor: pointer;
        }

        .btn-sair:hover {
            background: rgba(201,168,76,0.1);
            border-color: var(--gold);
        }

        footer {
            position: absolute;
            bottom: 20px;
            text-align: center;
            font-size: 12px;
            color: var(--text-muted);
            letter-spacing: 0.5px;
            width: 100%;
        }
    </style>
</head>

<body>
    <header class="topbar">
        <div class="logo">
            <span class="logo-dot"></span>
            Marketplace
        </div>

        <a href="login.php" class="btn-sair">
            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
            Sair
        </a>
    </header>

    <div class="app-container">
        <aside class="sidebar" id="sidebar">
            <button class="toggle-btn" id="toggleSidebar" title="Recolher/Expandir menu">
                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <line x1="3" y1="12" x2="21" y2="12"></line>
                    <line x1="3" y1="6" x2="21" y2="6"></line>
                    <line x1="3" y1="18" x2="21" y2="18"></line>
                </svg>
            </button>

            <a href="cadastro_produto.php" class="nav-item" title="Cadastrar Produtos">
                <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <rect x="3" y="3" width="18" height="18" rx="2"/>
                    <line x1="12" y1="8" x2="12" y2="16"/>
                    <line x1="8" y1="12" x2="16" y2="12"/>
                </svg>
                <span>CADASTRAR PRODUTOS</span>
            </a>

            <a href="buscar_produto.php" class="nav-item" title="Buscar Produtos">
                <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <circle cx="11" cy="11" r="7"/>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                </svg>
                <span>BUSCAR PRODUTOS</span>
            </a>

            <a href="cadastro_usuario.php" class="nav-item" title="Cadastrar Novo Usuário">
                <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path d="M21 16V8a2 2 0 0 0-1-1.73L13 2.27a2 2 0 0 0-2 0L4 6.27A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/>
                </svg>
                <span>CADASTRAR USUÁRIO</span>
            </a>
        </aside>

        <main class="main-content">
            <section class="hero">
                <p class="hero-label">Painel de Controle</p>
                <h1>
                    <?php if(isset($_SESSION['usuario'])): ?>
                        Olá, <span><?= htmlspecialchars($_SESSION['usuario']) ?></span>
                    <?php else: ?>
                        Bem-vindo ao <span>Marketplace</span>
                    <?php endif; ?>
                </h1>
                <p>Gerencie seus produtos, cadastros e pesquisas em um só lugar de forma inteligente. Utilize a barra de navegação no menu lateral esquerdo para acessar todas as ferramentas disponíveis no sistema.</p>
            </section>

            <footer>
                &copy; <?= date('Y') ?> Marketplace &nbsp;
            </footer>
        </main>
    </div>

    <script>
        const sidebar = document.getElementById('sidebar');
        const toggleBtn = document.getElementById('toggleSidebar');

        toggleBtn.addEventListener('click', () => {
            sidebar.classList.toggle('collapsed');
        });
    </script>
</body>
</html>