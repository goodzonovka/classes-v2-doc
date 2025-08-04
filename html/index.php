<?php
$title = 'Framework Classes-v2';

ob_start();
?>

<h2 id="get-started" class="mc-title pb-2.5 text-5xl leading-1.35 border-b-1 border-solid border-gray-200" style="color: #afaffc">Framework Classes-v2</h2>

<div class="mc-sections">

    <div class="mc-section">
        <h2 id="framework" class="mgt-5 pt-6 mgb-7 text-3xl2">Введение</h2>

        <p class="py-4 px-6 rounded-2 text-base" style="background-color: #1e293b">
            Ui-kit включает в себя CSS фреймворк <span class="font-semibold" style="color: #afaffc">"Classes-v2"</span>,<br>
            который содержит такие классы как <span class="font-semibold" style="color: #afaffc">flex, grid, pt-4, text-center, rotate-90</span> и тд.<br>
            Псевдоклассы: <span class="font-semibold" style="color: #afaffc">:hover, :focus</span><br>
            Псевдоэлементы: <span class="font-semibold" style="color: #afaffc">:before, :after</span><br>
            Адаптивные модификаторы: <span class="font-semibold" style="color: #afaffc">xs, sm, md, lg, xl</span> и тд.
        </p>


        <div class="mgt-8 relative">
            <div class="editor editor-readonly-js rounded-lg" data-lang="html" data-theme="tomorrow_night_blue" style="height: 510px">
<div class="flex items-center justify-center flex-wrap md:flex-col lg:items-start">
    <div class="flex-1 text-xs leading-1.5 font-medium">
        Lorem ipsum dolor sit amet.
    </div>
    <div class="flex-1 text-base leading-normal font-semibold">
        Lorem ipsum dolor sit amet.
    </div>
    <div class="flex-1 text-lg leading-loose font-bold">
        Lorem ipsum dolor sit amet.
    </div>
</div>

<div class="grid grid-cols-2 gap-x-3 gap-y-4 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-6">
    <div class="text-white bg-blue-600 border border-light-green-500 rounded-xl transition hover:bg-blue-650">
        Lorem ipsum dolor sit amet.
    </div>

    <div class="text-white bg-blue-600 border border-light-green-500 rounded-xl transition hover:bg-blue-650">
        Lorem ipsum dolor sit amet.
    </div>

    <div class="text-white bg-blue-600 border border-light-green-500 rounded-xl transition hover:bg-blue-650">
        Lorem ipsum dolor sit amet.
    </div>
</div>
            </div>

            <button
                    class="copy-btn min-w-12 h-12 flex items-center justify-center gap-x-2 absolute right-4 top-1 rounded-lg text-white hover:text-blue-600">
                <svg width="32" height="32" class="icon-copy">
                    <use xlink:href="/assets/sprite.svg#copy"></use>
                </svg>
                <svg width="32" height="32" class="icon-check-circle hidden text-blue-600">
                    <use xlink:href="/assets/sprite.svg#check-circle"></use>
                </svg>
            </button>
        </div>
    </div>


    <div class="mc-section">

        <h2 id="how-work" class="mgt-5 pt-6 mgb-7 text-3xl2">Как работает фреймворк</h2>


        <div class="py-4 px-6 rounded-2" style="background-color: #1e293b">
            <p class="text-base">
                Фреймворк сканирует <span class="font-semibold" style="color: #afaffc">html, php, phtml, js</span> файлы на наличие зарезервированных классов.
            </p>
            <p class="text-base">По умолчанию, сканирование идет в директории <span class="font-semibold" style="color: #afaffc">page-layouts</span>.</p>

            <p>Фреймворк находится по пути <span class="font-semibold" style="color: #afaffc">src/build/classes-v2.</span></p>

            <p class="text-base">
                Скрипт генерирует стили в <span class="font-semibold" style="color: #afaffc">src/ui-kit/classes-v2.css</span>
                и подключается в <span class="font-semibold" style="color: #afaffc">ui-kit/scss/main.scss</span>.
            </p>
        </div>

    </div>

    <div class="mc-section">

        <h2 id="use" class="mgt-5 pt-6 mgb-7 text-3xl2">Как использовать фреймворк</h2>

        <div class="inline-block py-4 px-6 rounded-2" style="background-color: #1e293b">
            1. Подключите <span class="font-semibold" style="color: #afaffc">ui-kit.css</span>:
        </div>

        <div class="relative mgt-4">
            <div class="editor editor-readonly-js rounded-lg" data-lang="html" data-theme="tomorrow_night_blue" style="height:53px">
