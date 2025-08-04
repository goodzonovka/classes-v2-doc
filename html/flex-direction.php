<?php
$title = 'Flex Direction';

ob_start();
?>

    <h2 id="flex-direction" class="mc-title pb-2.5 text-5xl leading-1.35 border-b-1 border-solid border-gray-800"
        style="color: #afaffc">Flex Direction</h2>

    <div class="mc-sections">

        <section class="mc-section">
            <h2 id="quick-reference" class="invisible h-0 whitespace-nowrap">Краткая справка</h2>

            <p class="inline-block mgt-6 py-4 px-6 rounded-2 text-base" style="background-color: #1e293b">
                Утилиты для управления направлением элементов flex-контейнера.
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
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap">flex-row</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre">flex-direction: row;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">flex-row-reverse</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">flex-direction: row-reverse;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">flex-col</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">flex-direction: column;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">flex-col-reverse</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">flex-direction: column-reverse;</td>
                        </tr>
                    </tbody>
                </table>
                <div class="sticky bottom-0 h-px -mgt-px bg-gray-800"></div>
            </div>
        </section>

        <section class="mc-section">
            <h2 id="row" class="mgt-5 pt-6 mgb-7 text-2xl">Ряд</h2>

            <p class="inline-block py-4 px-6 rounded-2 text-base" style="background-color: #1e293b">
                Используйте <span class="font-medium" style="color: #afaffc">flex-row</span>, чтобы расположить элементы flex-контейнера по горизонтали — в том же направлении, что и текст.
            </p>

            <div class="mgt-8 p-8 bg-gray-900 border border-gray-800 rounded-xl">
                <div class="flex flex-row !items-start !justify-start gap-x-4 font-mono font-bold text-sm leading-1.35">
                    <div class="w-14 h-14 rounded-lg flex items-center justify-center bg-blue-500">01</div>
                    <div class="w-14 h-14 rounded-lg flex items-center justify-center bg-blue-500">02</div>
                    <div class="w-14 h-14 rounded-lg flex items-center justify-center bg-blue-500">03</div>
                </div>
            </div>

            <div class="relative mgt-4">
                <div class="editor editor-readonly-js rounded-lg" data-lang="html" data-theme="tomorrow_night_blue" style="height:130px">
<div class="flex flex-row ...">
    <div>01</div>
    <div>02</div>
    <div>03</div>
</div>
                </div>
            </div>
        </section>

        <section class="mc-section">
            <h2 id="row-reverse" class="mgt-5 pt-6 mgb-7 text-2xl">Обратный ряд</h2>

            <p class="inline-block py-4 px-6 rounded-2 text-base" style="background-color: #1e293b">
                Используйте <span class="font-medium" style="color: #afaffc">flex-row-reverse</span>, чтобы расположить элементы flex-контейнера по горизонтали в обратном направлении.
            </p>

            <div class="mgt-8 p-8 bg-gray-900 border border-gray-800 rounded-xl">
                <div class="flex flex-row-reverse gap-x-4 font-mono font-bold text-sm leading-1.35">
                    <div class="w-14 h-14 rounded-lg flex items-center justify-center bg-blue-500">01</div>
                    <div class="w-14 h-14 rounded-lg flex items-center justify-center bg-blue-500">02</div>
                    <div class="w-14 h-14 rounded-lg flex items-center justify-center bg-blue-500">03</div>
                </div>
            </div>

            <div class="relative mgt-4">
                <div class="editor editor-readonly-js rounded-lg" data-lang="html" data-theme="tomorrow_night_blue" style="height:130px">
<div class="flex flex-row-reverse ...">
    <div>01</div>
    <div>02</div>
    <div>03</div>
