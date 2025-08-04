<?php
$title = 'Aspect Ratio';

ob_start();
?>

    <h2 id="aspect-ratio" class="mc-title pb-2.5 text-5xl leading-1.35 border-b-1 border-solid border-gray-800"
        style="color: #afaffc">Aspect Ratio</h2>

    <div class="mc-sections">

        <section class="mc-section">
            <h2 id="quick-reference" class="invisible h-0 whitespace-nowrap">Краткая справка</h2>

            <p class="inline-block mgt-6 py-4 px-6 rounded-2 text-base" style="background-color: #1e293b">
                Утилиты для управления соотношением ширины и высоты элемента.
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
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap">aspect-&lt;ratio&gt;</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre">aspect-ratio: &lt;ratio&gt;;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">aspect-auto</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">aspect-ratio: auto;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">aspect-square</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">aspect-ratio: 1 / 1;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">aspect-video</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">aspect-ratio: 16 / 9;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">aspect-square</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">aspect-ratio: 1 / 1;</td>
                        </tr>
                    </tbody>
                </table>
                <div class="sticky bottom-0 h-px -mgt-px bg-gray-800"></div>
            </div>
        </section>

        <section class="mc-section">
            <h2 id="setting" class="mgt-5 pt-6 mgb-7 text-2xl">Установка соотношения сторон</h2>

            <p class="inline-block py-4 px-6 rounded-2 text-base" style="background-color: #1e293b">
                Используйте утилиты <span class="font-medium" style="color: #afaffc">aspect-*</span>, чтобы задать нужное
                соотношение сторон элемента.
            </p>

            <div class="mgt-8 p-8 bg-gray-900 border border-gray-800 rounded-xl">
                <iframe class="w-full aspect-video rounded-lg" src="https://www.youtube.com/embed/dQw4w9WgXcQ" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen=""></iframe>
            </div>

            <div class="relative mgt-4">
                <div class="editor editor-readonly-js rounded-lg" data-lang="html" data-theme="tomorrow_night_blue" style="height:52px">
<iframe class="w-full aspect-video ..." src="https://www.youtube.com/..."></iframe>
                </div>
            </div>
        </section>

        <section class="mc-section">
            <h2 id="hover-focus-and-other-states" class="mgt-5 pt-6 mgb-7 text-2xl">Наведение, фокус и другие состояния</h2>

            <p class="inline-block py-4 px-6 rounded-2 text-base" style="background-color: #1e293b">
                Classes-v2 позволяет вам условно применять классы утилит в разных состояниях с помощью модификаторов.
                Например, используйте <span class="font-medium" style="color: #afaffc">hover:aspect-square</span> для применения <span class="font-medium" style="color: #afaffc">aspect-square</span> утилиты только при наведении.
            </p>

            <div class="relative mgt-4">
                <div class="editor editor-readonly-js rounded-lg" data-lang="html" data-theme="tomorrow_night_blue" style="height:74px">
<iframe class="w-full aspect-video hover:aspect-square" src="https://www.youtube.com/..."></iframe>
                </div>
            </div>
        </section>

        <section class="mc-section">
            <h2 id="media-queries" class="mgt-5 pt-6 mgb-7 text-2xl">Модификаторы медиа-запросов</h2>

            <p class="inline-block py-4 px-6 rounded-2 text-base" style="background-color: #1e293b">
                Вы также можете использовать модификаторы медиа-запросов. Например, используйте <span class="font-medium" style="color: #afaffc">md:aspect-square</span>, чтобы
                применить <span class="font-medium" style="color: #afaffc">aspect-square</span> утилиту только на экранах среднего размера и выше.
            </p>

            <div class="relative mgt-4">
                <div class="editor editor-readonly-js rounded-lg" data-lang="html" data-theme="tomorrow_night_blue" style="height:74px">
<iframe class="w-full aspect-video md:aspect-square" src="https://www.youtube.com/..."></iframe>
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
<div class="aspect-4/3"></div>

<div class="aspect-16/9"></div>

<div class="aspect-8/4"></div>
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
<div class="!aspect-video md:aspect-square">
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