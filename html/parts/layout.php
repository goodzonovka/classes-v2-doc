<!doctype html>
<html lang="en" class="en" data-country="UA">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1,maximum-scale=5">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title><?php echo isset($title) ? $title : "Redesign"; ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@400..700&display=swap" rel="stylesheet">

    <!--<link href="/css/google-fonts-ui-kit.css" rel="stylesheet">
    <link href="/assets/dist/css/main-critical.inner.css?v5" rel="stylesheet preload" as="style" id="critical-css">
    <link href="/assets/dist/css/main.css?v2" rel="stylesheet" type="text/css">
    <link href="/assets/dist/css/articles-v2.css" media="screen" rel="stylesheet" type="text/css">
    <link href="/assets/dist/css/ui-kit.css" media="screen" rel="stylesheet" type="text/css">-->
    <link rel="stylesheet" href="../../css/google-fonts.css">
    <link rel="stylesheet" href="../../css/main.css">
    <link rel="stylesheet" href="../../css/main-components.css">
    <link rel="stylesheet" href="../../css/classes-v2.css">
    <style>
        /* Общая ширина/высота скроллбара */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }

        /* Полоса (внешняя область, по которой ездит ползунок) */
        ::-webkit-scrollbar-track {
            background: #223750;
            border-radius: 8px;
        }

        /* Ползунок */
        ::-webkit-scrollbar-thumb {
            background: #404D62;
            border-radius: 8px;
        }

        /* Удаление стрелок (если они есть) */
        ::-webkit-scrollbar-button {
            display: none;
        }

        .mc-container {
            width: 1338px;
        }

        .mc-title {
            font-family: "Caveat", serif;
        }

        .mc-sidebar-nav a,
        .mc-sidebar-sections a {
            color: #cbd5e1;
        }
        .mc-sidebar-nav a:hover,
        .mc-sidebar-sections a:hover {
            color: #94a3b8;
        }
        .mc-sidebar-nav a.active,
        .mc-sidebar-sections a.active {
            color: #38bdf8;
        }

        .font-mono {
            font-family: Fira Code VF,ui-monospace,SFMono-Regular,Menlo,Monaco,Consolas,Liberation Mono,Courier New,monospace;
        }


        @media (min-width: 1200px) {
            .mc-sidebar-nav,
            .mc-sidebar-sections {
                width: 233px;
            }
            .mc-sidebar-sections {
                margin-left: 20px;
            }
        }
    </style>
</head>

<body class="is-unauthorized mc-page-wrapper">


<div class="page">
    <div class="text-white" style="background-color: #081325">
        <div class="mc-container max-w-full min-h-screen mgx-auto px-5 pt-10 pb-30">
            <?php
            include 'sidebar-nav.html'
            ?>
            <?php
            include 'sidebar-page-nav.html'
            ?>
            <main class="mc-content xl:pl-65.75">
                <?php echo isset($content) ? $content : ''; ?>
            </main>
        </div>
    </div>
</div>


<script src="https://cdnjs.cloudflare.com/ajax/libs/ace/1.4.12/ace.js"></script>
<script src="/js/sidebar.js"></script>
<script src="/js/editor.js"></script>
<script src="/js/icons.js"></script>
</body>
</html>
