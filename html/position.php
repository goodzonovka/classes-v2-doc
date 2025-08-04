<?php
$title = 'Position';

ob_start();
?>

    <h2 id="position" class="mc-title pb-2.5 text-5xl leading-1.35 border-b-1 border-solid border-gray-800"
        style="color: #afaffc">Position</h2>

    <div class="mc-sections">

        <section class="mc-section">
            <h2 id="quick-reference" class="invisible h-0 whitespace-nowrap">Краткая справка</h2>

            <p class="inline-block mgt-6 py-4 px-6 rounded-2 text-base" style="background-color: #1e293b">
                Утилиты для управления тем, как элемент позиционируется в DOM.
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
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap">static</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre">display: static;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">fixed</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">display: fixed;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">absolute</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">display: absolute;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">relative</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">display: relative;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">sticky</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">display: sticky;</td>
                        </tr>
                    </tbody>
                </table>
                <div class="sticky bottom-0 h-px -mgt-px bg-gray-800"></div>
            </div>
        </section>

        <section class="mc-section">
            <h2 id="static" class="mgt-5 pt-6 mgb-7 text-2xl">Статическое позиционирование элементов</h2>

            <p class="inline-block py-4 px-6 rounded-2 text-base" style="background-color: #1e293b">
                Используйте утилиту <span class="font-medium" style="color: #afaffc">static</span>, чтобы позиционировать элемент в соответствии с обычным потоком документа.
            </p>

            <div class="mgt-8 p-8 bg-gray-900 border border-gray-800 rounded-xl">
                <div class="relative text-sm font-medium leading-1.8">
                    <div class="bg-gray-800 rounded-lg p-4">
                        <div class="static bg-gray-500 p-4 h-32">
                            <p class="text-sm text-gray-100">Static parent</p>
                            <div class="absolute bottom-0 left-0 bg-blue-500 rounded-lg p-4">
                                <p class="text-sm">Absolute child</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="relative mgt-4">
                <div class="editor editor-readonly-js rounded-lg" data-lang="html" data-theme="tomorrow_night_blue" style="height:148px">
<div class="static ...">
    <p>Static parent</p>
    <div class="absolute bottom-0 left-0 ...">
        <p>Absolute child</p>
    </div>
</div>
                </div>
            </div>
        </section>

        <section class="mc-section">
            <h2 id="relative" class="mgt-5 pt-6 mgb-7 text-2xl">Относительное позиционирование элементов</h2>

            <div class="flex flex-col gap-y-2 py-4 px-6 rounded-2" style="background-color: #1e293b">
                <p class="text-base">
                    Используйте утилиту <span class="font-medium" style="color: #afaffc">relative</span>, чтобы
                    позиционировать элемент в соответствии с обычным потоком документа.
                </p>
                <p class="text-base">
                    Любые смещения будут рассчитываться относительно нормального положения элемента, и элемент будет
                    выступать
                    в роли опорного (reference) для абсолютно позиционированных дочерних элементов.
                </p>
            </div>

            <div class="mgt-8 p-8 bg-gray-900 border border-gray-800 rounded-xl">
                <div class="relative text-sm font-medium leading-1.8">
                    <div class="bg-blue-950 rounded-lg p-4">
                        <div class="relative bg-blue-800 p-4 h-32">
                            <p class="text-sm text-gray-100">Relative parent</p>
                            <div class="absolute bottom-0 left-0 bg-blue-500 rounded-lg p-4">
                                <p class="text-sm">Absolute child</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="relative mgt-4">
                <div class="editor editor-readonly-js rounded-lg" data-lang="html" data-theme="tomorrow_night_blue" style="height:148px">
<div class="relative ...">
    <p>Relative parent</p>
    <div class="absolute bottom-0 left-0 ...">
        <p>Absolute child</p>
    </div>
