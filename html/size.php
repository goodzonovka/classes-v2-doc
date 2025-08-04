<?php
$title = 'Size';

ob_start();
?>

    <h2 id="size" class="mc-title pb-2.5 text-5xl leading-1.35 border-b-1 border-solid border-gray-800"
        style="color: #afaffc">Size</h2>

    <div class="mc-sections">

        <section class="mc-section">
            <h2 id="quick-reference" class="invisible h-0 whitespace-nowrap">Краткая справка</h2>

            <p class="inline-block mgt-6 py-4 px-6 rounded-2 text-base" style="background-color: #1e293b">
                Утилиты для одновременной установки ширины и высоты элемента.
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
                    <tbody style="vertical-align: initial">
                    <tr>
                        <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap">size-0</td>
                        <td class="py-2 pl-2 font-mono whitespace-pre">width: 0px;<br>height: 0px;</td>
                    </tr>
                    <tr>
                        <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">size-px</td>
                        <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">width: 1px;<br>height: 1px;</td>
                    </tr>
                    <tr>
                        <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">size-0.5
                        </td>
                        <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">width: 2px;<br>height: 2px;</td>
                    </tr>
                    <tr>
                        <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">size-1</td>
                        <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">width: 4px;<br>height: 4px;</td>
                    </tr>
                    <tr>
                        <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">size-1.5
                        </td>
                        <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">width: 6px;<br>height: 6px;</td>
                    </tr>
                    <tr>
                        <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">size-2</td>
                        <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">width: 8px;<br>height: 8px;</td>
                    </tr>
                    <tr>
                        <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">size-2.5
                        </td>
                        <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">width: 10px;<br>height: 10px;</td>
                    </tr>
                    <tr>
                        <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">size-3</td>
                        <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">width: 12px;<br>height: 12px;</td>
                    </tr>
                    <tr>
                        <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">size-3.5
                        </td>
                        <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">width: 14px;<br>height: 14px;</td>
                    </tr>
                    <tr>
                        <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">size-4</td>
                        <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">width: 16px;<br>height: 16px;</td>
                    </tr>
                    <tr>
                        <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">size-5</td>
                        <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">width: 20px;<br>height: 20px;</td>
                    </tr>
                    <tr>
                        <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">size-6</td>
                        <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">width: 24px;<br>height: 24px;</td>
                    </tr>

                    <tr>
                        <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">size-7</td>
                        <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">width: 28;<br>height: 28;</td>
                    </tr>
                    <tr>
                        <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">size-8</td>
                        <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">width: 32px;<br>height: 32px;</td>
                    </tr>
                    <tr>
                        <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">size-9</td>
                        <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">width: 36px;<br>height: 36px;</td>
                    </tr>

                    <tr>
                        <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">size-10</td>
                        <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">width: 40px;<br>height: 40px;</td>
                    </tr>
                    <tr>
                        <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">size-11</td>
                        <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">width: 44px;<br>height: 44px;</td>
                    </tr>
                    <tr>
                        <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">size-12</td>
                        <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">width: 48px;<br>height: 48px;</td>
                    </tr>

                    <tr>
                        <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">size-14</td>
                        <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">width: 56px;<br>height: 56px;</td>
                    </tr>
                    <tr>
                        <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">size-16</td>
                        <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">width: 64px;<br>height: 64px;</td>
                    </tr>
                    <tr>
                        <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">size-20</td>
                        <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">width: 80px;<br>height: 80px;</td>
                    </tr>

                    <tr>
                        <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">size-24</td>
                        <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">width: 96px;<br>height: 96px;</td>
                    </tr>
                    <tr>
                        <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">size-28</td>
                        <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">width: 112px;<br>height: 112px;</td>
                    </tr>
                    <tr>
                        <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">size-32</td>
                        <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">width: 128px;<br>height: 128px;</td>
                    </tr>

                    <tr>
                        <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">size-36</td>
                        <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">width: 144px;<br>height: 144px;</td>
                    </tr>
                    <tr>
                        <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">size-40</td>
                        <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">width: 160px;<br>height: 160px;</td>
                    </tr>
                    <tr>
                        <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">size-44</td>
                        <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">width: 176px;<br>height: 176px;</td>
                    </tr>

                    <tr>
                        <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">size-48</td>
                        <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">width: 192px;<br>height: 192px;</td>
                    </tr>
                    <tr>
                        <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">size-52</td>
                        <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">width: 208px;<br>height: 208px;</td>
                    </tr>
                    <tr>
                        <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">size-56</td>
                        <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">width: 224px;<br>height: 224px;</td>
                    </tr>

                    <tr>
                        <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">size-60</td>
                        <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">width: 240px;<br>height: 240px;</td>
                    </tr>
                    <tr>
                        <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">size-64</td>
                        <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">width: 256px;<br>height: 256px;</td>
                    </tr>
                    <tr>
                        <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">size-72</td>
                        <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">width: 288px;<br>height: 288px;</td>
                    </tr>

                    <tr>
                        <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">size-80</td>
                        <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">width: 320px;<br>height: 320px;</td>
                    </tr>
                    <tr>
                        <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">size-96</td>
                        <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">width: 384px;<br>height: 384px;</td>
                    </tr>

                    <tr>
                        <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">size-auto
                        </td>
                        <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">width: auto;<br>height: auto;</td>
                    </tr>
                    <tr>
                        <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">size-1/2
                        </td>
                        <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">width: 50%;<br>height: 50%;</td>
                    </tr>
                    <tr>
                        <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">size-1/3
                        </td>
                        <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">width: 33.333333%;<br>height: 33.333333%;</td>
                    </tr>
                    <tr>
                        <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">size-2/3
                        </td>
                        <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">width: 66.666667%;<br>height: 66.666667%;</td>
                    </tr>
                    <tr>
                        <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">size-1/4
                        </td>
                        <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">width: 25%;<br>height: 25%;</td>
                    </tr>
                    <tr>
                        <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">size-2/4
                        </td>
                        <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">width: 50%;<br>height: 50%;</td>
                    </tr>
                    <tr>
                        <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">size-3/4
                        </td>
                        <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">width: 75%;<br>height: 75%;</td>
                    </tr>
                    <tr>
                        <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">size-1/5
                        </td>
                        <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">width: 20%;<br>height: 20%;</td>
                    </tr>
                    <tr>
                        <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">size-2/5
                        </td>
                        <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">width: 40%;<br>height: 40%;</td>
                    </tr>

                    <tr>
                        <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">size-3/5
                        </td>
                        <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">width: 60%;<br>height: 60%;</td>
                    </tr>
                    <tr>
                        <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">size-4/5
                        </td>
                        <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">width: 80%;<br>height: 80%;</td>
                    </tr>
                    <tr>
                        <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">size-1/6
                        </td>
                        <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">width: 16.666667%;<br>height: 16.666667%;</td>
                    </tr>
                    <tr>
                        <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">size-2/6
                        </td>
                        <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">width: 33.333333%;<br>height: 33.333333%;</td>
                    </tr>

                    <tr>
                        <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">size-3/6
                        </td>
                        <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">width: 50%;<br>height: 50%;</td>
                    </tr>
                    <tr>
                        <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">size-4/6
                        </td>
                        <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">width: 66.666667%;<br>height: 66.666667%;</td>
                    </tr>
                    <tr>
                        <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">size-5/6
                        </td>
                        <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">width: 83.333333%;<br>height: 83.333333%;</td>
                    </tr>
                    <tr>
                        <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">size-1/12
                        </td>
                        <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">width: 8.333333%;<br>height: 8.333333%;</td>
                    </tr>

                    <tr>
                        <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">size-2/12
                        </td>
                        <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">width: 16.666667%;<br>height: 16.666667%;</td>
                    </tr>
                    <tr>
                        <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">size-3/12
                        </td>
                        <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">width: 25%;<br>height: 25%;</td>
                    </tr>
                    <tr>
                        <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">size-4/12
                        </td>
                        <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">width: 33.333333%;<br>height: 33.333333%;</td>
                    </tr>
                    <tr>
                        <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">size-5/12
                        </td>
                        <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">width: 41.666667%;<br>height: 41.666667%;</td>
                    </tr>

                    <tr>
                        <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">size-6/12
                        </td>
                        <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">width: 50%;<br>height: 50%;</td>
                    </tr>
                    <tr>
                        <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">size-7/12
                        </td>
                        <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">width: 58.333333%;<br>height: 58.333333%;</td>
                    </tr>
                    <tr>
                        <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">size-8/12
                        </td>
                        <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">width: 66.666667%;<br>height: 66.666667%;</td>
                    </tr>
                    <tr>
                        <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">size-9/12
                        </td>
                        <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">width: 75%;<br>height: 75%;</td>
                    </tr>

                    <tr>
                        <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">size-10/12
                        </td>
                        <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">width: 83.333333%;<br>height: 83.333333%;</td>
                    </tr>
                    <tr>
                        <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">size-11/12
                        </td>
                        <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">width: 91.666667%;<br>height: 91.666667%;</td>
                    </tr>
                    <tr>
                        <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">size-full
                        </td>
                        <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">width: 100%;<br>height: 100%;</td>
                    </tr>
                    <tr>
                        <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">
                            size-screen
                        </td>
                        <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">width: 100vh;<br>height: 100vh;</td>
                    </tr>
                    <tr>
                        <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">
                            size-min
                        </td>
                        <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">width: min-content;<br>height: min-content;</td>
                    </tr>
                    <tr>
                        <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">
                            size-max
                        </td>
                        <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">width: max-content;<br>height: max-content;</td>
                    </tr>
                    <tr>
                        <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">
                            size-fit
                        </td>
                        <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">width: fit-content;<br>height: fit-content;</td>
                    </tr>
                    </tbody>
                </table>
                <div class="sticky bottom-0 h-px -mgt-px bg-gray-800"></div>
            </div>
        </section>

        <section class="mc-section">
            <h2 id="fixed-height" class="mgt-5 pt-6 mgb-7 text-2xl">Фиксированные размеры</h2>

            <p class="inline-block py-4 px-6 rounded-2 text-base" style="background-color: #1e293b">
                Используйте такие утилиты, как <span class="font-medium" style="color: #afaffc">size-px, size-1, size-64</span> чтобы задать элементу фиксированную ширину и высоту одновременно.
            </p>

            <div class="mgt-8 p-8 bg-gray-900 border border-gray-800 rounded-xl">
                <div class="flex justify-center gap-x-4 text-center font-mono font-bold text-sm leading-1.35">
                    <div class="flex justify-center items-center bg-blue-500 rounded-lg size-16">size-16</div>
                    <div class="flex justify-center items-center bg-blue-500 rounded-lg size-20">size-20</div>
                    <div class="flex justify-center items-center bg-blue-500 rounded-lg size-24">size-24</div>
                    <div class="flex justify-center items-center bg-blue-500 rounded-lg size-32">size-32</div>
                    <div class="flex justify-center items-center bg-blue-500 rounded-lg size-40">size-40</div>
                </div>
            </div>

            <div class="relative mgt-4">
                <div class="editor editor-readonly-js rounded-lg" data-lang="html" data-theme="tomorrow_night_blue" style="height:132px">
