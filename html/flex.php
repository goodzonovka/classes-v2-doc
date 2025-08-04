<?php
$title = 'Flex';

ob_start();
?>

    <h2 id="flex" class="mc-title pb-2.5 text-5xl leading-1.35 border-b-1 border-solid border-gray-800"
        style="color: #afaffc">Flex</h2>

    <div class="mc-sections">

        <section class="mc-section">
            <h2 id="quick-reference" class="invisible h-0 whitespace-nowrap">Краткая справка</h2>

            <p class="inline-block mgt-6 py-4 px-6 rounded-2 text-base" style="background-color: #1e293b">
                Утилиты для управления тем, как flex-элементы растут и сжимаются.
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
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap">flex-1</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre">flex: 1 1 0%;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">flex-auto</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">flex: 1 1 auto</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">flex-initial</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">flex: 0 1 auto;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">flex-none</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">flex: none;</td>
                        </tr>
                    </tbody>
                </table>
                <div class="sticky bottom-0 h-px -mgt-px bg-gray-800"></div>
            </div>
        </section>

        <section class="mc-section">
            <h2 id="flex-initial" class="mgt-5 pt-6 mgb-7 text-2xl">Начальное значение</h2>

            <p class="inline-block py-4 px-6 rounded-2 text-base" style="background-color: #1e293b">
                Используйте <span class="font-medium" style="color: #afaffc">flex-initial</span>,
                чтобы разрешить flex-элементу сжиматься, но не расти, при этом учитывается его начальный размер.
            </p>

            <div class="mgt-8 overflow-auto p-8 bg-gray-900 border border-gray-800 rounded-xl">
                <div class="flex gap-4 rounded-lg bg-gray-800 font-mono font-bold text-sm leading-1.5">
                    <div class="p-4 flex-none w-14 h-14 rounded-lg flex items-center justify-center bg-blue-800 text-blue-500">01</div>
                    <div class="p-4 flex-initial w-24 sm:w-64 rounded-lg flex items-center justify-center bg-blue-500">02</div>
                    <div class="p-4 flex-initial w-14 sm:w-32 rounded-lg flex items-center justify-center bg-blue-500">03</div>
                </div>
            </div>

            <div class="relative mgt-4">
                <div class="editor editor-readonly-js rounded-lg" data-lang="html" data-theme="tomorrow_night_blue" style="height:245px">
<div class="flex">
    <div class="flex-none w-14 ...">
        01
    </div>
    <div class="flex-initial w-64 ...">
        02
    </div>
    <div class="flex-initial w-32 ...">
        03
    </div>
</div>
                </div>
            </div>
        </section>

        <section class="mc-section">
            <h2 id="flex-1" class="mgt-5 pt-6 mgb-7 text-2xl">Flex 1</h2>

            <p class="inline-block py-4 px-6 rounded-2 text-base" style="background-color: #1e293b">
                Используйте <span class="font-medium" style="color: #afaffc">flex-1</span>,
                чтобы позволить flex-элементу расти и сжиматься по мере необходимости, игнорируя его начальный размер.
            </p>

            <div class="mgt-8 overflow-auto p-8 bg-gray-900 border border-gray-800 rounded-xl">
                <div class="flex gap-4 rounded-lg bg-gray-800 font-mono font-bold text-sm leading-1.5">
                    <div class="p-4 flex-none w-14 h-14 rounded-lg flex items-center justify-center bg-red-700 text-red-300">01</div>
                    <div class="p-4 flex-1 w-64 rounded-lg flex items-center justify-center bg-red-400">02</div>
                    <div class="p-4 flex-1 w-32 rounded-lg flex items-center justify-center bg-red-400">03</div>
                </div>
            </div>

            <div class="relative mgt-4">
                <div class="editor editor-readonly-js rounded-lg" data-lang="html" data-theme="tomorrow_night_blue" style="height:245px">
<div class="flex">
    <div class="flex-none w-14 ...">
        01
    </div>
    <div class="flex-1 w-64 ...">
        02
    </div>
    <div class="flex-1 w-32 ...">
        03
    </div>