</div>
                </div>
            </div>
        </section>

        <section class="mc-section">
            <h2 id="absolute" class="mgt-5 pt-6 mgb-7 text-2xl">Абсолютное позиционирование элементов</h2>

            <div class="flex flex-col gap-y-2 py-4 px-6 rounded-2" style="background-color: #1e293b">
                <p class="text-base">
                    Используйте утилиту <span class="font-medium" style="color: #afaffc">absolute</span>, чтобы разместить элемент
                    вне обычного потока документа — при этом соседние элементы будут вести себя так,
                    как будто этот элемент не существует.
                </p>
                <p class="text-base">
                    Все смещения рассчитываются относительно ближайшего родительского элемента, у которого значение
                    position отличается от <span class="font-medium" style="color: #afaffc">static</span>. Этот элемент также будет точкой отсчёта для других абсолютно позиционированных потомков.
                </p>
            </div>

            <div class="mgt-8 p-8 bg-gray-900 border border-gray-800 rounded-xl">
                <div class="space-y-8 text-sm leading-1.8 font-medium">
                    <div>
                        <p class="text-sm text-gray-300 mgb-4">With static positioning</p>

                        <div class="relative bg-blue-950 rounded-lg p-4">
                            <p class="-mgt-2 mgb-2 text-sm text-gray-100">Relative parent</p>

                            <div class="static bg-blue-800 flex flex-col p-4 h-32 justify-between">
                                <p class="text-sm text-gray-100">Static parent</p>

                                <div class="flex gap-4">
                                    <div class="bg-blue-500 rounded-lg p-4">Static child</div>
                                    <div class="bg-gray-100 text-blue-500 rounded-lg p-4">Static sibling</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div>
                        <p class="text-sm text-gray-300 mgb-4">With absolute positioning</p>

                        <div class="relative bg-blue-950 rounded-lg p-4">
                            <p class="-mgt-2 mgb-2 text-sm text-gray-100">Relative parent</p>

                            <div class="static bg-blue-800 flex flex-col p-4 h-32 justify-between">
                                <p class="text-sm text-gray-100">Static parent</p>

                                <div class="flex gap-4">
                                    <div class="absolute top-0 right-0 bg-blue-500 rounded-lg p-4">Absolute child</div>
                                    <div class="bg-gray-100 text-blue-500 rounded-lg p-4">Static sibling</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="relative mgt-4">
                <div class="editor editor-readonly-js rounded-lg" data-lang="html" data-theme="tomorrow_night_blue" style="height:186px">
<div class="static ...">
    <!-- Static parent -->
    <div class="static ..."><p>Static child</p></div>
    <div class="inline-block ..."><p>Static sibling</p></div>
    <!-- Static parent -->
    <div class="absolute ..."><p>Absolute child</p></div>
    <div class="inline-block ..."><p>Static sibling</p></div>
</div>
                </div>
            </div>
        </section>

        <section class="mc-section">
            <h2 id="fixed" class="mgt-5 pt-6 mgb-7 text-2xl">Фиксированное позиционирование элементов</h2>

            <div class="flex flex-col gap-y-2 py-4 px-6 rounded-2" style="background-color: #1e293b">
                <p class="text-base">
                    Используйте утилиту <span class="font-medium" style="color: #afaffc">fixed</span>, чтобы зафиксировать элемент
                    относительно окна браузера.
                </p>
                <p class="text-base">
                    Все смещения рассчитываются относительно области просмотра (viewport),
                    и элемент будет точкой отсчёта для абсолютно позиционированных потомков.
                </p>
            </div>

            <div class="mgt-8 bg-gray-900 border border-gray-800 rounded-xl">
                <div class="relative overflow-auto">
                    <div class="px-3">
                        <div class="relative max-w-112 mgx-auto h-80">
                            <div class="absolute top-0 left-0 right-0 px-4 py-3 flex items-center font-semibold text-sm text-gray-100 bg-gray-700-opacity-90">Contacts</div>

                            <div class="overflow-auto flex flex-col divide-y h-80 divide-gray-700 bg-gray-800">
                                <div class="flex items-center gap-4 p-4">
                                    <img src="https://images.unsplash.com/photo-1501196354995-cbb51c65aaea?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=facearea&facepad=4&w=256&h=256&q=80" class="w-12 h-12 rounded-full" alt="">
                                    <strong class="text-gray-100 text-sm font-medium">Andrew Alfred</strong>
                                </div>
                                <div class="flex items-center gap-4 p-4">
                                    <img src="https://images.unsplash.com/photo-1531123897727-8f129e1688ce?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=facearea&facepad=4&w=256&h=256&q=80" class="w-12 h-12 rounded-full" alt="">
                                    <strong class="text-gray-100 text-sm font-medium">Debra Houston</strong>
                                </div>

                                <div class="flex items-center gap-4 p-4">
                                    <img src="https://images.unsplash.com/photo-1517841905240-472988babdf9?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=facearea&facepad=4&w=256&h=256&q=80" class="w-12 h-12 rounded-full" alt="">
                                    <strong class="text-gray-100 text-sm font-medium">Jane White</strong>
                                </div>
                                <div class="flex items-center gap-4 p-4">
                                    <img src="https://images.unsplash.com/photo-1531427186611-ecfd6d936c79?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=facearea&facepad=4&w=256&h=256&q=80" class="w-12 h-12 rounded-full" alt="">
                                    <strong class="text-gray-100 text-sm font-medium">Ray Flint</strong>
                                </div>
                                <div class="flex items-center gap-4 p-4">
                                    <img src="https://images.unsplash.com/photo-1580489944761-15a19d654956?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=facearea&facepad=4&w=256&h=256&q=80" class="w-12 h-12 rounded-full" alt="">
                                    <strong class="text-gray-100 text-sm font-medium">Mindy Albrect</strong>
                                </div>
                                <div class="flex items-center gap-4 p-4">
                                    <img src="https://images.unsplash.com/photo-1492562080023-ab3db95bfbce?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=facearea&facepad=4&w=256&h=256&q=80" class="w-12 h-12 rounded-full" alt="">
                                    <strong class="text-gray-100 text-sm font-medium">David Arnold</strong>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="relative mgt-4">
                <div class="editor editor-readonly-js rounded-lg" data-lang="html" data-theme="tomorrow_night_blue" style="height:302px">
