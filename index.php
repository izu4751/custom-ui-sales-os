<?php
defined('_JEXEC') or die;

// --- ЛОГИКА БАЗЫ ДАННЫХ JOOMLA ---
$db = Joomla\CMS\Factory::getContainer()->get('DatabaseDriver');
$query = $db->getQuery(true);
$query->select('*')
      ->from($db->quoteName('#__sales_main'))
      ->where($db->quoteName('id') . ' = 1');
$db->setQuery($query);
$item = $db->loadObject();

// Если в базе пусто, будет стандартное название
$companyName = $item ? $item->company_name : "ПАО «Газпром Нефть» (ЦО)";
?>
<!DOCTYPE html>
<html lang="ru" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SalesOS: Premium</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            /* === ПАЛИТРА (Light Mode) === */
            --app-bg: #F2F2F7;
            --card-bg: #FFFFFF;
            --sidebar-bg: rgba(255, 255, 255, 0.75);
            --text-primary: #1C1C1E;
            --text-secondary: #8E8E93;
            --text-tertiary: #C7C7CC;
            --input-bg: #E5E5EA;
            --divider: rgba(0, 0, 0, 0.08);
            --accent: #007AFF;
            --success: #34C759;
            --warning: #FF9500;
            --danger: #FF3B30;
            --purple: #AF52DE;
            --shadow-card: 0 4px 12px rgba(0, 0, 0, 0.03), 0 1px 2px rgba(0,0,0,0.02);
            --glass: blur(25px) saturate(180%);
            --radius-lg: 16px;
            --font-ui: -apple-system, BlinkMacSystemFont, 'Inter', sans-serif;
            --font-mono: 'JetBrains Mono', monospace;
        }

        [data-theme="dark"] {
            --app-bg: #000000;
            --card-bg: #1C1C1E;
            --sidebar-bg: rgba(28, 28, 30, 0.75);
            --text-primary: #FFFFFF;
            --text-secondary: #98989D;
            --text-tertiary: #48484A;
            --input-bg: #2C2C2E;
            --divider: rgba(255, 255, 255, 0.1);
            --accent: #0A84FF;
            --shadow-card: 0 4px 12px rgba(0, 0, 0, 0.3);
        }

        * { box-sizing: border-box; outline: none; transition: background 0.2s ease, color 0.1s; }
        
        body {
            margin: 0; padding: 0;
            background-color: var(--app-bg);
            color: var(--text-primary);
            font-family: var(--font-ui);
            font-size: 13px;
            height: 100vh;
            overflow: hidden;
            display: flex; flex-direction: column;
        }

        .navbar {
            height: 54px; flex-shrink: 0;
            background: var(--sidebar-bg);
            backdrop-filter: var(--glass); -webkit-backdrop-filter: var(--glass);
            border-bottom: 1px solid var(--divider);
            display: flex; align-items: center; justify-content: space-between;
            padding: 0 24px; z-index: 100;
        }
        
        .nav-left { display: flex; align-items: center; gap: 16px; }
        .brand-logo {
            font-weight: 700; font-size: 15px; letter-spacing: -0.01em; 
            display: flex; align-items: center; gap: 8px; color: var(--text-primary);
        }
        .brand-icon {
            width: 28px; height: 28px; background: linear-gradient(135deg, var(--accent), #5856D6);
            color: white; border-radius: 8px; display: flex; align-items: center; justify-content: center;
            font-size: 14px; box-shadow: 0 2px 8px rgba(0,122,255,0.25);
        }

        .nav-btn {
            background: rgba(118, 118, 128, 0.12); border: none; padding: 6px 14px; border-radius: 8px;
            font-size: 12px; font-weight: 600; color: var(--text-primary); cursor: pointer;
            display: flex; align-items: center; gap: 8px;
        }

        .theme-btn {
            width: 32px; height: 32px; border-radius: 50%; border: 1px solid var(--divider);
            background: transparent; color: var(--text-secondary); cursor: pointer;
            display: flex; align-items: center; justify-content: center;
        }

        .grid-container {
            display: grid;
            grid-template-columns: 1fr 360px;
            height: calc(100vh - 54px);
            overflow: hidden;
        }

        .workspace {
            padding: 24px 32px;
            overflow-y: auto;
            display: flex; flex-direction: column; gap: 24px;
            max-width: 1100px; margin: 0 auto; width: 100%;
        }

        .ios-card {
            background: var(--card-bg);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-card);
            position: relative; overflow: hidden;
            border: 1px solid var(--divider);
        }
        
        .card-header {
            padding: 16px 20px; border-bottom: 1px solid var(--divider);
            display: flex; justify-content: space-between; align-items: center;
        }
        .ch-title { font-size: 12px; font-weight: 700; color: var(--text-secondary); text-transform: uppercase; letter-spacing: 0.05em; }
        .card-body { padding: 20px; }

        .hero-card { background: linear-gradient(180deg, var(--card-bg) 0%, var(--app-bg) 100%); }
        .client-title {
            margin: 0; font-size: 26px; font-weight: 700; letter-spacing: -0.03em;
            display: flex; align-items: center; gap: 12px; color: var(--text-primary);
        }
        
        .badge {
            font-size: 11px; padding: 4px 10px; border-radius: 20px; font-weight: 600;
            display: inline-flex; align-items: center; gap: 4px;
        }
        .b-ent { background: rgba(175, 82, 222, 0.1); color: var(--purple); border: 1px solid rgba(175, 82, 222, 0.2); }
        .b-id { font-family: var(--font-mono); color: var(--text-secondary); background: var(--input-bg); }

        .pipeline {
            margin-top: 24px; display: flex; align-items: center;
            background: var(--input-bg); padding: 4px; border-radius: 12px;
            width: fit-content;
        }
        .pp-step {
            padding: 8px 18px; border-radius: 9px; font-size: 12px; font-weight: 600;
            color: var(--text-secondary); display: flex; align-items: center; gap: 6px;
        }
        .pp-step.active {
            background: var(--card-bg); color: var(--text-primary);
            box-shadow: 0 2px 8px rgba(0,0,0,0.08); font-weight: 700;
        }
        .pp-step.done { color: var(--success); }

        .split-cols { display: grid; grid-template-columns: 1fr 1fr; gap: 24px; }

        .ios-table { width: 100%; border-collapse: collapse; }
        .ios-table td { padding: 12px 0; border-bottom: 1px solid var(--divider); vertical-align: middle; }
        
        .user-avatar {
            width: 36px; height: 36px; background: linear-gradient(135deg, #E9E9EB, #D1D1D6);
            border-radius: 50%; display: flex; align-items: center; justify-content: center;
            font-weight: 600; font-size: 13px; color: #636366;
        }
        
        .ios-input {
            width: 100%; padding: 10px 12px; border-radius: 10px; border: none;
            background: var(--input-bg); color: var(--text-primary);
            font-size: 13px; font-family: var(--font-mono);
        }
        .q-high { color: var(--success); background: rgba(52, 199, 89, 0.1); }
        
        .btn-round {
            width: 36px; height: 36px; border-radius: 50%; border: none;
            background: rgba(0,122,255,0.1); color: var(--accent);
            cursor: pointer; display: flex; align-items: center; justify-content: center;
        }

        .lock-container { position: relative; min-height: 160px; }
        .frosted-overlay {
            position: absolute; inset: 0;
            background: rgba(255, 255, 255, 0.4); 
            backdrop-filter: blur(15px); -webkit-backdrop-filter: blur(15px);
            z-index: 10; display: flex; align-items: center; justify-content: center;
            border-radius: var(--radius-lg); transition: opacity 0.4s;
        }
        [data-theme="dark"] .frosted-overlay { background: rgba(30, 30, 30, 0.5); }

        .unlock-pill {
            background: var(--card-bg); padding: 12px 28px; border-radius: 100px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.15); border: 1px solid var(--divider);
            font-weight: 600; color: var(--text-primary); cursor: pointer;
            display: flex; align-items: center; gap: 10px;
        }

        .history-container { max-height: 400px; overflow-y: auto; padding-left: 10px; }
        .history-container::-webkit-scrollbar { width: 5px; }
        .history-container::-webkit-scrollbar-thumb { background: var(--text-tertiary); border-radius: 10px; }

        .history-feed { position: relative; padding-left: 20px; }
        .history-feed::before {
            content: ''; position: absolute; left: 0; top: 10px; bottom: 10px; width: 2px; background: var(--divider);
        }
        .h-item { position: relative; margin-bottom: 24px; padding-left: 20px; }
        .h-dot {
            position: absolute; left: -24px; top: 0; width: 10px; height: 10px;
            background: var(--card-bg); border: 2px solid var(--text-secondary); border-radius: 50%;
            z-index: 2;
        }
        .h-item.achievement .h-dot { border-color: var(--accent); background: var(--accent); }
        
        .h-card {
            background: var(--card-bg); border: 1px solid var(--divider); border-radius: 0 12px 12px 12px;
            padding: 12px 16px; box-shadow: var(--shadow-card);
        }

        .control-panel {
            background: var(--sidebar-bg); border-left: 1px solid var(--divider);
            backdrop-filter: blur(30px); padding: 24px; display: flex; flex-direction: column; gap: 32px;
            overflow-y: auto;
        }

        .btn-primary {
            width: 100%; padding: 14px; border-radius: 12px; border: none;
            background: var(--text-primary); color: var(--card-bg);
            font-size: 13px; font-weight: 600; cursor: pointer;
        }

        .overlay {
            position: fixed; inset: 0; background: var(--app-bg); z-index: 200;
            display: none; flex-direction: column; opacity: 0; transition: opacity 0.3s;
        }
        .overlay.open { opacity: 1; }
        .dir-table { width: 100%; border-collapse: separate; border-spacing: 0 8px; max-width: 1200px; margin: 0 auto; }
        .dir-table td { background: var(--card-bg); padding: 16px 20px; border-top: 1px solid var(--divider); border-bottom: 1px solid var(--divider); }
    </style>
