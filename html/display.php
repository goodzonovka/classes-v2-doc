<?php
$title = 'Display';

ob_start();
?>

    <h2 id="display" class="mc-title pb-2.5 text-5xl leading-1.35 border-b-1 border-solid border-gray-800"
        style="color: #afaffc">Display</h2>

    <div class="mc-sections">

        <section class="mc-section">
            <h2 id="quick-reference" class="invisible h-0 whitespace-nowrap">Краткая справка</h2>

            <p class="inline-block mgt-6 py-4 px-6 rounded-2 text-base" style="background-color: #1e293b">
                Утилиты для управления типом отображения элемента.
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
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap">block</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre">display: block;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inline-block</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">display: inline-block;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inline</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">display: inline;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">flex</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">display: flex;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inline-flex</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">display: inline-flex;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">table</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">display: table;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inline-table</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">display: inline-table;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">table-caption</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">display: table-caption;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">table-cell</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">display: table-cell;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">table-column</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">display: table-column;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">table-column-group</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">display: table-column-group;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">table-footer-group</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">display: table-footer-group;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">table-header-group</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">display: table-header-group;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">table-row-group</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">display: table-row-group;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">table-row-line</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">display: table-row;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">flow-root</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">display: flow-root;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">grid</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">display: grid;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inline-grid</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">display: inline-grid;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">contents</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">display: contents;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">list-item</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">display: list-item;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">hidden</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">display: none;</td>
                        </tr>
                    </tbody>
                </table>
                <div class="sticky bottom-0 h-px -mgt-px bg-gray-800"></div>
            </div>
        </section>

        <section class="mc-section">
            <h2 id="block-and-inline" class="mgt-5 pt-6 mgb-7 text-2xl">Блочные и строчные элементы</h2>

            <p class="inline-block py-4 px-6 rounded-2 text-base" style="background-color: #1e293b">
                Используйте утилиты <span class="font-medium" style="color: #afaffc">inline</span>,
                <span class="font-medium" style="color: #afaffc">inline-block</span> и
                <span class="font-medium" style="color: #afaffc">block</span>, чтобы управлять потоком текста и элементов.
            </p>

            <div class="mgt-8 bg-gray-900 border border-gray-800 rounded-xl">
                <div class="mgx-auto p-4 text-base text-gray-300 leading-1.8 bg-gray-800 max-w-83.5">
                    When controlling the flow of text, using the CSS property
                    <div class="inline bg-gray-220 font-bold text-white bg-gray-500 font-mono rounded">display: inline</div>
                    will cause the text inside the element to wrap normally.
                    <br><br>

                    While using the property
                    <div class="inline-block bg-gray-220 font-bold text-white bg-gray-500 font-mono rounded">display: inline-block</div>
                    will wrap the element to prevent the text inside from extending beyond its parent.
                    <br><br>

                    Lastly, using the property
                    <div class="block bg-gray-220 font-bold text-white bg-gray-500 font-mono rounded">display: block</div>
                    will put the element on its own line and fill its parent.
                </div>
            </div>

            <div class="relative mgt-4">
                <div class="editor editor-readonly-js rounded-lg" data-lang="html" data-theme="tomorrow_night_blue" style="height:282px">
<div>
    When controlling the flow of text, using the CSS property
    <span class="inline">display: inline</span>
    will cause the text inside the element to wrap normally.

    While using the property
    <span class="inline-block">display: inline-block</span>
    will wrap the element to prevent the text inside from extending beyond its parent.

    Lastly, using the property
    <span class="block">display: block</span>
    will put the element on its own line and fill its parent.
