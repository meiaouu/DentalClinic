<?php
$pageTitle = $pageTitle ?? 'Dentist Panel';
$content = $content ?? '';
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

        html, body {
            margin: 0;
            padding: 0;
            width: 100%;
            overflow-x: hidden;
            font-family: Arial, sans-serif;
            background: #f8fafc;
            color: #0f172a;
        }

        a { text-decoration: none; }

        .dentist-shell {
            min-height: 100vh;
            display: grid;
            grid-template-columns: 248px minmax(0, 1fr);
            width: 100%;
            overflow-x: hidden;
        }

        .dentist-main {
            min-width: 0;
            display: flex;
            flex-direction: column;
            width: 100%;
            overflow-x: hidden;
        }

        .dentist-topbar {
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            padding: 18px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 14px;
            flex-wrap: wrap;
        }

        .dentist-topbar-title {
            margin: 0;
            font-size: 22px;
            font-weight: 800;
            color: #0f172a;
        }

        .dentist-topbar-user {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .dentist-user-pill {
            padding: 10px 14px;
            border-radius: 999px;
            background: #f1f5f9;
            color: #0f172a;
            font-size: 13px;
            font-weight: 700;
        }

        .dentist-logout-btn {
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #334155;
            border-radius: 10px;
            padding: 10px 14px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
        }

        .dentist-body {
            padding: 24px;
            min-width: 0;
            width: 100%;
            overflow-x: hidden;
        }

        @media (max-width: 1024px) {
            .dentist-shell {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="dentist-shell">
        <?php require __DIR__ . '/../partials/sidebar.php'; ?>

        <main class="dentist-main">
            <?php require __DIR__ . '/../partials/topbar.php'; ?>

            <div class="dentist-body">
                <?= $content ?>
            </div>
        </main>
    </div>
</body>
</html>