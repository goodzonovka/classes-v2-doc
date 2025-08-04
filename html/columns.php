<?php
$title = 'Columns';

ob_start();
?>

    <h2 id="columns" class="mc-title pb-2.5 text-5xl leading-1.35 border-b-1 border-solid border-gray-800"
        style="color: #afaffc">Columns</h2>

    <div class="mc-sections">

        <section class="mc-section">
            <h2 id="quick-reference" class="invisible h-0 whitespace-nowrap">Краткая справка</h2>

            <p class="inline-block mgt-6 py-4 px-6 rounded-2 text-base" style="background-color: #1e293b">
                Утилиты для управления количеством колонок внутри элемента.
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
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap">columns-1</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre">columns: 1;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">columns-2</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">columns: 2;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">columns-3</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">columns: 3;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">columns-4</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">columns: 4;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">columns-5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">columns: 5;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">columns-6</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">columns: 6;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">columns-7</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">columns: 7;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">columns-8</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">columns: 8;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">columns-9</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">columns: 9;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">columns-10</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">columns: 10;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">columns-11</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">columns: 11;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">columns-12</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">columns: 12;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">columns-auto</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">columns: auto;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">columns-3xs</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">columns: 256px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">columns-2xs</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">columns: 288px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">columns-xs</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">columns: 320px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">columns-sm</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">columns: 384px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">columns-md</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">columns: 448px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">columns-lg</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">columns: 512px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">columns-xl</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">columns: 576px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">columns-2xl</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">columns: 672px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">columns-3xl</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">columns: 768px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">columns-4xl</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">columns: 896px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">columns-5xl</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">columns: 1024px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">columns-6xl</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">columns: 1152px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">columns-7xl</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">columns: 1280px;</td>
                        </tr>
                    </tbody>
                </table>
                <div class="sticky bottom-0 h-px -mgt-px bg-gray-800"></div>
            </div>
        </section>

        <section class="mc-section">
            <h2 id="adding-based-on-column-count" class="mgt-5 pt-6 mgb-7 text-2xl">Добавление на основе количества колонок</h2>

            <p class="inline-block py-4 px-6 rounded-2 text-base" style="background-color: #1e293b">
                Используйте утилиты, такие как <span class="font-medium" style="color: #afaffc">columns-2</span>
                и <span class="font-medium" style="color: #afaffc">columns-3</span>, чтобы задать количество колонок для
                содержимого внутри элемента. Ширина колонок будет автоматически подстраиваться под указанное количество.
            </p>

            <div class="mgt-8 p-8 bg-gray-900 border border-gray-800 overflow-auto rounded-xl">
                <div class="relative">
                    <div class="absolute inset-0 -top-8 -bottom-8 grid grid-cols-1 sm:grid-cols-3 gap-8">
                        <div class="bg-gray-800 w-full h-full"></div>
                        <div class="hidden sm:!block bg-gray-800 w-full h-full"></div>
                        <div class="hidden sm:!block bg-gray-800 w-full h-full"></div>
                    </div>

                    <div class="relative columns-1 sm:columns-3 gap-8">
                        <img class="w-full object-cover aspect-video rounded-lg" src="https://images.unsplash.com/photo-1454496522488-7a8e488e8606?ixlib=rb-1.2.1&amp;ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&amp;auto=format&amp;fit=crop&amp;w=2952&amp;q=80">

                        <img class="w-full object-cover aspect-square rounded-lg mgt-8" src="https://images.unsplash.com/photo-1434394354979-a235cd36269d?ixlib=rb-1.2.1&amp;ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&amp;auto=format&amp;fit=crop&amp;w=2902&amp;q=80">

                        <img class="w-full object-cover aspect-square rounded-lg mgt-8" src="https://images.unsplash.com/photo-1491904768633-2b7e3e7fede5?ixlib=rb-1.2.1&amp;ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&amp;auto=format&amp;fit=crop&amp;w=3131&amp;q=80">

                        <img class="w-full object-cover aspect-square rounded-lg mgt-8 sm:mgt-0" src="https://images.unsplash.com/photo-1463288889890-a56b2853c40f?ixlib=rb-1.2.1&amp;ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&amp;auto=format&amp;fit=crop&amp;w=3132&amp;q=80">

                        <img class="w-full object-cover aspect-video rounded-lg hidden sm:!block mgt-8" src="https://images.unsplash.com/photo-1611605645802-c21be743c321?ixlib=rb-1.2.1&amp;ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&amp;auto=format&amp;fit=crop&amp;w=2940&amp;q=80">

                        <img class="w-full object-cover aspect-square rounded-lg hidden sm:!block mgt-8" src="https://images.unsplash.com/photo-1498603993951-8a027a8a8f84?ixlib=rb-1.2.1&amp;ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&amp;auto=format&amp;fit=crop&amp;w=2936&amp;q=80">

                        <img class="w-full object-cover aspect-square rounded-lg hidden sm:!block mgt-8 sm:mgt-0" src="https://images.unsplash.com/photo-1526400473556-aac12354f3db?ixlib=rb-1.2.1&amp;ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&amp;auto=format&amp;fit=crop&amp;w=2940&amp;q=80">

                        <img class="w-full object-cover aspect-square rounded-lg hidden sm:!block mgt-8" src="https://images.unsplash.com/photo-1617369120004-4fc70312c5e6?ixlib=rb-1.2.1&amp;ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&amp;auto=format&amp;fit=crop&amp;w=1587&amp;q=80">

                        <img class="w-full object-cover aspect-video rounded-lg hidden sm:!block mgt-8" src="https://images.unsplash.com/photo-1518892096458-a169843d7f7f?ixlib=rb-1.2.1&amp;ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&amp;auto=format&amp;fit=crop&amp;w=2940&amp;q=80">
                    </div>
                </div>
            </div>

            <div class="relative mgt-4">
                <div class="editor editor-readonly-js rounded-lg" data-lang="html" data-theme="tomorrow_night_blue" style="height:130px">
