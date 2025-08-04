<?php
$title = 'Font Size';

ob_start();
?>

    <h2 id="font-size" class="mc-title pb-2.5 text-5xl leading-1.35 border-b-1 border-solid border-gray-800"
        style="color: #afaffc">Font Size</h2>

    <div class="mc-sections">

        <section class="mc-section">
            <h2 id="quick-reference" class="invisible h-0 whitespace-nowrap">Краткая справка</h2>

            <p class="inline-block mgt-6 py-4 px-6 rounded-2 text-base" style="background-color: #1e293b">
                Утилиты для управления размером шрифта элемента.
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
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap">text-xxs</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre">font-size: 10px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">text-xs</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">font-size: 12px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">text-sm</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">font-size: 14px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">text-base</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">font-size: 16px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">text-lg</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">font-size: 18px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">text-xl</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">font-size: 20px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">text-xl1</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">font-size: 21px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">text-xl2</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">font-size: 22px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">text-2xl</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">font-size: 24px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">text-2xl2</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">font-size: 26px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">text-2xl4</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">font-size: 28px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">text-3xl</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">font-size: 30px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">text-3xl2</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">font-size: 32px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">text-4xl</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">font-size: 36px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">text-5xl</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">font-size: 48px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">text-6xl</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">font-size: 60px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">text-7xl</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">font-size: 72px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">text-8xl</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">font-size: 96px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">text-9xl</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">font-size: 128px;</td>
                        </tr>
                    </tbody>
                </table>
                <div class="sticky bottom-0 h-px -mgt-px bg-gray-800"></div>
            </div>
        </section>

        <section class="mc-section">
            <h2 id="setting" class="mgt-5 pt-6 mgb-7 text-2xl">Установка размера шрифта</h2>

            <p class="inline-block py-4 px-6 rounded-2 text-base" style="background-color: #1e293b">
                Используйте утилиты <span class="font-medium" style="color: #afaffc">text-*</span>, чтобы управлять размером шрифта элемента.
            </p>

            <div class="mgt-8 p-8 bg-gray-900 border border-gray-800 rounded-xl">
                <div class="flex flex-col gap-8">
                    <div>
                        <span class="font-medium text-sm text-gray-400 font-mono mgb-3">text-sm</span>
                        <p class="text-sm font-medium text-gray-200">The quick brown fox jumps over the lazy dog.</p>
                    </div>

                    <div>
                        <span class="font-medium text-sm text-gray-400 font-mono mgb-3">text-base</span>
                        <p class="text-base font-medium text-gray-200">The quick brown fox jumps over the lazy dog.</p>
                    </div>

                    <div>
                        <span class="font-medium text-sm text-gray-400 font-mono mgb-3">text-lg</span>
                        <p class="text-lg font-medium text-gray-200">The quick brown fox jumps over the lazy dog.</p>
                    </div>

                    <div>
                        <span class="font-medium text-sm text-gray-400 font-mono mgb-3">text-xl</span>
                        <p class="text-xl font-medium text-gray-200">The quick brown fox jumps over the lazy dog.</p>
                    </div>

                    <div>
                        <span class="font-medium text-sm text-gray-400 font-mono mgb-3">text-2xl</span>
                        <p class="text-2xl font-medium text-gray-200">The quick brown fox jumps over the lazy dog.</p>
                    </div>
                </div>
            </div>

            <div class="relative mgt-4">
                <div class="editor editor-readonly-js rounded-lg" data-lang="html" data-theme="tomorrow_night_blue" style="height:130px">
<p class="text-sm ...">The quick brown fox ...</p>
<p class="text-base ...">The quick brown fox ...</p>
<p class="text-lg ...">The quick brown fox ...</p>
<p class="text-xl ...">The quick brown fox ...</p>
<p class="text-2xl ...">The quick brown fox ...</p>
                </div>
            </div>
        </section>

        <section class="mc-section">
            <h2 id="hover-focus-and-other-states" class="mgt-5 pt-6 mgb-7 text-2xl">Наведение, фокус и другие состояния</h2>

            <p class="inline-block py-4 px-6 rounded-2 text-base" style="background-color: #1e293b">
                Classes-v2 позволяет вам применять классы утилит в разных состояниях с помощью модификаторов.
                Например, используйте <span class="font-medium" style="color: #afaffc">hover:text-base</span> для применения <span class="font-medium" style="color: #afaffc">text-base</span> утилиты только при наведении.
            </p>

            <div class="relative mgt-4">
                <div class="editor editor-readonly-js rounded-lg" data-lang="html" data-theme="tomorrow_night_blue" style="height:95px">
<div class="text-sm hover:text-base">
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
<div class="text-sm md:text-base">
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
<div class="text-2.5 text-8"></div>

<div class="text-6 text-7.25"></div>

<div class="text-3.75 text-10"></div>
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
<div class="!text-base md:text-lg">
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