<div class="size-16 ...">size-16</div>
<div class="size-20 ...">size-20</div>
<div class="size-24 ...">size-24</div>
<div class="size-32 ...">size-32</div>
<div class="size-40 ...">size-40</div>
                </div>
            </div>
        </section>

        <section class="mc-section">
            <h2 id="full-height" class="mgt-5 pt-6 mgb-7 text-2xl">Полная высота и ширина</h2>

            <div class="mgt-8 p-8 bg-gray-900 border border-gray-800 rounded-xl">
                <div class="h-56 bg-gray-800 p-2">
                    <div class="size-full flex items-center justify-center px-4 py-2 text-base bg-blue-500 rounded-lg">size-full</div>
                </div>
            </div>

            <p class="inline-block py-4 px-6 rounded-2 text-base" style="background-color: #1e293b">
                Используйте <span class="font-medium" style="color: #afaffc">size-full</span> для установки ширины и высоты
                элемента, равных 100% ширины и высоты родительского контейнера.
            </p>

            <div class="relative mgt-4">
                <div class="editor editor-readonly-js rounded-lg" data-lang="html" data-theme="tomorrow_night_blue" style="height:92px">
<div class="h-56 p-2">
    <div class="size-full">size-full</div>
</div>
                </div>
            </div>
        </section>

        <section class="mc-section">
            <h2 id="size-reset" class="mgt-5 pt-6 mgb-7 text-2xl">Сброс размера</h2>

            <p class="inline-block py-4 px-6 rounded-2 text-base" style="background-color: #1e293b">
                Используйте <span class="font-medium" style="color: #afaffc">size-auto</span> для установки ширины и высоты
                элемента, равных 100% ширины и высоты родительского контейнера.
            </p>

            <div class="relative mgt-4">
                <div class="editor editor-readonly-js rounded-lg" data-lang="html" data-theme="tomorrow_night_blue" style="height:92px">