</div>
                </div>
            </div>
        </section>

        <section class="mc-section">
            <h2 id="flow-root" class="mgt-5 pt-6 mgb-7 text-2xl">Flow Root</h2>

            <p class="inline-block py-4 px-6 rounded-2 text-base" style="background-color: #1e293b">
                Используйте утилиту <span class="font-medium" style="color: #afaffc">flow-root</span>, чтобы создать блочный элемент с собственным контекстом блочной форматировки.
            </p>

            <div class="mgt-8 bg-gray-900 border border-gray-800 rounded-xl">
                <div class="mgx-auto max-w-80 p-4 text-base leading-1.8 text-gray-300 bg-gray-800">
                    <div class="flow-root mgb-0.5 bg-gray-700">
                        <div class="mgy-4 bg-gray-800">
                            Well, let me tell you something, funny boy. Y'know that little stamp, the one that says
                            "New York Public Library"? Well that may not mean anything to you, but that means
                            a lot to me. One whole hell of a lot.
                        </div>
                    </div>

                    <div class="flow-root mgt-0.5 bg-gray-700">
                        <div class="mgy-4 bg-gray-800">
                            Sure, go ahead, laugh if you want to. I've seen your type before: Flashy, making the scene,
                            flaunting convention. Yeah, I know what you're thinking. What's this guy making such
                            a big stink about old library books? Well, let me give you a hint, junior.
                        </div>
                    </div>
                </div>
            </div>

            <div class="relative mgt-4">
                <div class="editor editor-readonly-js rounded-lg" data-lang="html" data-theme="tomorrow_night_blue" style="height:187px">
<div class="p-4">
    <div class="flow-root ...">
        <div class="my-4 ...">Well, let me tell you something, ...</div>
    </div>
    <div class="flow-root ...">
        <div class="my-4 ...">Sure, go ahead, laugh if you want...</div>
    </div>
</div>
                </div>
            </div>
        </section>

        <section class="mc-section">
            <h2 id="flex" class="mgt-5 pt-6 mgb-7 text-2xl">Flex</h2>

            <p class="inline-block py-4 px-6 rounded-2 text-base" style="background-color: #1e293b">
                Используйте утилиту <span class="font-medium" style="color: #afaffc">flex</span>, чтобы создать блочный flex-контейнер.
            </p>

            <div class="mgt-8 bg-gray-900 border border-gray-800 rounded-xl">
                <div class="mgx-auto max-w-80 p-4 text-base leading-1.5 bg-gray-800">
                   <div class="flex items-center gap-4 p-4">
                       <img src="https://images.unsplash.com/photo-1501196354995-cbb51c65aaea?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=facearea&facepad=4&w=256&h=256&q=80" class="w-12 h-12 rounded-full" alt="">
                       <div class="flex flex-col">
                           <strong class="text-gray-100 font-medium">Andrew Alfred</strong>
                           <span class="text-gray-400 font-medium">Technical advisor</span>
                       </div>
                   </div>
                </div>
            </div>

            <div class="relative mgt-4">
                <div class="editor editor-readonly-js rounded-lg" data-lang="html" data-theme="tomorrow_night_blue" style="height:168px">
<div class="flex items-center">
    <img src="path/to/image.jpg">
    <div>
        <strong>Andrew Alfred</strong>
        <span>Technical advisor</span>
    </div>
</div>
                </div>
            </div>
        </section>

        <section class="mc-section">
            <h2 id="inline-flex" class="mgt-5 pt-6 mgb-7 text-2xl">Inline Flex</h2>

            <p class="inline-block py-4 px-6 rounded-2 text-base" style="background-color: #1e293b">
                Используйте утилиту <span class="font-medium" style="color: #afaffc">inline-flex</span>, чтобы создать строчный flex-контейнер, который размещается в потоке текста.
            </p>

            <div class="mgt-8 bg-gray-900 border border-gray-800 rounded-xl">
                <p class="mgx-auto max-w-128 p-4 text-base leading-1.5 text-gray-300 bg-gray-800">
                    Today I spent most of the day researching ways to take advantage of the fact that bottles can be returned for 10 cents in Michigan, but only 5 cents here.
                    <span class="mgl-1 inline-flex items-baseline">
                        <img src="https://images.unsplash.com/photo-1501196354995-cbb51c65aaea?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=facearea&facepad=4&w=256&h=256&q=80"
                             class="self-center w-5 h-5 rounded-full mgr-1" alt="">
                        <span class="font-medium text-gray-100">Kramer</span>
                    </span>
                    keeps telling me there is no way to make it work, that he has run the numbers on every possible approach, but I just have to believe there's a way to make it work, there's simply too much opportunity here.
                </p>
            </div>

            <div class="relative mgt-4">
                <div class="editor editor-readonly-js rounded-lg" data-lang="html" data-theme="tomorrow_night_blue" style="height:188px">
<p>
    Today I spent most of the day researching ways to ...
    <span class="inline-flex items-baseline">
        <img src="path/to/image.jpg" alt="" class="self-center w-5 h-5 rounded-full mx-1" />
        <span>Kramer</span>
    </span>
    keeps telling me there is no way to make it work, that ...
