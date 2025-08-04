<?php
$title = 'Flex Basis';

ob_start();
?>

    <h2 id="flex-basis" class="mc-title pb-2.5 text-5xl leading-1.35 border-b-1 border-solid border-gray-800"
        style="color: #afaffc">Flex Basis</h2>

    <div class="mc-sections">

        <section class="mc-section">
            <h2 id="quick-reference" class="invisible h-0 whitespace-nowrap">Краткая справка</h2>

            <p class="inline-block mgt-6 py-4 px-6 rounded-2 text-base" style="background-color: #1e293b">
                Утилиты для управления начальным размером элементов в flex-контейнере.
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
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap">basis-0</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre">flex-basis: 0px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">basis-px</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">flex-basis: 1px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">basis-0.5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">flex-basis: 2px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">basis-1</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">flex-basis: 4px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">basis-1.5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">flex-basis: 6px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">basis-2</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">flex-basis: 8px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">basis-2.5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">flex-basis: 10px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">basis-3</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">flex-basis: 12px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">basis-3.5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">flex-basis: 14px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">basis-4</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">flex-basis: 16px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">basis-5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">flex-basis: 20px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">basis-6</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">flex-basis: 24px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">basis-7</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">flex-basis: 28px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">basis-8</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">flex-basis: 32px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">basis-9</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">flex-basis: 36px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">basis-10</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">flex-basis: 40px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">basis-11</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">flex-basis: 44px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">basis-12</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">flex-basis: 48px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">basis-14</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">flex-basis: 56px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">basis-16</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">flex-basis: 64px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">basis-20</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">flex-basis: 80px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">basis-24</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">flex-basis: 96px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">basis-28</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">flex-basis: 112px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">basis-32</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">flex-basis: 128px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">basis-36</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">flex-basis: 144px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">basis-40</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">flex-basis: 160px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">basis-44</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">flex-basis: 176px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">basis-48</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">flex-basis: 192px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">basis-52</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">flex-basis: 208px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">basis-56</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">flex-basis: 224px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">basis-60</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">flex-basis: 240px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">basis-64</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">flex-basis: 256px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">basis-72</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">flex-basis: 288px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">basis-80</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">flex-basis: 320px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">basis-96</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">flex-basis: 384px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">basis-auto</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">flex-basis: auto;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">basis-1/2</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">flex-basis: 50%;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">basis-1/3</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">flex-basis: 33.333333%;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">basis-2/3</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">flex-basis: 66.666667%;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">basis-1/4</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">flex-basis: 25%;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">basis-2/4</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">flex-basis: 50%;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">basis-3/4</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">flex-basis: 75%;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">basis-1/5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">flex-basis: 20%;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">basis-2/5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">flex-basis: 40%;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">basis-3/5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">flex-basis: 60%;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">basis-4/5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">flex-basis: 80%;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">basis-1/6</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">flex-basis: 16.666667%;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">basis-2/6</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">flex-basis: 33.333333%;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">basis-3/6</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">flex-basis: 50%;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">basis-4/6</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">flex-basis: 66.666667%;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">basis-5/6</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">flex-basis: 83.333333%;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">basis-1/12</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">flex-basis: 8.333333%;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">basis-2/12</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">flex-basis: 16.666667%;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">basis-3/12</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">flex-basis: 25%;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">basis-4/12</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">flex-basis: 33.333333%;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">basis-5/12</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">flex-basis: 41.666667%;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">basis-6/12</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">flex-basis: 50%;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">basis-7/12</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">flex-basis: 58.333333%;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">basis-8/12</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">flex-basis: 66.666667%;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">basis-9/12</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">flex-basis: 75%;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">basis-10/12</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">flex-basis: 83.333333%;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">basis-11/12</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">flex-basis: 91.666667%;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">basis-full</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">flex-basis: 100%;</td>
                        </tr>
                    </tbody>
                </table>
                <div class="sticky bottom-0 h-px -mgt-px bg-gray-800"></div>
            </div>
        </section>

        <section class="mc-section">
            <h2 id="setting-flex-basis" class="mgt-5 pt-6 mgb-7 text-2xl">Установка значения flex-basis</h2>

            <p class="inline-block py-4 px-6 rounded-2 text-base" style="background-color: #1e293b">
                Используйте утилиты <span class="font-medium" style="color: #afaffc">basis-*</span>,
                чтобы задать начальный размер элементов в flex-контейнере.
            </p>

            <div class="mgt-8 p-8 bg-gray-900 border border-gray-800 rounded-xl">
                <div class="flex flex-row space-x-4 font-mono text-sm font-bold leading-1.5">
                    <div class="basis-1/4 h-14 rounded-lg flex items-center justify-center bg-blue-500">01</div>
                    <div class="basis-1/4 h-14 rounded-lg flex items-center justify-center bg-blue-500">02</div>
                    <div class="basis-1/2 h-14 rounded-lg flex items-center justify-center bg-blue-500">03</div>
                </div>
            </div>

            <div class="relative mgt-4">
                <div class="editor editor-readonly-js rounded-lg" data-lang="html" data-theme="tomorrow_night_blue" style="height:130px">
