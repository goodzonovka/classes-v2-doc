<?php
$title = 'Letter Spacing';

ob_start();
?>

    <h2 id="letter-spacing" class="mc-title pb-2.5 text-5xl leading-1.35 border-b-1 border-solid border-gray-800"
        style="color: #afaffc">Letter Spacing</h2>

    <div class="mc-sections">

        <section class="mc-section">
            <h2 id="quick-reference" class="invisible h-0 whitespace-nowrap">Краткая справка</h2>

            <p class="inline-block mgt-6 py-4 px-6 rounded-2 text-base" style="background-color: #1e293b">
                Утилиты для управления трекингом (расстоянием между буквами) элемента.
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
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap">-tracking-0.1</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre">letter-spacing: -0.1em;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">tracking-tighter</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">letter-spacing: -0.05em;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">tracking-tighter</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">letter-spacing: -0.05em;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">tracking-tight</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">letter-spacing: -0.025em;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">tracking-normal</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">letter-spacing: 0em;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">tracking-wide</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">letter-spacing: 0.025em;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">tracking-wider</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">letter-spacing: 0.05em;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">tracking-widest</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">letter-spacing: 0.1em;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">tracking-0.3</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">letter-spacing: 0.3em;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">tracking-0.5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">letter-spacing: 0.5em;</td>
                        </tr>
                    </tbody>
                </table>
                <div class="sticky bottom-0 h-px -mgt-px bg-gray-800"></div>
            </div>
        </section>

        <section class="mc-section">
            <h2 id="setting" class="mgt-5 pt-6 mgb-7 text-2xl">Установка межбуквенного расстояния</h2>

            <p class="inline-block py-4 px-6 rounded-2 text-base" style="background-color: #1e293b">
                Используйте утилиты <span class="font-medium" style="color: #afaffc">tracking-*</span>,
                чтобы управлять расстоянием между буквами элемента.
            </p>

            <div class="mgt-8 p-8 bg-gray-900 border border-gray-800 rounded-xl">
                <div class="flex flex-col gap-8">
                    <div>
                        <span class="font-medium text-sm text-gray-400 font-mono mgb-3">tracking-tight</span>
                        <p class="tracking-tight text-lg font-medium text-gray-200">The quick brown fox jumps over the lazy dog.</p>
                    </div>

                    <div>
                        <span class="font-medium text-sm text-gray-400 font-mono mgb-3">tracking-normal</span>
                        <p class="tracking-normal text-lg font-medium text-gray-200">The quick brown fox jumps over the lazy dog.</p>
                    </div>

                    <div>
                        <span class="font-medium text-sm text-gray-400 font-mono mgb-3">tracking-wide</span>
                        <p class="tracking-wide text-lg font-medium text-gray-200">The quick brown fox jumps over the lazy dog.</p>
                    </div>
                </div>
            </div>

            <div class="relative mgt-4">
                <div class="editor editor-readonly-js rounded-lg" data-lang="html" data-theme="tomorrow_night_blue" style="height:94px">
<p class="tracking-tight ...">The quick brown fox ...</p>
<p class="tracking-normal ...">The quick brown fox ...</p>
<p class="tracking-wide ...">The quick brown fox ...</p>
                </div>
            </div>
        </section>

        <section class="mc-section">
            <h2 id="negative-values" class="mgt-5 pt-6 mgb-7 text-2xl">Использование отрицательных значений</h2>

            <p class="inline-block py-4 px-6 rounded-2 text-base" style="background-color: #1e293b">
                Чтобы задать отрицательное значение межбуквенного интервала (letter-spacing),
                добавьте перед именем класса дефис (-), чтобы преобразовать его в отрицательное значение.
            </p>

            <div class="relative mgt-4">
                <div class="editor editor-readonly-js rounded-lg" data-lang="html" data-theme="tomorrow_night_blue" style="height:54px">
<p class="-tracking-2">The quick brown fox ...</p>
                </div>
            </div>
        </section>

        <section class="mc-section">
            <h2 id="hover-focus-and-other-states" class="mgt-5 pt-6 mgb-7 text-2xl">Наведение, фокус и другие состояния</h2>

            <p class="inline-block py-4 px-6 rounded-2 text-base" style="background-color: #1e293b">
                Classes-v2 позволяет вам применять классы утилит в разных состояниях с помощью модификаторов.
                Например, используйте <span class="font-medium" style="color: #afaffc">hover:tracking-wide</span> для применения <span class="font-medium" style="color: #afaffc">tracking-wide</span> утилиты только при наведении.
            </p>

            <div class="relative mgt-4">
                <div class="editor editor-readonly-js rounded-lg" data-lang="html" data-theme="tomorrow_night_blue" style="height:95px">
<div class="tracking-tight hover:tracking-wide">
    <!-- ... -->
</div>
                </div>
            </div>
        </section>

            <section class="mc-section">
                <h2 id="media-queries" class="mgt-5 pt-6 mgb-7 text-2xl">Модификаторы медиа-запросов</h2>

                <p class="inline-block py-4 px-6 rounded-2 text-base" style="background-color: #1e293b">
                    Вы также можете использовать модификаторы медиа-запросов. Например, используйте <span class="font-medium" style="color: #afaffc">md:text-base</span>, чтобы
                    применить <span class="font-medium" style="color: #afaffc">text-base</span> утилиту только на экранах среднего размера и выше.
                </p>

                <div class="relative mgt-4">
                    <div class="editor editor-readonly-js rounded-lg" data-lang="html" data-theme="tomorrow_night_blue" style="height:95px">
<div class="tracking-tight md:tracking-wide">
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
<div class="-tracking-1"></div>

<div class="tracking-1.5"></div>

<div class="tracking-3"></div>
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
<div class="!tracking-2.3 md:tracking-wide">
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