<div class="relative">
    <div class="fixed top-0 left-0 right-0">Contacts</div>
    <div>
        <div>
            <img src="..." />
            <strong>Andrew Alfred</strong>
        </div>
        <div>
            <img src="..." />
            <strong>Debra Houston</strong>
        </div>
        <!-- ... -->
    </div>
</div>
                </div>
            </div>
        </section>

        <section class="mc-section">
            <h2 id="sticky" class="mgt-5 pt-6 mgb-7 text-2xl">"Липкое" позиционирование элементов</h2>

            <div class="flex flex-col gap-y-2 py-4 px-6 rounded-2" style="background-color: #1e293b">
                <p class="text-base">
                    Используйте утилиту <span class="font-medium" style="color: #afaffc">sticky</span>, чтобы задать элементу
                    поведение, при котором он остаётся в относительном положении до достижения указанного порога,
                    после чего становится фиксированным — пока его родительский элемент не выйдет за пределы экрана.
                </p>
                <p class="text-base">
                    Все смещения рассчитываются относительно обычного положения элемента, и он будет точкой
                    отсчёта для абсолютно позиционированных потомков.
                </p>
            </div>

            <div class="mgt-8 bg-gray-900 border border-gray-800 rounded-xl">
                <div class="relative overflow-auto">
                    <div class="px-3">
                        <div class="relative max-w-112 mgx-auto h-80 bg-gray-800 overflow-auto">
                            <div class="relative">
                                <div class="sticky top-0 px-4 py-3 flex items-center font-semibold text-sm text-gray-100 bg-gray-700-opacity-90">A</div>

                                <div class="divide-y divide-gray-700">
                                    <div class="flex items-center gap-4 p-4">
                                        <img src="https://images.unsplash.com/photo-1501196354995-cbb51c65aaea?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=facearea&facepad=4&w=256&h=256&q=80" class="w-12 h-12 rounded-full" alt="">
                                        <strong class="text-gray-100 text-sm font-medium">Andrew Alfred</strong>
                                    </div>
                                    <div class="flex items-center gap-4 p-4">
                                        <img src="https://images.unsplash.com/photo-1531123897727-8f129e1688ce?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=facearea&facepad=4&w=256&h=256&q=80" class="w-12 h-12 rounded-full" alt="">
                                        <strong class="text-gray-100 text-sm font-medium">Debra Houston</strong>
                                    </div>

                                    <div class="flex items-center gap-4 p-4">
                                        <img src="https://images.unsplash.com/photo-1517841905240-472988babdf9?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=facearea&facepad=4&w=256&h=256&q=80" class="w-12 h-12 rounded-full" alt="">
                                        <strong class="text-gray-100 text-sm font-medium">Jane White</strong>
                                    </div>
                                    <div class="flex items-center gap-4 p-4">
                                        <img src="https://images.unsplash.com/photo-1531427186611-ecfd6d936c79?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=facearea&facepad=4&w=256&h=256&q=80" class="w-12 h-12 rounded-full" alt="">
                                        <strong class="text-gray-100 text-sm font-medium">Ray Flint</strong>
                                    </div>
                                    <div class="flex items-center gap-4 p-4">
                                        <img src="https://images.unsplash.com/photo-1580489944761-15a19d654956?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=facearea&facepad=4&w=256&h=256&q=80" class="w-12 h-12 rounded-full" alt="">
                                        <strong class="text-gray-100 text-sm font-medium">Mindy Albrect</strong>
                                    </div>
                                    <div class="flex items-center gap-4 p-4">
                                        <img src="https://images.unsplash.com/photo-1492562080023-ab3db95bfbce?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=facearea&facepad=4&w=256&h=256&q=80" class="w-12 h-12 rounded-full" alt="">
                                        <strong class="text-gray-100 text-sm font-medium">David Arnold</strong>
                                    </div>
                                </div>
                            </div>

                            <div class="relative">
                                <div class="sticky top-0 px-4 py-3 flex items-center font-semibold text-sm text-gray-100 bg-gray-700-opacity-90">B</div>

                                <div class="divide-y divide-gray-700">
                                    <div class="flex items-center gap-4 p-4">
                                        <img src="https://images.unsplash.com/photo-1501196354995-cbb51c65aaea?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=facearea&facepad=4&w=256&h=256&q=80" class="w-12 h-12 rounded-full" alt="">
                                        <strong class="text-gray-100 text-sm font-medium">Andrew Alfred</strong>
                                    </div>
                                    <div class="flex items-center gap-4 p-4">
                                        <img src="https://images.unsplash.com/photo-1531123897727-8f129e1688ce?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=facearea&facepad=4&w=256&h=256&q=80" class="w-12 h-12 rounded-full" alt="">
                                        <strong class="text-gray-100 text-sm font-medium">Debra Houston</strong>
                                    </div>

                                    <div class="flex items-center gap-4 p-4">
                                        <img src="https://images.unsplash.com/photo-1517841905240-472988babdf9?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=facearea&facepad=4&w=256&h=256&q=80" class="w-12 h-12 rounded-full" alt="">
                                        <strong class="text-gray-100 text-sm font-medium">Jane White</strong>
                                    </div>
                                    <div class="flex items-center gap-4 p-4">
                                        <img src="https://images.unsplash.com/photo-1531427186611-ecfd6d936c79?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=facearea&facepad=4&w=256&h=256&q=80" class="w-12 h-12 rounded-full" alt="">
                                        <strong class="text-gray-100 text-sm font-medium">Ray Flint</strong>
                                    </div>
                                    <div class="flex items-center gap-4 p-4">
                                        <img src="https://images.unsplash.com/photo-1580489944761-15a19d654956?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=facearea&facepad=4&w=256&h=256&q=80" class="w-12 h-12 rounded-full" alt="">
                                        <strong class="text-gray-100 text-sm font-medium">Mindy Albrect</strong>
                                    </div>
                                    <div class="flex items-center gap-4 p-4">
                                        <img src="https://images.unsplash.com/photo-1492562080023-ab3db95bfbce?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=facearea&facepad=4&w=256&h=256&q=80" class="w-12 h-12 rounded-full" alt="">
                                        <strong class="text-gray-100 text-sm font-medium">David Arnold</strong>
                                    </div>
                                </div>
                            </div>

                            <div class="relative">
                                <div class="sticky top-0 px-4 py-3 flex items-center font-semibold text-sm text-gray-100 bg-gray-700-opacity-90">C</div>

                                <div class="divide-y divide-gray-700">
                                    <div class="flex items-center gap-4 p-4">
                                        <img src="https://images.unsplash.com/photo-1501196354995-cbb51c65aaea?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=facearea&facepad=4&w=256&h=256&q=80" class="w-12 h-12 rounded-full" alt="">
                                        <strong class="text-gray-100 text-sm font-medium">Andrew Alfred</strong>
                                    </div>
                                    <div class="flex items-center gap-4 p-4">
                                        <img src="https://images.unsplash.com/photo-1531123897727-8f129e1688ce?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=facearea&facepad=4&w=256&h=256&q=80" class="w-12 h-12 rounded-full" alt="">
                                        <strong class="text-gray-100 text-sm font-medium">Debra Houston</strong>
                                    </div>

                                    <div class="flex items-center gap-4 p-4">
                                        <img src="https://images.unsplash.com/photo-1517841905240-472988babdf9?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=facearea&facepad=4&w=256&h=256&q=80" class="w-12 h-12 rounded-full" alt="">
                                        <strong class="text-gray-100 text-sm font-medium">Jane White</strong>
                                    </div>
                                    <div class="flex items-center gap-4 p-4">
                                        <img src="https://images.unsplash.com/photo-1531427186611-ecfd6d936c79?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=facearea&facepad=4&w=256&h=256&q=80" class="w-12 h-12 rounded-full" alt="">
                                        <strong class="text-gray-100 text-sm font-medium">Ray Flint</strong>
                                    </div>
                                    <div class="flex items-center gap-4 p-4">
                                        <img src="https://images.unsplash.com/photo-1580489944761-15a19d654956?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=facearea&facepad=4&w=256&h=256&q=80" class="w-12 h-12 rounded-full" alt="">
                                        <strong class="text-gray-100 text-sm font-medium">Mindy Albrect</strong>
                                    </div>
                                    <div class="flex items-center gap-4 p-4">
                                        <img src="https://images.unsplash.com/photo-1492562080023-ab3db95bfbce?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=facearea&facepad=4&w=256&h=256&q=80" class="w-12 h-12 rounded-full" alt="">
                                        <strong class="text-gray-100 text-sm font-medium">David Arnold</strong>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="relative mgt-4">
                <div class="editor editor-readonly-js rounded-lg" data-lang="html" data-theme="tomorrow_night_blue" style="height:550px">