<?php echo htmlspecialchars('
<link rel="stylesheet" href="https://tradersunion.com/assets/dist/css/ui-kit.css">
'); ?>
            </div>
        </div>

        <div class="mgt-8 py-4 px-6 rounded-2" style="background-color: #1e293b">
            2. Запустите в терминале команду <span class="font-semibold" style="color: #afaffc">npm build watch:css</span> для сканирования классов.
        </div>

        <div class="mgt-8 py-4 px-6 rounded-2" style="background-color: #1e293b">
            3. Параллельно, запустите в терминале <span class="font-semibold" style="color: #afaffc">npm run dev</span> для сборки ui-kit и classes-v2.css
        </div>
    </div>

    <div class="mc-section">

        <h2 id="other-path" class="mgt-5 pt-6 mgb-7 text-3xl2">Указать свою папку для сканирования</h2>

        <div class="mgt-6 py-4 px-6 rounded-2" style="background-color: #1e293b">
            <p class="text-base">Вы можете указать свой путь к файлам для сканирования классов,<br> для этого нужно модифицировать 2 файла
                - <span class="font-semibold" style="color: #afaffc">build-css.js</span> и <span class="font-semibold" style="color: #afaffc">watch-css.js</span>
                по пути <span class="font-semibold">src/build/classes-v2/</span></p>
        </div>

        <p class="mgt-6 mgb-3 text-xl font-bold" style="color: #afaffc">build-css.js:</p>

        <div class="relative">
            <div class="editor editor-readonly-js rounded-lg" data-lang="javascript" data-theme="tomorrow_night_blue" style="height:110px">
const scanPaths = [
    path.resolve(__dirname, '../../../page-layouts'),
    path.resolve(__dirname, '../../../new-path'), // Новый путь к директории
];
            </div>
        </div>

        <p class="mgt-6 mgb-3 text-xl font-bold" style="color: #afaffc">watch-css.js:</p>

        <div class="relative">
            <div class="editor editor-readonly-js rounded-lg" data-lang="javascript" data-theme="tomorrow_night_blue" style="height:228px">
const watchPaths = [
    '../page-layouts/**/*.html',
    '../page-layouts/**/*.php',
    '../page-layouts/**/*.js',

    /* Новый путь к файлам */
    '../new-path/**/*.html',
    '../new-path/**/*.php',
    '../new-path/**/*.js',
];
            </div>
        </div>

        <div class="mgt-8 p-4 pl-6 border-2 border-red-600 rounded-2" style="background-color: #1e293b">
            <p class="flex items-center gap-x-3 text-base">
                <b>
                    Не стоит указывать пути на коренные папки, которые содержат большое количество файлов для сканировая!<br>
                    В таком случае скрипт может долго отрабатывать.
                </b>
            </p>
        </div>
    </div>

    <div class="mc-section">

        <h2 id="additional-features" class="mgt-5 pt-6 mgb-7 text-3xl2">Дополнительные возможности</h2>

        <div class="py-4 px-6 rounded-2" style="background-color: #1e293b">
            <p class="text-base">
                Фреймворк генерирует переменные цветов в <b>:root</b> из объекта <b>COLORS</b>, по пути <b>classes-v2/utils/constants.js</b>.
            </p>
        </div>

        <div class="relative mgt-8">
            <div class="editor editor-readonly-js rounded-lg" data-lang="javascript" data-theme="tomorrow_night_blue" style="height:400px">
const COLORS = {
    blue: {
        50: '#eff6ff',
        100: '#dbeafe',
        200: '#bfdbfe',
        300: '#93c5fd',
        400: '#60a5fa',
        500: '#3b82f6',
        600: '#2C64EB',
        700: '#1d4ed8',
        750: '#2452BE',
        800: '#1e40af',
        900: '#1e3a8a',
        950: '#002C90',
    },
    gray: {
        50: '#F9F9F9',
        75: '#F8F8F8',
        100: '#f3f4f6',
        125: '#E9E9E9',
        150: '#F0F1F2',
        175: '#F3F7F2',
        200: '#E1E1E1',
        220: '#CAC6C4',
        250: '#C2C2C2',
        300: '#BCBCBC',
        400: '#9ca3af',
        500: '#6b7280',
        600: '#4b5563',
        650: '#4F4F4F',
        700: '#404040',
        800: '#212529',
        900: '#111827',
    },
    red: {
        50: '#fef2f2',
        100: '#fee2e2',
        200: '#fecaca',
        300: '#fca5a5',
        400: '#f87171',
        450: '#FF5757',
        500: '#CC5249',
        600: '#dc2626',
        700: '#b91c1c',
        800: '#991b1b',
        900: '#7f1d1d',
    },
    green: {
        50: '#f0fdf4',
        100: '#dcfce7',
        200: '#bbf7d0',
        300: '#86efac',
        400: '#4ade80',
        500: '#22c55e',
        600: '#16a34a',
        700: '#15803d',
        800: '#166534',
        900: '#14532d',
    },
    ["light-green"]: {
        50: '#f1f8e8',
        100: '#EAF4DD',
        200: '#DAEBD8',
        400: '#71B219',
        500: '#539100',
    },
    yellow: {
        25: '#FFF8E1',
        50: '#fffbeb',
        100: '#fef3c7',
        200: '#fde68a',
        300: '#fcd34d',
        400: '#FAC71E',
        500: '#EBAF09',
        600: '#d97706',
        700: '#b45309',
        800: '#92400e',
        900: '#78350f',
    },
    "other": {
        "white": '#fff',
        "black": '#000',
        "gold": '#FAC71E',
        "silver": '#C0C8D0',
        "bronze": '#FCA16E',
    }
};
            </div>
        </div>

        <div class="mgt-8 mgb-6 py-4 px-6 rounded-2" style="background-color: #1e293b">
            <p class="text-base">Вы можете использовать переменные цветов в своих стилях, например:</p>
        </div>

        <div class="relative mgt-8">
            <div class="editor editor-readonly-js rounded-lg" data-lang="css" data-theme="tomorrow_night_blue" style="height:115px">
.text {
    color: var(--red-500);
    background-color: var(--blue-600);
}
            </div>
        </div>

        <div class="mgt-8 mgb-6 py-4 px-6 rounded-2" style="background-color: #1e293b">
            <p class="text-base">Либо использовать цвета из объекта colors в классах. Фреймворк генерирует классы цветов на основе объекта.</p>
        </div>

        <div class="relative mgt-8">
            <div class="editor editor-readonly-js rounded-lg" data-lang="html" data-theme="tomorrow_night_blue" style="height:130px">
<div class="text-blue-400 bg-red-500 border border-red-700"></div>

<div class="text-blue-600 bg-gray-400 border border-light-green-400"></div>

<div class="text-gold bg-silver border border-black"></div>
            </div>
        </div>

        <div class="mgt-8 mgb-6 py-4 px-6 rounded-2 text-base" style="background-color: #1e293b">
            Если нужно добавить новый цвет или оттенок цвета для использования в классах или как переменную в .scss стилях,
            достаточно изменить объект.
        </div>
    </div>

</div>

    <style>
        .mc-container {
            width: 1518px;
        }
    </style>

<?php
$content = ob_get_clean();

// Подключаем layout
include './parts/layout.php';

