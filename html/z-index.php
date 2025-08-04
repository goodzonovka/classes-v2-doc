<?php
$title = 'Z-Index';

ob_start();
?>

    <h2 id="z-index" class="mc-title pb-2.5 text-5xl leading-1.35 border-b-1 border-solid border-gray-800"
        style="color: #afaffc">Z-Index</h2>

    <div class="mc-sections">

        <section class="mc-section">
            <h2 id="quick-reference" class="invisible h-0 whitespace-nowrap">Краткая справка</h2>

            <p class="inline-block mgt-6 py-4 px-6 rounded-2 text-base" style="background-color: #1e293b">
                Утилиты для управления порядком наложения элементов (стековым порядком).
            </p>

            <div class="max-h-98 mgt-10 overflow-y-auto pr-2">
                <table class="w-full text-left text-sm leading-1.7 border-collapse"
                       style="color: rgb(56 189 248);border-collapse: collapse;">
                    <thead>
                    <tr>
                        <th class="sticky z-10 top-0 leading-1.5 font-semibold" style="background-color: #081325;color:rgb(203 213 225)">
                            <div class="py-2 pr-2 border-b border-gray-800">Класс</div>
                        </th>
                        <th class="sticky z-10 top-0 leading-1.5 font-semibold" style="background-color: #081325;color:rgb(203 213 225)">
                            <div class="py-2 pl-2 border-b border-gray-800">Характеристики</div>
                        </th>
                    </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap">z-0</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre">z-index: 0;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">z-10</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">z-index: 10;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">z-20</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">z-index: 20;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">z-30</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">z-index: 30;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">z-40</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">z-index: 40;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">z-50</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">z-index: 50;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">z-auto</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">z-index: auto;</td>
                        </tr>
                    </tbody>
                </table>
                <div class="sticky bottom-0 h-px -mgt-px bg-gray-800"></div>
            </div>
        </section>

        <section class="mc-section">
            <h2 id="setting" class="mgt-5 pt-6 mgb-7 text-2xl">Установка z-index</h2>

            <p class="inline-block py-4 px-6 rounded-2 text-base" style="background-color: #1e293b">
                Используйте утилиты <span class="font-medium" style="color: #afaffc">z-*</span>, чтобы управлять порядком
                наложения (трёхмерным позиционированием) элемента, независимо от порядка его отображения в разметке.
            </p>

            <div class="mgt-8 p-8 bg-gray-900 border border-gray-800 rounded-xl">
                <div class="flex justify-center -space-x-3 font-mono text-sm font-bold leading-1.8">
                    <div class="w-16 h-16 border-2 border-gray-800 rounded-full flex items-center justify-center bg-red-400 z-40">05</div>
                    <div class="w-16 h-16 border-2 border-gray-800 rounded-full flex items-center justify-center bg-red-400 z-30">04</div>
                    <div class="w-16 h-16 border-2 border-gray-800 rounded-full flex items-center justify-center bg-red-400 z-20">03</div>
                    <div class="w-16 h-16 border-2 border-gray-800 rounded-full flex items-center justify-center bg-red-400 z-10">02</div>
                    <div class="w-16 h-16 border-2 border-gray-800 rounded-full flex items-center justify-center bg-red-400 z-0">01</div>
                </div>
            </div>

            <div class="relative mgt-4">
                <div class="editor editor-readonly-js rounded-lg" data-lang="html" data-theme="tomorrow_night_blue" style="height:130px">
<div class="z-40 ...">05</div>
<div class="z-30 ...">04</div>
<div class="z-20 ...">03</div>
<div class="z-10 ...">02</div>
<div class="z-0 ...">01</div>
                </div>
            </div>
        </section>

        <section class="mc-section">
            <h2 id="using-negative-values" class="mgt-5 pt-6 mgb-7 text-2xl">Использование отрицательных значений</h2>

            <p class="inline-block py-4 px-6 rounded-2 text-base" style="background-color: #1e293b">
                Чтобы задать отрицательное значение z-index, добавьте перед именем класса дефис (-),
                чтобы преобразовать его в отрицательное значение.
            </p>

            <div class="relative mgt-4">
                <div class="editor editor-readonly-js rounded-lg" data-lang="html" data-theme="tomorrow_night_blue" style="height:91px">
<div class="-z-50">
    <!-- ... -->
</div>
                </div>
            </div>
        </section>

        <section class="mc-section">
            <h2 id="hover-focus-and-other-states" class="mgt-5 pt-6 mgb-7 text-2xl">Наведение, фокус и другие состояния</h2>

            <p class="inline-block py-4 px-6 rounded-2 text-base" style="background-color: #1e293b">
                Classes-v2 позволяет вам условно применять классы утилит в разных состояниях с помощью модификаторов.
                Например, используйте <span class="font-medium" style="color: #afaffc">hover:z-50</span> для применения <span class="font-medium" style="color: #afaffc">z-50</span> утилиты только при наведении.
            </p>

            <div class="relative mgt-4">
                <div class="editor editor-readonly-js rounded-lg" data-lang="html" data-theme="tomorrow_night_blue" style="height:95px">
<div class="z-0 hover:z-50">
    <!-- ... -->
</div>
                </div>
            </div>
        </section>

        <section class="mc-section">
            <h2 id="media-queries" class="mgt-5 pt-6 mgb-7 text-2xl">Модификаторы медиа-запросов</h2>

            <p class="inline-block py-4 px-6 rounded-2 text-base" style="background-color: #1e293b">
                Вы также можете использовать модификаторы медиа-запросов. Например, используйте <span class="font-medium" style="color: #afaffc">md:z-50</span>, чтобы
                применить <span class="font-medium" style="color: #afaffc">z-50</span> утилиту только на экранах среднего размера и выше.
            </p>

            <div class="relative mgt-4">
                <div class="editor editor-readonly-js rounded-lg" data-lang="html" data-theme="tomorrow_night_blue" style="height:95px">
<div class="z-0 md:z-50">
    <!-- ... -->
</div>
                </div>
            </div>
        </section>

        <section class="mc-section">
            <h2 id="arbitraty-values" class="mgt-5 pt-6 mgb-7 text-2xl">Произвольные значения</h2>

            <p class="inline-block py-4 px-6 rounded-2 text-base" style="background-color: #1e293b">
                Вы можете указать любое произвольное значение:
            </p>

            <div class="relative mgt-4">
                <div class="editor editor-readonly-js rounded-lg" data-lang="html" data-theme="tomorrow_night_blue" style="height:132px">
<div class="-z-100 z-100"></div>

<div class="-z-200 z-200"></div>

<div class="-z-9999 z-9999"></div>
                </div>
            </div>
        </section>

        <section class="mc-section">
            <h2 id="important" class="mgt-5 pt-6 mgb-7 text-2xl">Задание !important</h2>

            <p class="inline-block py-4 px-6 rounded-2 text-base" style="background-color: #1e293b">
                Вы можете повысить приоритет свойства, задав '!' перед классом:
            </p>

            <div class="relative mgt-4">
                <div class="editor editor-readonly-js rounded-lg" data-lang="html" data-theme="tomorrow_night_blue" style="height:92px">
<div class="!z-10 md:z-9999">
    <!-- ... -->
</div>
                </div>
            </div>
        </section>
    </div>

<?php
$content = ob_get_clean();

// Подключаем layout
include './parts/layout.php';