<div>
    <div>
        <div class="sticky top-0 ...">A</div>
        <div>
            <div>
                <img src="..." />
                <strong>Andrew Alfred</strong>
            </div>
            <div>
                <img src="..." />
                <strong>Aisha Houston</strong>
            </div>
            <!-- ... -->
        </div>
    </div>
    <div>
        <div class="sticky top-0">B</div>
        <div>
            <div>
                <img src="..." />
                <strong>Bob Alfred</strong>
            </div>
            <!-- ... -->
        </div>
    </div>
    <!-- ... -->
</div>
                </div>
            </div>
        </section>

        <section class="mc-section">
            <h2 id="hover-focus-and-other-states" class="mgt-5 pt-6 mgb-7 text-2xl">Наведение, фокус и другие состояния</h2>

            <p class="inline-block py-4 px-6 rounded-2 text-base" style="background-color: #1e293b">
                Classes-v2 позволяет вам условно применять классы утилит в разных состояниях с помощью модификаторов.
                Например, используйте <span class="font-medium" style="color: #afaffc">hover:absolute</span> для применения <span class="font-medium" style="color: #afaffc">absolute</span> утилиты только при наведении.
            </p>

            <div class="relative mgt-4">
                <div class="editor editor-readonly-js rounded-lg" data-lang="html" data-theme="tomorrow_night_blue" style="height:95px">
<div class="relative hover:absolute">
    <!-- ... -->
</div>
                </div>
            </div>
        </section>

        <section class="mc-section">
            <h2 id="media-queries" class="mgt-5 pt-6 mgb-7 text-2xl">Модификаторы медиа-запросов</h2>

            <p class="inline-block py-4 px-6 rounded-2 text-base" style="background-color: #1e293b">
                Вы также можете использовать модификаторы медиа-запросов. Например, используйте <span class="font-medium" style="color: #afaffc">md:absolute</span>, чтобы
                применить <span class="font-medium" style="color: #afaffc">absolute</span> утилиту только на экранах среднего размера и выше.
            </p>

            <div class="relative mgt-4">
                <div class="editor editor-readonly-js rounded-lg" data-lang="html" data-theme="tomorrow_night_blue" style="height:95px">
<div class="relative md:absolute">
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
<div class="!fixed md:absolute">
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