<div class="columns-3 ...">
    <img class="w-full aspect-video ..." src="..." />
    <img class="w-full aspect-square ..." src="..." />
    <!-- ... -->
</div>
                </div>
            </div>
        </section>

        <section class="mc-section">
            <h2 id="adding-based-on-column-width" class="mgt-5 pt-6 mgb-7 text-2xl">Добавление на основе ширины колонок</h2>

            <div class="flex flex-col gap-y-2 py-4 px-6 rounded-2" style="background-color: #1e293b">
                <p class="text-base">
                    Используйте утилиты, такие как <span class="font-medium" style="color: #afaffc">columns-xs</span>
                    и <span class="font-medium" style="color: #afaffc">columns-sm</span>, чтобы задать идеальную ширину колонок для
                    содержимого внутри элемента — при этом количество колонок будет автоматически подстраиваться
                    под указанную ширину.
                </p>
                <p class="text-base">
                    Эта шкала "футболок" (t-shirt scale) соответствует шкале max-width, но дополнена значениями
                    <span class="font-medium" style="color: #afaffc">2xs</span> и <span class="font-medium" style="color: #afaffc">3xs</span>,
                    так как для некоторых случаев может потребоваться более узкая ширина колонок.
                </p>
            </div>

            <div class="mgt-8 p-8 bg-gray-900 border border-gray-800 overflow-auto rounded-xl">
                <div class="relative">
                    <div class="relative columns-3xs space-y-8 gap-8">
                        <img class="w-full object-cover rounded-lg aspect-video" src="https://images.unsplash.com/photo-1454496522488-7a8e488e8606?ixlib=rb-1.2.1&amp;ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&amp;auto=format&amp;fit=crop&amp;w=2952&amp;q=80">
                        <img class="w-full object-cover rounded-lg aspect-square" src="https://images.unsplash.com/photo-1434394354979-a235cd36269d?ixlib=rb-1.2.1&amp;ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&amp;auto=format&amp;fit=crop&amp;w=2902&amp;q=80">
                        <img class="w-full object-cover rounded-lg hidden sm:!block aspect-square" src="https://images.unsplash.com/photo-1491904768633-2b7e3e7fede5?ixlib=rb-1.2.1&amp;ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&amp;auto=format&amp;fit=crop&amp;w=3131&amp;q=80">
                        <img class="w-full object-cover rounded-lg hidden sm:!block aspect-video" src="https://images.unsplash.com/photo-1463288889890-a56b2853c40f?ixlib=rb-1.2.1&amp;ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&amp;auto=format&amp;fit=crop&amp;w=3132&amp;q=80">
                    </div>
                </div>
            </div>

            <div class="relative mgt-4">
                <div class="editor editor-readonly-js rounded-lg" data-lang="html" data-theme="tomorrow_night_blue" style="height:130px">
<div class="columns-3xs ...">
    <img class="w-full aspect-video ..." src="..." />
    <img class="w-full aspect-square ..." src="..." />
    <!-- ... -->
