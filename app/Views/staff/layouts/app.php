<?php
$pageTitle = $pageTitle ?? 'Staff Panel';
$staffContent = $staffContent ?? '';
$authUser = $authUser ?? (\App\Core\Auth::user() ?? null);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars((string) $pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f8fafc;
            color: #0f172a;
        }

        a { text-decoration: none; }

        .staff-shell {
            min-height: 100vh;
            display: grid;
            grid-template-columns: 280px 1fr;
        }

        .staff-sidebar {
            background: #0f172a;
            color: #ffffff;
            padding: 22px 18px;
            border-right: 1px solid rgba(255,255,255,0.06);
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
        }

        .staff-main {
            min-width: 0;
            display: flex;
            flex-direction: column;
        }

        .staff-topbar {
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            padding: 18px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 14px;
            flex-wrap: wrap;
        }

        .staff-topbar-title {
            margin: 0;
            font-size: 22px;
            font-weight: 800;
            color: #0f172a;
        }

        .staff-topbar-copy {
            margin: 4px 0 0;
            color: #64748b;
            font-size: 13px;
        }

        .staff-topbar-user {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .staff-user-pill {
            padding: 10px 14px;
            border-radius: 999px;
            background: #f1f5f9;
            color: #0f172a;
            font-size: 13px;
            font-weight: 700;
        }

        .staff-logout-btn {
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #334155;
            border-radius: 10px;
            padding: 10px 14px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
        }

        .staff-body {
            padding: 24px;
        }

        .staff-brand {
            padding-bottom: 18px;
            margin-bottom: 18px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }

        .staff-brand-badge {
            display: inline-block;
            margin-bottom: 10px;
            padding: 6px 10px;
            border-radius: 999px;
            background: rgba(20,184,166,0.16);
            color: #99f6e4;
            font-size: 12px;
            font-weight: 700;
        }

        .staff-brand-title {
            margin: 0;
            font-size: 22px;
            font-weight: 800;
            color: #ffffff;
        }

        .staff-brand-copy {
            margin: 8px 0 0;
            color: #94a3b8;
            font-size: 13px;
            line-height: 1.6;
        }

        .staff-nav-group {
            display: grid;
            gap: 8px;
            margin-bottom: 20px;
        }

        .staff-nav-label {
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: #64748b;
            margin-bottom: 6px;
            padding: 0 8px;
        }

        .staff-nav-link {
            display: block;
            padding: 12px 14px;
            border-radius: 12px;
            color: #e2e8f0;
            font-size: 14px;
            font-weight: 700;
            transition: 0.16s ease;
        }

        .staff-nav-link:hover,
        .staff-nav-link.active {
            background: rgba(20,184,166,0.14);
            color: #ffffff;
        }

        @media (max-width: 1024px) {
            .staff-shell {
                grid-template-columns: 1fr;
            }

            .staff-sidebar {
                position: relative;
                height: auto;
            }
        }
    </style>
</head>
<body>
    <div class="staff-shell">
        <aside class="staff-sidebar">
            <?php require __DIR__ . '/../partials/sidebar.php'; ?>
        </aside>

        <main class="staff-main">
            <?php require __DIR__ . '/../partials/topbar.php'; ?>

            <div class="staff-body">
                <?= $staffContent ?>
            </div>
        </main>
    </div>
</body>
</html>