</p>
                </div>
            </div>
        </section>

        <section class="mc-section">
            <h2 id="grid" class="mgt-5 pt-6 mgb-7 text-2xl">Grid</h2>

            <p class="inline-block py-4 px-6 rounded-2 text-base" style="background-color: #1e293b">
                Используйте утилиту <span class="font-medium" style="color: #afaffc">grid</span>, чтобы создать контейнер-сетку (grid-контейнер).
            </p>

            <div class="mgt-8 p-8 bg-gray-900 border border-gray-800 rounded-xl">
                <div class="grid grid-cols-3 grid-rows-3 gap-4 font-mono font-bold text-sm text-center leading-1.5 bg-gray-800">
                    <div class="p-4 bg-blue-500 rounded-lg">01</div>
                    <div class="p-4 bg-blue-500 rounded-lg">02</div>
                    <div class="p-4 bg-blue-500 rounded-lg">03</div>
                    <div class="p-4 bg-blue-500 rounded-lg">04</div>
                    <div class="p-4 bg-blue-500 rounded-lg">05</div>
                    <div class="p-4 bg-blue-500 rounded-lg">06</div>
                    <div class="p-4 bg-blue-500 rounded-lg">07</div>
                    <div class="p-4 bg-blue-500 rounded-lg">08</div>
                    <div class="p-4 bg-blue-500 rounded-lg">09</div>
                </div>
            </div>

            <div class="relative mgt-4">
                <div class="editor editor-readonly-js rounded-lg" data-lang="html" data-theme="tomorrow_night_blue" style="height:94px">
<div class="grid gap-4 grid-cols-3 grid-rows-3">
    <!-- ... -->
</div>
                </div>
            </div>
        </section>

        <section class="mc-section">
            <h2 id="inline-grid" class="mgt-5 pt-6 mgb-7 text-2xl">Inline Grid</h2>

            <p class="inline-block py-4 px-6 rounded-2 text-base" style="background-color: #1e293b">
                Используйте утилиту <span class="font-medium" style="color: #afaffc">inline-grid</span>, чтобы создать строчный grid-контейнер.
            </p>

            <div class="mgt-8 p-8 bg-gray-900 border border-gray-800 rounded-xl">
                <div class="space-x-3 overflow-x-auto w-full font-mono font-bold text-sm leading-1.5">
                    <div class="inline-grid grid-cols-3 gap-4 rounded-lg text-center bg-gray-700">
                        <div class="p-4 w-14 h-14 bg-blue-500 rounded-lg">01</div>
                        <div class="p-4 w-14 h-14 bg-blue-500 rounded-lg">02</div>
                        <div class="p-4 w-14 h-14 bg-blue-500 rounded-lg">03</div>
                        <div class="p-4 w-14 h-14 bg-blue-500 rounded-lg">04</div>
                        <div class="p-4 w-14 h-14 bg-blue-500 rounded-lg">05</div>
                        <div class="p-4 w-14 h-14 bg-blue-500 rounded-lg">06</div>
                    </div>

                    <div class="inline-grid grid-cols-3 gap-4 rounded-lg text-center bg-gray-700">
                        <div class="p-4 w-14 h-14 bg-blue-500 rounded-lg">01</div>
                        <div class="p-4 w-14 h-14 bg-blue-500 rounded-lg">02</div>
                        <div class="p-4 w-14 h-14 bg-blue-500 rounded-lg">03</div>
                        <div class="p-4 w-14 h-14 bg-blue-500 rounded-lg">04</div>
                        <div class="p-4 w-14 h-14 bg-blue-500 rounded-lg">05</div>
                        <div class="p-4 w-14 h-14 bg-blue-500 rounded-lg">06</div>
                    </div>
                </div>
            </div>

            <div class="relative mgt-4">
                <div class="editor editor-readonly-js rounded-lg" data-lang="html" data-theme="tomorrow_night_blue" style="height:340px">
<span class="inline-grid grid-cols-3 gap-4">
    <span>01</span>
    <span>02</span>
    <span>03</span>
    <span>04</span>
    <span>05</span>
    <span>06</span>
</span>
<span class="inline-grid grid-cols-3 gap-4">
    <span>01</span>
    <span>02</span>
    <span>03</span>
    <span>04</span>
    <span>05</span>
    <span>06</span>