</div>
                </div>
            </div>
        </section>

        <section class="mc-section">
            <h2 id="flex-auto" class="mgt-5 pt-6 mgb-7 text-2xl">Auto</h2>

            <p class="inline-block py-4 px-6 rounded-2 text-base" style="background-color: #1e293b">
                Используйте <span class="font-medium" style="color: #afaffc">flex-auto</span>,
                чтобы разрешить flex-элементу расти и сжиматься с учётом его начального размера.
            </p>

            <div class="mgt-8 overflow-auto p-8 bg-gray-900 border border-gray-800 rounded-xl">
                <div class="flex gap-4 rounded-lg bg-gray-800 font-mono font-bold text-sm leading-1.5">
                    <div class="p-4 flex-none w-14 h-14 rounded-lg flex items-center justify-center bg-blue-800 text-blue-500">01</div>
                    <div class="p-4 flex-auto w-64 rounded-lg flex items-center justify-center bg-blue-500">02</div>
                    <div class="p-4 flex-auto w-32 rounded-lg flex items-center justify-center bg-blue-500">03</div>
                </div>
            </div>

            <div class="relative mgt-4">
                <div class="editor editor-readonly-js rounded-lg" data-lang="html" data-theme="tomorrow_night_blue" style="height:245px">
<div class="flex ...">
    <div class="flex-none w-14 ...">
        01
    </div>
    <div class="flex-auto w-64 ...">
        02
    </div>
    <div class="flex-auto w-32 ...">
        03
    </div>
</div>
                </div>
            </div>
        </section>

        <section class="mc-section">
            <h2 id="flex-none" class="mgt-5 pt-6 mgb-7 text-2xl">None</h2>

            <p class="inline-block py-4 px-6 rounded-2 text-base" style="background-color: #1e293b">
                Используйте <span class="font-medium" style="color: #afaffc">flex-none</span>,
                чтобы запретить flex-элементу расти или сжиматься.
            </p>

            <div class="mgt-8 overflow-auto p-8 bg-gray-900 border border-gray-800 rounded-xl">
                <div class="flex gap-4 rounded-lg bg-gray-800 font-mono font-bold text-sm leading-1.5">
                    <div class="flex-none last:pr-8 sm:last:pr-0">
                        <div class="p-4 flex-none w-14 h-14 rounded-lg flex items-center justify-center bg-blue-800 text-blue-500">01</div>
                    </div>
                    <div class="flex-none last:pr-8 sm:last:pr-0">
                        <div class="p-4 flex-none w-32 rounded-lg flex items-center justify-center bg-blue-500">02</div>
                    </div>
                    <div class="flex-1 last:pr-8 sm:last:pr-0">
                        <div class="p-4 rounded-lg flex items-center justify-center bg-blue-500">03</div>
                    </div>
                </div>
            </div>

            <div class="relative mgt-4">
                <div class="editor editor-readonly-js rounded-lg" data-lang="html" data-theme="tomorrow_night_blue" style="height:245px">
<div class="flex ...">
    <div class="flex-none w-14 ...">
        01
    </div>
    <div class="flex-none w-32 ...">
        02
    </div>
    <div class="flex-1 ...">
        03
    </div>
</div>
                </div>
            </div>
        </section>

        <section class="mc-section">
            <h2 id="hover-focus-and-other-states" class="mgt-5 pt-6 mgb-7 text-2xl">Наведение, фокус и другие состояния</h2>

            <p class="inline-block py-4 px-6 rounded-2 text-base" style="background-color: #1e293b">
                Classes-v2 позволяет вам условно применять классы утилит в разных состояниях с помощью модификаторов.
                Например, используйте <span class="font-medium" style="color: #afaffc">hover:flex-1</span> для применения <span class="font-medium" style="color: #afaffc">flex-1</span> утилиты только при наведении.
            </p>

            <div class="relative mgt-4">
                <div class="editor editor-readonly-js rounded-lg" data-lang="html" data-theme="tomorrow_night_blue" style="height:95px">
<div class="flex-none hover:flex-1">
    <!-- ... -->
</div>
                </div>
            </div>
        </section>

        <section class="mc-section">
            <h2 id="media-queries" class="mgt-5 pt-6 mgb-7 text-2xl">Модификаторы медиа-запросов</h2>

            <p class="inline-block py-4 px-6 rounded-2 text-base" style="background-color: #1e293b">
                Вы также можете использовать модификаторы медиа-запросов. Например, используйте <span class="font-medium" style="color: #afaffc">md:flex-1</span>, чтобы
                применить <span class="font-medium" style="color: #afaffc">flex-1</span> утилиту только на экранах среднего размера и выше.
            </p>

            <div class="relative mgt-4">
                <div class="editor editor-readonly-js rounded-lg" data-lang="html" data-theme="tomorrow_night_blue" style="height:95px">
<div class="flex-none md:flex-1">
    <!-- ... -->
</div>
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
<div class="!flex-auto md:flex-1">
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