</div>
                </div>
            </div>
        </section>

        <section class="mc-section">
            <h2 id="setting-the-column-gap" class="mgt-5 pt-6 mgb-7 text-2xl">Установка промежутка между колонками</h2>

            <p class="inline-block py-4 px-6 rounded-2 text-base" style="background-color: #1e293b">
                Чтобы задать расстояние между колонками, используйте утилиты <span class="font-medium" style="color: #afaffc">gap-x-*</span>.
            </p>

            <div class="mgt-8 p-8 bg-gray-900 border border-gray-800 overflow-auto rounded-xl">
                <div class="relative">
                    <div class="absolute inset-0 -top-8 -bottom-8 grid grid-cols-1 sm:grid-cols-3 gap-8">
                        <div class="bg-gray-800 w-full h-full"></div>
                        <div class="hidden sm:!block bg-gray-800 w-full h-full"></div>
                        <div class="hidden sm:!block bg-gray-800 w-full h-full"></div>
                    </div>

                    <div class="relative columns-1 sm:columns-3 gap-8">
                        <img class="w-full object-cover rounded-lg aspect-video" src="https://images.unsplash.com/photo-1454496522488-7a8e488e8606?ixlib=rb-1.2.1&amp;ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&amp;auto=format&amp;fit=crop&amp;w=2952&amp;q=80">

                        <img class="w-full object-cover rounded-lg aspect-square mgt-8" src="https://images.unsplash.com/photo-1434394354979-a235cd36269d?ixlib=rb-1.2.1&amp;ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&amp;auto=format&amp;fit=crop&amp;w=2902&amp;q=80">

                        <img class="w-full object-cover rounded-lg aspect-square mgt-8" src="https://images.unsplash.com/photo-1491904768633-2b7e3e7fede5?ixlib=rb-1.2.1&amp;ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&amp;auto=format&amp;fit=crop&amp;w=3131&amp;q=80">

                        <img class="w-full object-cover rounded-lg aspect-square mgt-8 sm:mgt-0 hidden sm:!block" src="https://images.unsplash.com/photo-1463288889890-a56b2853c40f?ixlib=rb-1.2.1&amp;ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&amp;auto=format&amp;fit=crop&amp;w=3132&amp;q=80">

                        <img class="w-full object-cover rounded-lg aspect-video mgt-8 hidden sm:!block" src="https://images.unsplash.com/photo-1611605645802-c21be743c321?ixlib=rb-1.2.1&amp;ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&amp;auto=format&amp;fit=crop&amp;w=2940&amp;q=80">

                        <img class="w-full object-cover rounded-lg aspect-square mgt-8 hidden sm:!block" src="https://images.unsplash.com/photo-1498603993951-8a027a8a8f84?ixlib=rb-1.2.1&amp;ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&amp;auto=format&amp;fit=crop&amp;w=2936&amp;q=80">

                        <img class="w-full object-cover rounded-lg aspect-square mgt-8 sm:mgt-0 hidden sm:!block" src="https://images.unsplash.com/photo-1526400473556-aac12354f3db?ixlib=rb-1.2.1&amp;ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&amp;auto=format&amp;fit=crop&amp;w=2940&amp;q=80">

                        <img class="w-full object-cover rounded-lg aspect-square mgt-8 hidden sm:!block" src="https://images.unsplash.com/photo-1617369120004-4fc70312c5e6?ixlib=rb-1.2.1&amp;ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&amp;auto=format&amp;fit=crop&amp;w=1587&amp;q=80">

                        <img class="w-full object-cover rounded-lg aspect-video mgt-8 hidden sm:!block" src="https://images.unsplash.com/photo-1518892096458-a169843d7f7f?ixlib=rb-1.2.1&amp;ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&amp;auto=format&amp;fit=crop&amp;w=2940&amp;q=80">
                    </div>
                </div>
            </div>

            <div class="relative mgt-4">
                <div class="editor editor-readonly-js rounded-lg" data-lang="html" data-theme="tomorrow_night_blue" style="height:130px">
<div class="gap-8 columns-3 ...">
    <img class="w-full aspect-video ..." src="..." />
    <img class="w-full aspect-square ..." src="..." />
    <!-- ... -->
</div>
                </div>
            </div>
        </section>

        <section class="mc-section">
            <h2 id="hover-focus-and-other-states" class="mgt-5 pt-6 mgb-7 text-2xl">Наведение, фокус и другие состояния</h2>

            <p class="inline-block py-4 px-6 rounded-2 text-base" style="background-color: #1e293b">
                Classes-v2 позволяет вам условно применять классы утилит в разных состояниях с помощью модификаторов.
                Например, используйте <span class="font-medium" style="color: #afaffc">hover:columns-3</span> для применения <span class="font-medium" style="color: #afaffc">columns-3</span> утилиты только при наведении.
            </p>

            <div class="relative mgt-4">
                <div class="editor editor-readonly-js rounded-lg" data-lang="html" data-theme="tomorrow_night_blue" style="height:95px">
<div class="columns-2 hover:columns-3">
    <!-- ... -->
</div>
                </div>
            </div>
        </section>

        <section class="mc-section">
            <h2 id="media-queries" class="mgt-5 pt-6 mgb-7 text-2xl">Модификаторы медиа-запросов</h2>

            <p class="inline-block py-4 px-6 rounded-2 text-base" style="background-color: #1e293b">
                Вы также можете использовать модификаторы медиа-запросов. Например, используйте <span class="font-medium" style="color: #afaffc">md:columns-3</span>, чтобы
                применить <span class="font-medium" style="color: #afaffc">columns-3</span> утилиту только на экранах среднего размера и выше.
            </p>

            <div class="relative mgt-4">
                <div class="editor editor-readonly-js rounded-lg" data-lang="html" data-theme="tomorrow_night_blue" style="height:95px">
<div class="columns-2 md:columns-3">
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
<div class="!columns-2 md:columns-3">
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