</span>
                </div>
            </div>
        </section>

        <section class="mc-section">
            <h2 id="contents" class="mgt-5 pt-6 mgb-7 text-2xl">Contents</h2>

            <p class="inline-block py-4 px-6 rounded-2 text-base" style="background-color: #1e293b">
                Используйте утилиту <span class="font-medium" style="color: #afaffc">contents</span>, чтобы создать «фантомный» контейнер,
                чьи дочерние элементы ведут себя как прямые потомки родительского элемента.
            </p>

            <div class="mgt-8 p-8 bg-gray-900 border border-gray-800 rounded-xl">
                <div class="flex gap-4 font-mono font-bold text-sm leading-1.5 bg-gray-700 text-center">
                    <div class="flex-1 p-4 bg-blue-500 rounded-lg">01</div>
                    <div class="contents">
                        <div class="flex-1 p-4 bg-blue-500 rounded-lg">02</div>
                        <div class="flex-1 p-4 bg-blue-500 rounded-lg">03</div>
                    </div>
                    <div class="flex-1 p-4 bg-blue-500 rounded-lg">04</div>
                </div>
            </div>

            <div class="relative mgt-4">
                <div class="editor editor-readonly-js rounded-lg" data-lang="html" data-theme="tomorrow_night_blue" style="height:190px">
<div class="flex ...">
    <div class="flex-1 ...">01</div>
    <div class="contents">
        <div class="flex-1 ...">02</div>
        <div class="flex-1 ...">03</div>
    </div>
    <div class="flex-1 ...">04</div>
</div>
                </div>
            </div>
        </section>

        <section class="mc-section">
            <h2 id="table" class="mgt-5 pt-6 mgb-7 text-2xl">Table</h2>

            <p class="inline-block py-4 px-6 rounded-2 text-base" style="background-color: #1e293b">
                Используйте утилиту <span class="font-medium" style="color: #afaffc">contents</span>, чтобы создать «фантомный» контейнер,
                чьи дочерние элементы ведут себя как прямые потомки родительского элемента.
                Используйте утилиты <span class="font-medium" style="color: #afaffc">table</span>, <span class="font-medium" style="color: #afaffc">table-row-line</span>,
                <span class="font-medium" style="color: #afaffc">table-cell</span>, <span class="font-medium" style="color: #afaffc">table-caption</span>,
                <span class="font-medium" style="color: #afaffc">table-column</span>, <span class="font-medium" style="color: #afaffc">table-column-group</span>,
                <span class="font-medium" style="color: #afaffc">table-header-group</span>, <span class="font-medium" style="color: #afaffc">table-row-group</span>
                и <span class="font-medium" style="color: #afaffc">table-footer-group</span>,
                чтобы создать элементы, которые ведут себя как соответствующие элементы таблицы.
            </p>

            <div class="mgt-8 bg-gray-900 border border-gray-800 rounded-xl">
                <div class="overflow-hidden mgy-8 text-sm leading-1.5">

                    <div class="table border-collapse table-auto w-full">
                        <div class="table-header-group">
                            <div class="table-row-line">
                                <div class="table-cell border-b border-gray-600 font-medium pr-4 pl-8 pb-3 text-gray-100 text-left">Song</div>
                                <div class="table-cell border-b border-gray-600 font-medium p-4 pt-0 pb-3 text-gray-100 text-left">Artist</div>
                                <div class="table-cell border-b border-gray-600 font-medium pl-4 pr-8 pb-3 text-gray-100 text-left">Year</div>
                            </div>
                        </div>

                        <div class="table-row-group bg-gray-800">
                            <div class="table-row-line">
                                <div class="table-cell border-b border-gray-700 p-4 pl-8 text-gray-300">The Sliding Mr. Bones (Next Stop, Pottersville)</div>
                                <div class="table-cell border-b border-gray-700 p-4 text-gray-300">Malcolm Lockyer</div>
                                <div class="table-cell border-b border-gray-700 p-4 pr-8 text-gray-300">1961</div>
                            </div>
                        </div>

                        <div class="table-row-group bg-gray-800">
                            <div class="table-row-line">
                                <div class="table-cell border-b border-gray-700 p-4 pl-8 text-gray-300">Witchy Woman</div>
                                <div class="table-cell border-b border-gray-700 p-4 text-gray-300">The Eagles</div>
                                <div class="table-cell border-b border-gray-700 p-4 pr-8 text-gray-300">1972</div>
                            </div>
                        </div>

                        <div class="table-row-group bg-gray-800">
                            <div class="table-row-line">
                                <div class="table-cell border-b border-gray-700 p-4 pl-8 text-gray-300">Shining Star</div>
                                <div class="table-cell border-b border-gray-700 p-4 text-gray-300">Earth, Wind, and Fire</div>
                                <div class="table-cell border-b border-gray-700 p-4 pr-8 text-gray-300">1975</div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <div class="relative mgt-4">
                <div class="editor editor-readonly-js rounded-lg" data-lang="html" data-theme="tomorrow_night_blue" style="height:530px">