</div>
                </div>
            </div>
        </section>

        <section class="mc-section">
            <h2 id="column" class="mgt-5 pt-6 mgb-7 text-2xl">Колонка</h2>

            <p class="inline-block py-4 px-6 rounded-2 text-base" style="background-color: #1e293b">
                Используйте <span class="font-medium" style="color: #afaffc">flex-col</span>, чтобы расположить элементы flex-контейнера по вертикали.
            </p>

            <div class="mgt-8 p-8 bg-gray-900 border border-gray-800 rounded-xl">
                <div class="flex flex-col mgx-auto space-y-4 font-mono font-bold text-sm leading-1.35 max-w-80">
                    <div class="p-4 rounded-lg flex items-center justify-center bg-blue-500">01</div>
                    <div class="p-4 rounded-lg flex items-center justify-center bg-blue-500">02</div>
                    <div class="p-4 rounded-lg flex items-center justify-center bg-blue-500">03</div>
                </div>
            </div>

            <div class="relative mgt-4">
                <div class="editor editor-readonly-js rounded-lg" data-lang="html" data-theme="tomorrow_night_blue" style="height:130px">
<div class="flex flex-col ...">
    <div>01</div>
    <div>02</div>
    <div>03</div>
</div>
                </div>
            </div>
        </section>

        <section class="mc-section">
            <h2 id="column-reverse" class="mgt-5 pt-6 mgb-7 text-2xl">Обратная колонка</h2>

            <p class="inline-block py-4 px-6 rounded-2 text-base" style="background-color: #1e293b">
                Используйте <span class="font-medium" style="color: #afaffc">flex-col-reverse</span>, чтобы расположить элементы flex-контейнера по вертикали в обратном направлении.
            </p>

            <div class="mgt-8 p-8 bg-gray-900 border border-gray-800 rounded-xl">
                <div class="flex flex-col-reverse mgx-auto space-y-reverse-4 font-mono font-bold text-sm leading-1.35 max-w-80">
                    <div class="p-4 rounded-lg flex items-center justify-center bg-blue-500">01</div>
                    <div class="p-4 rounded-lg flex items-center justify-center bg-blue-500">02</div>
                    <div class="p-4 rounded-lg flex items-center justify-center bg-blue-500">03</div>
                </div>
            </div>

            <div class="relative mgt-4">
                <div class="editor editor-readonly-js rounded-lg" data-lang="html" data-theme="tomorrow_night_blue" style="height:130px">
<div class="flex flex-col-reverse ...">
    <div>01</div>
    <div>02</div>
    <div>03</div>
</div>
                </div>
            </div>
        </section>


            <section class="mc-section">
                <h2 id="hover-focus-and-other-states" class="mgt-5 pt-6 mgb-7 text-2xl">Наведение, фокус и другие состояния</h2>

                <p class="inline-block py-4 px-6 rounded-2 text-base" style="background-color: #1e293b">
                    Classes-v2 позволяет вам условно применять классы утилит в разных состояниях с помощью модификаторов.
                    Например, используйте <span class="font-medium" style="color: #afaffc">hover:flex-row</span> для применения <span class="font-medium" style="color: #afaffc">flex-row</span> утилиты только при наведении.
                </p>

                <div class="relative mgt-4">
                    <div class="editor editor-readonly-js rounded-lg" data-lang="html" data-theme="tomorrow_night_blue" style="height:95px">
<div class="flex flex-col hover:flex-row">
    <!-- ... -->
</div>
                    </div>
                </div>
            </section>

            <section class="mc-section">
                <h2 id="media-queries" class="mgt-5 pt-6 mgb-7 text-2xl">Модификаторы медиа-запросов</h2>

                <p class="inline-block py-4 px-6 rounded-2 text-base" style="background-color: #1e293b">
                    Вы также можете использовать модификаторы медиа-запросов. Например, используйте <span class="font-medium" style="color: #afaffc">md:flex-row</span>, чтобы
                    применить <span class="font-medium" style="color: #afaffc">flex-row</span> утилиту только на экранах среднего размера и выше.
                </p>

                <div class="relative mgt-4">
                    <div class="editor editor-readonly-js rounded-lg" data-lang="html" data-theme="tomorrow_night_blue" style="height:95px">
<div class="flex flex-col md:flex-row">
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
<div class="!flex-row md:flex-col">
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