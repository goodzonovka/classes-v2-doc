<?php
$title = 'Line Height';

ob_start();
?>

    <h2 id="line-height" class="mc-title pb-2.5 text-5xl leading-1.35 border-b-1 border-solid border-gray-800"
        style="color: #afaffc">Line Height</h2>

    <div class="mc-sections">

        <section class="mc-section">
            <h2 id="quick-reference" class="invisible h-0 whitespace-nowrap">Краткая справка</h2>

            <p class="inline-block mgt-6 py-4 px-6 rounded-2 text-base" style="background-color: #1e293b">
                Утилиты для управления межстрочным интервалом (leading) элемента.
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
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap">leading-0.5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre">line-height: 0.5;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">leading-0.75</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">line-height: 0.75;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">leading-none</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">line-height: 1;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">leading-tight</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">line-height: 1.25;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">leading-snug</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">line-height: 1.375;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">leading-normal</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">line-height: 1.5;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">leading-relaxed</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">line-height: 1.625;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">leading-loose</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">line-height: 2;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">leading-2.25</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">line-height: 2.25;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">leading-2.5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">line-height: 2.5;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">leading-2.75</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">line-height: 2.75;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">leading-3</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">line-height: 3;</td>
                        </tr>
                    </tbody>
                </table>
                <div class="sticky bottom-0 h-px -mgt-px bg-gray-800"></div>
            </div>
        </section>

        <section class="mc-section">
            <h2 id="setting" class="mgt-5 pt-6 mgb-7 text-2xl">Относительные межстрочные интервалы</h2>

            <p class="inline-block py-4 px-6 rounded-2 text-base" style="background-color: #1e293b">
                Используйте утилиты <span class="font-medium" style="color: #afaffc">leading-none</span>,
                <span class="font-medium" style="color: #afaffc">leading-tight</span>,
                <span class="font-medium" style="color: #afaffc">leading-snug</span>,
                <span class="font-medium" style="color: #afaffc">leading-normal</span>,
                <span class="font-medium" style="color: #afaffc">leading-relaxed</span>
                и <span class="font-medium" style="color: #afaffc">leading-loose</span>,
                чтобы задать элементу относительный межстрочный интервал, основанный на его текущем размере шрифта.
            </p>

            <div class="mgt-8 p-8 bg-gray-900 border border-gray-800 rounded-xl">
                <div class="flex flex-col gap-8">
                    <div>
                        <span class="font-medium text-sm text-gray-400 font-mono mgb-3">leading-normal</span>
                        <p class="leading-normal text-base text-gray-200">
                            So I started to walk into the water. I won't lie to you boys, I was terrified. But I
                            pressed on, and as I made my way past the breakers a strange calm came over me.
                            I don't know if it was divine intervention or the kinship of all living things
                            but I tell you Jerry at that moment, I was a marine biologist.
                        </p>
                    </div>

                    <div>
                        <span class="font-medium text-sm text-gray-400 font-mono mgb-3">leading-relaxed</span>
                        <p class="leading-relaxed text-base text-gray-200">
                            So I started to walk into the water. I won't lie to you boys, I was terrified. But I
                            pressed on, and as I made my way past the breakers a strange calm came over me.
                            I don't know if it was divine intervention or the kinship of all living things
                            but I tell you Jerry at that moment, I was a marine biologist.
                        </p>
                    </div>

                    <div>
                        <span class="font-medium text-sm text-gray-400 font-mono mgb-3">leading-loose</span>
                        <p class="leading-loose text-base text-gray-200">
                            So I started to walk into the water. I won't lie to you boys, I was terrified. But I
                            pressed on, and as I made my way past the breakers a strange calm came over me.
                            I don't know if it was divine intervention or the kinship of all living things
                            but I tell you Jerry at that moment, I was a marine biologist.
                        </p>
                    </div>
                </div>
            </div>

            <div class="relative mgt-4">
                <div class="editor editor-readonly-js rounded-lg" data-lang="html" data-theme="tomorrow_night_blue" style="height:94px">
<p class="leading-normal ...">So I started to walk into the water...</p>
<p class="leading-relaxed ...">So I started to walk into the water...</p>
<p class="leading-loose ...">So I started to walk into the water...</p>
                </div>
            </div>
        </section>

        <section class="mc-section">
            <h2 id="hover-focus-and-other-states" class="mgt-5 pt-6 mgb-7 text-2xl">Наведение, фокус и другие состояния</h2>

            <p class="inline-block py-4 px-6 rounded-2 text-base" style="background-color: #1e293b">
                Classes-v2 позволяет вам применять классы утилит в разных состояниях с помощью модификаторов.
                Например, используйте <span class="font-medium" style="color: #afaffc">hover:leading-loose</span> для применения <span class="font-medium" style="color: #afaffc">leading-loose</span> утилиты только при наведении.
            </p>

            <div class="relative mgt-4">
                <div class="editor editor-readonly-js rounded-lg" data-lang="html" data-theme="tomorrow_night_blue" style="height:95px">
<div class="leading-none hover:leading-loose">
    <!-- ... -->
</div>
                </div>
            </div>
        </section>

            <section class="mc-section">
                <h2 id="media-queries" class="mgt-5 pt-6 mgb-7 text-2xl">Модификаторы медиа-запросов</h2>

                <p class="inline-block py-4 px-6 rounded-2 text-base" style="background-color: #1e293b">
                    Вы также можете использовать модификаторы медиа-запросов. Например, используйте <span class="font-medium" style="color: #afaffc">md:leading-loose</span>, чтобы
                    применить <span class="font-medium" style="color: #afaffc">leading-loose</span> утилиту только на экранах среднего размера и выше.
                </p>

                <div class="relative mgt-4">
                    <div class="editor editor-readonly-js rounded-lg" data-lang="html" data-theme="tomorrow_night_blue" style="height:95px">
<div class="leading-none md:leading-loose">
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
<div class="leading-1.2"></div>

<div class="leading-1.5"></div>

<div class="leading-4.5"></div>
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
<div class="!leading-2.3 md:leading-loose">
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