</head>
<body>

    <div class="navbar">
        <div class="nav-left">
            <div class="brand-logo">
                <div class="brand-icon"><i class="fa-solid fa-layer-group"></i></div>
                SalesOS
            </div>
            <button class="nav-btn" onclick="toggleDirectory(true)">
                <i class="fa-solid fa-folder-tree"></i> Справочник (100)
            </button>
        </div>
        <div class="nav-left">
            <button class="theme-btn" onclick="toggleTheme()"><i class="fa-solid fa-moon"></i></button>
            <div style="display:flex; align-items:center; gap:8px;">
                <div style="width:32px; height:32px; background:var(--input-bg); border-radius:50%; display:flex; align-items:center; justify-content:center;">AK</div>
            </div>
        </div>
    </div>

    <div class="grid-container">
        <div class="workspace">
            <div class="ios-card hero-card">
                <div class="card-body">
                    <div class="client-title">
                        <?php echo $companyName; ?>
                        <span class="badge b-ent">Enterprise</span>
                        <span class="badge b-id">ID: 8492</span>
                    </div>
                    <div class="pipeline">
                        <div class="pp-step done">Касание</div>
                        <div class="pp-step done">Интерес</div>
                        <div class="pp-step active">Демонстрация</div>
                        <div class="pp-step">Договор</div>
                    </div>
                </div>
            </div>

            <div class="split-cols">
                <div class="ios-card">
                    <div class="card-header"><span class="ch-title">ЛПР</span></div>
                    <div class="card-body">
                        <table class="ios-table">
                            <tr>
                                <td><div class="user-avatar">ВС</div></td>
                                <td><strong>Смирнов В.А.</strong></td>
                                <td><input value="+7 (916) 555-01-01" class="ios-input q-high" readonly></td>
                                <td align="right"><button class="btn-round" onclick="unlock()"><i class="fa-solid fa-phone"></i></button></td>
                            </tr>
                        </table>
                    </div>
                </div>

                <div class="ios-card">
                    <div class="card-header"><span class="ch-title">Звонок</span></div>
                    <div class="lock-container">
                        <div class="frosted-overlay" id="lockLayer">
                            <button class="unlock-pill" onclick="unlock()">Активировать звонок</button>
                        </div>
                        <div class="card-body">
                            <textarea style="width:100%; height:80px; background:var(--input-bg); border:none; border-radius:12px; padding:12px;" placeholder="Итоги..."></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="ios-card">
                <div class="card-header"><span class="ch-title">История</span></div>
                <div class="card-body">
                    <div class="history-container">
                        <div class="history-feed" id="historyFeed"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="control-panel">
            <div class="goal-card">
                <div style="font-weight:700; color:var(--accent);">ЦЕЛЬ ЭТАПА</div>
                <div style="font-size:16px; margin:10px 0;">Провести презентацию</div>
                <button class="btn-primary" id="btnAction" disabled>Завершить Демо</button>
            </div>
        </div>
    </div>

    <div class="overlay" id="dirOverlay">
        <div class="navbar">
            <div class="brand-logo">Справочник</div>
            <button class="nav-btn" onclick="toggleDirectory(false)">Закрыть</button>
        </div>
        <div class="overlay-body" style="padding:40px;">
            <table class="dir-table" id="dirBody"></table>
        </div>
    </div>

<script>
    function toggleTheme() {
        const h = document.documentElement;
        h.setAttribute('data-theme', h.getAttribute('data-theme') === 'dark' ? 'light' : 'dark');
    }

    function toggleDirectory(s) {
        const o = document.getElementById('dirOverlay');
        o.style.display = s ? 'flex' : 'none';
        if(s) { setTimeout(()=>o.classList.add('open'),10); renderDir(); }
    }

    function renderDir() {
        const b = document.getElementById('dirBody');
        if(b.innerHTML) return;
        b.innerHTML = `<tr><td>ID 8492</td><td><strong><?php echo $companyName; ?></strong></td><td>Active</td></tr>`;
    }

    function unlock() {
        document.getElementById('lockLayer').style.opacity = '0';
        document.getElementById('lockLayer').style.pointerEvents = 'none';
        document.getElementById('btnAction').disabled = false;
    }

    const h = document.getElementById('historyFeed');
    h.innerHTML = `<div class="h-item"><div class="h-dot"></div><div class="h-card">Система готова к работе.</div></div>`;
</script>
</body>
</html>