<div class="size-full md:size-auto">
    <!-- ... -->
</div>
                </div>
            </div>
        </section>

        <section class="mc-section">
            <h2 id="percentage-heights" class="mgt-5 pt-6 mgb-7 text-2xl">Процент высоты</h2>

            <p class="inline-block py-4 px-6 rounded-2 text-base" style="background-color: #1e293b">
                Используйте такие утилиты, как <span class="font-medium" style="color: #afaffc">size-1/2, size-2/5, size-1/3</span> чтобы задать одновременно ширину и высоту в процентах.
            </p>

            <div class="mgt-8 p-8 bg-gray-900 border border-gray-800 rounded-xl">
                <div class="flex justify-center h-96 bg-gray-800 p-2 items-center gap-x-4 text-center font-mono font-bold text-sm leading-1.35">
                    <div class="size-1/2 flex items-center justify-center px-4 py-2 text-base bg-blue-500 rounded-lg">
                        size-1/2
                    </div>
                </div>
            </div>

            <div class="relative mgt-4">
                <div class="editor editor-readonly-js rounded-lg" data-lang="html" data-theme="tomorrow_night_blue" style="height:92px">
<div class="flex justify-center items-center h-96 ...">
    <div class="size-1/2 ...">size-1/2</div>
</div>
                </div>
            </div>
        </section>

        <section class="mc-section">
            <h2 id="hover-focus-and-other-states" class="mgt-5 pt-6 mgb-7 text-2xl">Наведение, фокус и другие состояния</h2>

            <p class="inline-block py-4 px-6 rounded-2 text-base" style="background-color: #1e293b">
                Classes-v2 позволяет вам условно применять классы утилит в разных состояниях с помощью модификаторов.
                Например, используйте <span class="font-medium" style="color: #afaffc">hover:size-full</span> для применения <span class="font-medium" style="color: #afaffc">size-full</span> утилиты только при наведении.
            </p>

            <div class="relative mgt-4">
                <div class="editor editor-readonly-js rounded-lg" data-lang="html" data-theme="tomorrow_night_blue" style="height:95px">
<div class="size-48 hover:size-full">
    <!-- ... -->
</div>
                </div>
            </div>
        </section>

        <section class="mc-section">
            <h2 id="media-queries" class="mgt-5 pt-6 mgb-7 text-2xl">Модификаторы медиа-запросов</h2>

            <p class="inline-block py-4 px-6 rounded-2 text-base" style="background-color: #1e293b">
                Вы также можете использовать модификаторы медиа-запросов. Например, используйте <span class="font-medium" style="color: #afaffc">md:size-full</span>, чтобы
                применить <span class="font-medium" style="color: #afaffc">size-full</span> утилиту только на экранах среднего размера и выше.
            </p>

            <div class="relative mgt-4">
                <div class="editor editor-readonly-js rounded-lg" data-lang="html" data-theme="tomorrow_night_blue" style="height:95px">
<div class="size-48 md:size-full">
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
<div class="size-359 size-23/323"></div>

<div class="size-1234 size-359/1000"></div>

<div class="size-930 size-39/100"></div>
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
<div class="size-[calc(100%-50px)]">
    <!-- ... -->
</div>

<div class="size-[calc(120px/2*100)]">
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
<div class="!size-350 sm:size-400 md:size-500 lg:size-600 xl:size-900">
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