<div class="flex flex-row">
    <div class="basis-1/4">01</div>
    <div class="basis-1/4">02</div>
    <div class="basis-1/2">03</div>
</div>
                </div>
            </div>
        </section>


        <section class="mc-section">
            <h2 id="hover-focus-and-other-states" class="mgt-5 pt-6 mgb-7 text-2xl">Наведение, фокус и другие состояния</h2>

            <p class="inline-block py-4 px-6 rounded-2 text-base" style="background-color: #1e293b">
                Classes-v2 позволяет вам условно применять классы утилит в разных состояниях с помощью модификаторов.
                Например, используйте <span class="font-medium" style="color: #afaffc">hover:basis-1/2</span> для применения <span class="font-medium" style="color: #afaffc">basis-1/2</span> утилиты только при наведении.
            </p>

            <div class="relative mgt-4">
                <div class="editor editor-readonly-js rounded-lg" data-lang="html" data-theme="tomorrow_night_blue" style="height:95px">
<div class="basis-1/3 hover:basis-1/2">
<!-- ... -->
</div>
                </div>
            </div>
        </section>

        <section class="mc-section">
            <h2 id="media-queries" class="mgt-5 pt-6 mgb-7 text-2xl">Модификаторы медиа-запросов</h2>

            <p class="inline-block py-4 px-6 rounded-2 text-base" style="background-color: #1e293b">
                Вы также можете использовать модификаторы медиа-запросов. Например, используйте <span class="font-medium" style="color: #afaffc">md:basis-1/3</span>, чтобы
                применить <span class="font-medium" style="color: #afaffc">basis-1/3</span> утилиту только на экранах среднего размера и выше.
            </p>

            <div class="relative mgt-4">
                <div class="editor editor-readonly-js rounded-lg" data-lang="html" data-theme="tomorrow_night_blue" style="height:130px">
<div class="flex flex-row">
    <div class="basis-1/4 md:basis-1/3">01</div>
    <div class="basis-1/4 md:basis-1/3">02</div>
    <div class="basis-1/2 md:basis-1/3">03</div>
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
<div class="basis-150 md:basis-300 lg:basis-600 xl:basis-1200"></div>

<div class="basis-full md:basis-1/2 lg:basis-1/3 xl:basis-1/4"></div>

<div class="basis-10.5 md:basis-39.5 lg:basis-39.25 xl:basis-75.3"></div>
                </div>
            </div>
        </section>

        <section class="mc-section">
            <h2 id="use-calc" class="mgt-5 pt-6 mgb-7 text-2xl">Использование calc</h2>

            <p class="inline-block py-4 px-6 rounded-2 text-base" style="background-color: #1e293b">
                Вы можете применить функцию вычисления <span class="font-medium" style="color: #afaffc">calc</span>
            </p>

            <div class="relative mgt-4">
                <div class="editor editor-readonly-js rounded-lg" data-lang="html" data-theme="tomorrow_night_blue" style="height:170px">
<div class="basis-[calc(100%-50px)]">
    <!-- ... -->
</div>

<div class="basis-[calc(120px/2*100)]">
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
<div class="basis-20 md:basis-1/2">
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