<div class="table w-full ...">
    <div class="table-header-group ...">
        <div class="table-row-line">
            <div class="table-cell text-left ...">Song</div>
            <div class="table-cell text-left ...">Artist</div>
            <div class="table-cell text-left ...">Year</div>
        </div>
    </div>
    <div class="table-row-group">
        <div class="table-row-line">
            <div class="table-cell ...">The Sliding Mr. Bones (Next Stop, Pottersville)</div>
            <div class="table-cell ...">Malcolm Lockyer</div>
            <div class="table-cell ...">1961</div>
        </div>
        <div class="table-row-line">
            <div class="table-cell ...">Witchy Woman</div>
            <div class="table-cell ...">The Eagles</div>
            <div class="table-cell ...">1972</div>
        </div>
        <div class="table-row-line">
            <div class="table-cell ...">Shining Star</div>
            <div class="table-cell ...">Earth, Wind, and Fire</div>
            <div class="table-cell ...">1975</div>
        </div>
    </div>
</div>
                </div>
            </div>
        </section>

        <section class="mc-section">
            <h2 id="hidden" class="mgt-5 pt-6 mgb-7 text-2xl">Hidden</h2>

            <p class="inline-block py-4 px-6 rounded-2 text-base" style="background-color: #1e293b">
                Используйте <span class="font-medium" style="color: #afaffc">hidden</span>, чтобы установить для элемента
                <span class="font-medium" style="color: #afaffc">display: none</span>
                и полностью убрать его из макета страницы (в отличие от <span class="font-medium" style="color: #afaffc">invisible</span>,
                который делает элемент невидимым, но сохраняет его место в макете).
            </p>

            <div class="mgt-8 p-8 bg-gray-900 border border-gray-800 rounded-xl">
                <div class="flex gap-4 font-mono font-bold text-sm leading-1.8 text-center bg-gray-800 rounded-xl">
                    <div class="hidden p-4 w-14 h-14 bg-blue-500 rounded-lg">01</div>
                    <div class="p-4 w-14 h-14 bg-blue-500 rounded-lg">02</div>
                    <div class="p-4 w-14 h-14 bg-blue-500 rounded-lg">03</div>
                </div>
            </div>

            <div class="relative mgt-4">
                <div class="editor editor-readonly-js rounded-lg" data-lang="html" data-theme="tomorrow_night_blue" style="height:130px">
<div class="flex ...">
    <div class="hidden ...">01</div>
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
                Например, используйте <span class="font-medium" style="color: #afaffc">hover:inline-flex</span> для применения <span class="font-medium" style="color: #afaffc">inline-flex</span> утилиты только при наведении.
            </p>

            <div class="relative mgt-4">
                <div class="editor editor-readonly-js rounded-lg" data-lang="html" data-theme="tomorrow_night_blue" style="height:95px">
<div class="flex hover:inline-flex">
    <!-- ... -->
</div>
                </div>
            </div>
        </section>

            <section class="mc-section">
                <h2 id="media-queries" class="mgt-5 pt-6 mgb-7 text-2xl">Модификаторы медиа-запросов</h2>

                <p class="inline-block py-4 px-6 rounded-2 text-base" style="background-color: #1e293b">
                    Вы также можете использовать модификаторы медиа-запросов. Например, используйте <span class="font-medium" style="color: #afaffc">md:inline-flex</span>, чтобы
                    применить <span class="font-medium" style="color: #afaffc">inline-flex</span> утилиту только на экранах среднего размера и выше.
                </p>

                <div class="relative mgt-4">
                    <div class="editor editor-readonly-js rounded-lg" data-lang="html" data-theme="tomorrow_night_blue" style="height:95px">
<div class="flex md:inline-flex">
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