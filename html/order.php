<?php
$title = 'Order';

ob_start();
?>

    <h2 id="order" class="mc-title pb-2.5 text-5xl leading-1.35 border-b-1 border-solid border-gray-800"
        style="color: #afaffc">Order</h2>

    <div class="mc-sections">

        <section class="mc-section">
            <h2 id="quick-reference" class="invisible h-0 whitespace-nowrap">Краткая справка</h2>

            <p class="inline-block mgt-6 py-4 px-6 rounded-2 text-base" style="background-color: #1e293b">
                Утилиты для управления порядком отображения элементов в flex- и grid-контейнерах.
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
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap">order-1</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre">order: 1;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">order-2</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">order: 2;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">order-3</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">order: 3;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">order-4</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">order: 4;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">order-5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">order: 5;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">order-6</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">order: 6;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">order-7</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">order: 7;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">order-8</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">order: 8;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">order-9</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">order: 9;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">order-10</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">order: 10;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">order-11</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">order: 11;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">order-12</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">order: 12;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">order-first</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">order: -9999;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">order-last</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">order: 9999;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">order-none</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">order: 0;</td>
                        </tr>
                    </tbody>
                </table>
                <div class="sticky bottom-0 h-px -mgt-px bg-gray-800"></div>
            </div>
        </section>

        <section class="mc-section">
            <h2 id="shrink" class="mgt-5 pt-6 mgb-7 text-2xl">Shrink</h2>

            <p class="inline-block py-4 px-6 rounded-2 text-base" style="background-color: #1e293b">
                Используйте утилиты <span class="font-medium" style="color: #afaffc">order-*</span>,
                чтобы отображать элементы flex и grid в порядке, отличном от их положения в DOM.
            </p>

            <div class="mgt-8 overflow-auto p-8 bg-gray-900 border border-gray-800 rounded-xl">
                <div class="flex justify-between font-mono font-bold text-sm leading-1.5">
                    <div class="w-14 h-14 rounded-lg flex items-center justify-center bg-blue-500 order-last">01</div>
                    <div class="w-14 h-14 rounded-lg flex items-center justify-center bg-blue-500">02</div>
                    <div class="w-14 h-14 rounded-lg flex items-center justify-center bg-blue-500">03</div>
                </div>
            </div>

            <div class="relative mgt-4">
                <div class="editor editor-readonly-js rounded-lg" data-lang="html" data-theme="tomorrow_night_blue" style="height:132px">
<div class="flex justify-between ...">
    <div class="order-last">01</div>
    <div>02</div>
    <div>03</div>
</div>
                </div>
            </div>
        </section>

        <section class="mc-section">
            <h2 id="negative-values" class="mgt-5 pt-6 mgb-7 text-2xl">Использование отрицательных значений</h2>

            <p class="inline-block py-4 px-6 rounded-2 text-base" style="background-color: #1e293b">
                Чтобы задать отрицательное значение order, добавьте перед именем класса дефис (-),
                чтобы преобразовать его в отрицательное значение.
            </p>

            <div class="relative mgt-4">
                <div class="editor editor-readonly-js rounded-lg" data-lang="html" data-theme="tomorrow_night_blue" style="height:92px">
<div class="-order-1">
    <!-- ... -->
</div>
                </div>
            </div>
        </section>

        <section class="mc-section">
            <h2 id="hover-focus-and-other-states" class="mgt-5 pt-6 mgb-7 text-2xl">Наведение, фокус и другие состояния</h2>

            <p class="inline-block py-4 px-6 rounded-2 text-base" style="background-color: #1e293b">
                Classes-v2 позволяет вам условно применять классы утилит в разных состояниях с помощью модификаторов.
                Например, используйте <span class="font-medium" style="color: #afaffc">hover:order-last</span> для применения <span class="font-medium" style="color: #afaffc">order-last</span> утилиты только при наведении.
            </p>

            <div class="relative mgt-4">
                <div class="editor editor-readonly-js rounded-lg" data-lang="html" data-theme="tomorrow_night_blue" style="height:95px">
<div class="order-first hover:order-last">
    <!-- ... -->
</div>
                </div>
            </div>
        </section>

        <section class="mc-section">
            <h2 id="media-queries" class="mgt-5 pt-6 mgb-7 text-2xl">Модификаторы медиа-запросов</h2>

            <p class="inline-block py-4 px-6 rounded-2 text-base" style="background-color: #1e293b">
                Вы также можете использовать модификаторы медиа-запросов. Например, используйте <span class="font-medium" style="color: #afaffc">md:order-last</span>, чтобы
                применить <span class="font-medium" style="color: #afaffc">order-last</span> утилиту только на экранах среднего размера и выше.
            </p>

            <div class="relative mgt-4">
                <div class="editor editor-readonly-js rounded-lg" data-lang="html" data-theme="tomorrow_night_blue" style="height:95px">
<div class="order-first md:order-last">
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
<div class="order-100"></div>

<div class="order-323"></div>

<div class="order-900"></div>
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
<div class="!order-first md:order-last">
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