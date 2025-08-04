<?php
$title = 'Padding';

ob_start();
?>

    <h2 id="padding" class="mc-title pb-2.5 text-5xl leading-1.35 border-b-1 border-solid border-gray-800"
        style="color: #afaffc">Padding</h2>

    <div class="mc-sections">

        <section class="mc-section">
            <h2 id="quick-reference" class="invisible h-0 whitespace-nowrap">Краткая справка</h2>

            <p class="inline-block mgt-6 py-4 px-6 rounded-2 text-base" style="background-color: #1e293b">
                Утилиты для управления внутренними отступами элемента.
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
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap">p-0</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre">padding: 0px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">px-0</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-left: 0px;<br>padding-right: 0px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">py-0</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-top: 0px;<br>padding-bottom: 0px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pt-0</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-top: 0px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pr-0</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-right: 0px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pb-0</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-bottom: 0px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pl-0</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-left: 0px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">p-px</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding: 1px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">px-px</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-left: 1px;<br>padding-right: 1px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">py-px</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-top: 1px;<br>padding-bottom: 1px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pt-px</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-top: 1px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pr-px</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-right: 1px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pb-px</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-bottom: 1px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pl-px</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-left: 1px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">p-0.5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding: 2px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">px-0.5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-left: 2px;<br>padding-right: 2px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">py-0.5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-top: 2px;<br>padding-bottom: 2px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pt-0.5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-top: 2px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pr-0.5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-right: 2px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pb-0.5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-bottom: 2px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pl-0.5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-left: 2px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">p-1</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding: 4px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">px-1</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-left: 4px;<br>padding-right: 4px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">py-1</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-top: 4px;<br>padding-bottom: 4px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pt-1</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-top: 4px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pr-1</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-right: 4px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pb-1</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-bottom: 4px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pl-1</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-left: 4px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">p-1.5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding: 6px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">px-1.5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-left: 6px;<br>padding-right: 6px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">py-1.5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-top: 6px;<br>padding-bottom: 6px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pt-1.5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-top: 6px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pr-1.5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-right: 6px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pb-1.5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-bottom: 6px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pl-1.5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-left: 6px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">p-2</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding: 8px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">px-2</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-left: 8px;<br>padding-right: 8px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">py-2</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-top: 8px;<br>padding-bottom: 8px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pt-2</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-top: 8px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pr-2</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-right: 8px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pb-2</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-bottom: 8px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pl-2</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-left: 8px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">p-2.5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding: 10px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">px-2.5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-left: 10px;<br>padding-right: 10px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">py-2.5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-top: 10px;<br>padding-bottom: 10px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pt-2.5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-top: 10px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pr-2.5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-right: 10px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pb-2.5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-bottom: 10px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pl-2.5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-left: 10px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">p-3</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding: 12px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">px-3</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-left: 12px;<br>padding-right: 12px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">py-3</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-top: 12px;<br>padding-bottom: 12px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pt-3</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-top: 12px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pr-3</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-right: 12px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pb-3</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-bottom: 12px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pl-3</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-left: 12px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">p-3.5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding: 14px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">px-3.5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-left: 14px;<br>padding-right: 14px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">py-3.5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-top: 14px;<br>padding-bottom: 14px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pt-3.5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-top: 14px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pr-3.5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-right: 14px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pb-3.5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-bottom: 14px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pl-3.5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-left: 14px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">p-4</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding: 16px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">px-4</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-left: 16px;<br>padding-right: 16px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">py-4</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-top: 16px;<br>padding-bottom: 16px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pt-4</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-top: 16px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pr-4</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-right: 16px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pb-4</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-bottom: 16px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pl-4</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-left: 16px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">p-5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding: 20px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">px-5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-left: 20px;<br>padding-right: 20px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">py-5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-top: 20px;<br>padding-bottom: 20px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pt-5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-top: 20px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pr-5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-right: 20px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pb-5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-bottom: 20px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pl-5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-left: 20px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">p-6</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding: 24px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">px-6</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-left: 24px;<br>padding-right: 24px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">py-6</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-top: 24px;<br>padding-bottom: 24px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pt-6</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-top: 24px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pr-6</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-right: 24px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pb-6</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-bottom: 24px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pl-6</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-left: 24px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">p-7</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding: 28px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">px-7</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-left: 28px;<br>padding-right: 28px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">py-7</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-top: 28px;<br>padding-bottom: 28px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pt-7</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-top: 28px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pr-7</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-right: 28px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pb-7</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-bottom: 28px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pl-7</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-left: 28px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">p-8</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding: 32px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">px-8</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-left: 32px;<br>padding-right: 32px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">py-8</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-top: 32px;<br>padding-bottom: 32px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pt-8</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-top: 32px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pr-8</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-right: 32px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pb-8</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-bottom: 32px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pl-8</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-left: 32px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">p-9</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding: 36px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">px-9</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-left: 36px;<br>padding-right: 36px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">py-9</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-top: 36px;<br>padding-bottom: 36px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pt-9</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-top: 36px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pr-9</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-right: 36px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pb-9</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-bottom: 36px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pl-9</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-left: 36px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">p-10</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding: 40px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">px-10</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-left: 40px;<br>padding-right: 40px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">py-10</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-top: 40px;<br>padding-bottom: 40px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pt-10</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-top: 40px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pr-10</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-right: 40px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pb-10</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-bottom: 40px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pl-10</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-left: 40px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">p-11</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding: 44px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">px-11</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-left: 44px;<br>padding-right: 44px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">py-11</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-top: 44px;<br>padding-bottom: 44px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pt-11</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-top: 44px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pr-11</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-right: 44px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pb-11</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-bottom: 44px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pl-11</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-left: 44px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">p-12</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding: 48px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">px-12</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-left: 48px;<br>padding-right: 48px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">py-12</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-top: 48px;<br>padding-bottom: 48px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pt-12</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-top: 48px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pr-12</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-right: 48px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pb-12</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-bottom: 48px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pl-12</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-left: 48px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">p-14</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding: 56px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">px-14</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-left: 56px;<br>padding-right: 56px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">py-14</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-top: 56px;<br>padding-bottom: 56px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pt-14</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-top: 56px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pr-14</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-right: 56px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pb-14</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-bottom: 56px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pl-14</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-left: 56px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">p-16</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding: 64px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">px-16</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-left: 64px;<br>padding-right: 64px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">py-16</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-top: 64px;<br>padding-bottom: 64px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pt-16</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-top: 64px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pr-16</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-right: 64px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pb-16</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-bottom: 64px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pl-16</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-left: 64px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">p-20</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding: 80px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">px-20</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-left: 80px;<br>padding-right: 80px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">py-20</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-top: 80px;<br>padding-bottom: 80px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pt-20</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-top: 80px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pr-20</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-right: 80px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pb-20</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-bottom: 80px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pl-20</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-left: 80px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">p-24</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding: 96px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">px-24</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-left: 96px;<br>padding-right: 96px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">py-24</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-top: 96px;<br>padding-bottom: 96px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pt-24</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-top: 96px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pr-24</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-right: 96px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pb-24</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-bottom: 96px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pl-24</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-left: 96px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">p-28</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding: 112px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">px-28</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-left: 112px;<br>padding-right: 112px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">py-28</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-top: 112px;<br>padding-bottom: 112px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pt-28</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-top: 112px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pr-28</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-right: 112px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pb-28</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-bottom: 112px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pl-28</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-left: 112px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">p-32</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding: 128px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">px-32</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-left: 128px;<br>padding-right: 128px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">py-32</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-top: 128px;<br>padding-bottom: 128px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pt-32</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-top: 128px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pr-32</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-right: 128px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pb-32</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-bottom: 128px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pl-32</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-left: 128px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">p-36</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding: 144px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">px-36</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-left: 144px;<br>padding-right: 144px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">py-36</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-top: 144px;<br>padding-bottom: 144px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pt-36</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-top: 144px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pr-36</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-right: 144px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pb-36</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-bottom: 144px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pl-36</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-left: 144px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">p-40</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding: 160px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">px-40</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-left: 160px;<br>padding-right: 160px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">py-40</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-top: 160px;<br>padding-bottom: 160px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pt-40</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-top: 160px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pr-40</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-right: 160px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pb-40</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-bottom: 160px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pl-40</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-left: 160px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">p-44</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding: 176px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">px-44</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-left: 176px;<br>padding-right: 176px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">py-44</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-top: 176px;<br>padding-bottom: 176px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pt-44</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-top: 176px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pr-44</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-right: 176px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pb-44</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-bottom: 176px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pl-44</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-left: 176px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">p-48</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding: 192px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">px-48</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-left: 192px;<br>padding-right: 192px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">py-48</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-top: 192px;<br>padding-bottom: 192px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pt-48</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-top: 192px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pr-48</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-right: 192px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pb-48</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-bottom: 192px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pl-48</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-left: 192px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">p-52</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding: 208px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">px-52</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-left: 208px;<br>padding-right: 208px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">py-52</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-top: 208px;<br>padding-bottom: 208px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pt-52</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-top: 208px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pr-52</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-right: 208px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pb-52</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-bottom: 208px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pl-52</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-left: 208px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">p-56</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding: 224px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">px-56</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-left: 224px;<br>padding-right: 224px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">py-56</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-top: 224px;<br>padding-bottom: 224px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pt-56</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-top: 224px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pr-56</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-right: 224px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pb-56</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-bottom: 224px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pl-56</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-left: 224px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">p-60</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding: 240px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">px-60</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-left: 240px;<br>padding-right: 240px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">py-60</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-top: 240px;<br>padding-bottom: 240px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pt-60</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-top: 240px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pr-60</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-right: 240px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pb-60</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-bottom: 240px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pl-60</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-left: 240px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">p-64</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding: 256px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">px-64</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-left: 256px;<br>padding-right: 256px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">py-64</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-top: 256px;<br>padding-bottom: 256px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pt-64</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-top: 256px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pr-64</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-right: 256px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pb-64</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-bottom: 256px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pl-64</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-left: 256px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">p-72</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding: 288px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">px-72</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-left: 288px;<br>padding-right: 288px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">py-72</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-top: 288px;<br>padding-bottom: 288px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pt-72</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-top: 288px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pr-72</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-right: 288px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pb-72</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-bottom: 288px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pl-72</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-left: 288px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">p-80</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding: 320px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">px-80</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-left: 320px;<br>padding-right: 320px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">py-80</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-top: 320px;<br>padding-bottom: 320px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pt-80</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-top: 320px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pr-80</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-right: 320px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pb-80</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-bottom: 320px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pl-80</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-left: 320px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">p-96</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding: 384px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">px-96</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-left: 384px;<br>padding-right: 384px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">py-96</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-top: 384px;<br>padding-bottom: 384px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pt-96</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-top: 384px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pr-96</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-right: 384px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pb-96</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-bottom: 384px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">pl-96</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">padding-left: 384px;</td>
                        </tr>
                    </tbody>
                </table>
                <div class="sticky bottom-0 h-px -mgt-px bg-gray-800"></div>
            </div>
        </section>

        <section class="mc-section">
            <h2 id="padding-for-one-side" class="mgt-5 pt-6 mgb-7 text-2xl">Добавить внутренний отступ с одной стороны</h2>

            <div class="flex flex-col gap-y-2 py-4 px-6 rounded-2" style="background-color: #1e293b">
                <p class="text-base">
                    Используйте утилиты <span class="font-medium" style="color: #afaffc">pt-*, pr-*, pb-*, pl-*</span> для управления внутренним отступом с одной стороны элемента.
                </p>

                <p class="text-base">
                    Например, <span class="font-medium" style="color: #afaffc">pt-6</span> добавит <span class="font-medium" style="color: #afaffc">24px</span> отступ вверху элемента,
                    <span class="font-medium" style="color: #afaffc">pr-4</span> добавит <span class="font-medium" style="color: #afaffc">16px</span> отступ справа от элемента,
                    <span class="font-medium" style="color: #afaffc">pb-8</span> добавит <span class="font-medium" style="color: #afaffc">32px</span> отступ внизу элемента и
                    <span class="font-medium" style="color: #afaffc">pl-2</span> добавит <span class="font-medium" style="color: #afaffc">8px</span> отступ слева от элемента.
                </p>
            </div>

            <div class="mgt-8 p-8 bg-gray-900 border border-gray-800 rounded-xl">
                <div class="flex flex-wrap items-start justify-center gap-x-4 text-center font-mono font-bold text-sm leading-1.35">
                    <div class="flex items-start">
                        <div class="px-5">
                            <div class="rounded-lg overflow-hidden">
                                <div class="h-6 bg-gray-800"></div>
                                <div class="bg-blue-500 p-4">pt-6</div>
                            </div>
                        </div>
                        <div class="px-5 pt-6">
                            <div class="flex rounded-lg overflow-hidden">
                                <div class="bg-blue-500 p-4">pr-4</div>
                                <div class="w-4 bg-gray-800"></div>
                            </div>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <div class="px-5 pt-6">
                            <div class="rounded-lg overflow-hidden">
                                <div class="p-4 bg-blue-500">pb-8</div>
                                <div class="h-8 bg-gray-800"></div>
                            </div>
                        </div>
                        <div class="flex px-5 pt-6">
                            <div class="flex rounded-lg overflow-hidden">
                                <div class="w-2 bg-gray-800"></div>
                                <div class="p-4 bg-blue-500">pl-2</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="relative mgt-4">
                <div class="editor editor-readonly-js rounded-lg" data-lang="html" data-theme="tomorrow_night_blue" style="height:113px">
<div class="pt-6 ...">pt-6</div>
<div class="pr-4 ...">pr-4</div>
<div class="pb-8 ...">pb-8</div>
<div class="pl-2 ...">pl-2</div>
                </div>
            </div>
        </section>

        <section class="mc-section">
            <h2 id="horizontal-padding" class="mgt-5 pt-6 mgb-7 text-2xl">Применить горизонтальный внутренний отступ</h2>

            <p class="inline-block py-4 px-6 rounded-2 text-base" style="background-color: #1e293b">
                Используйте <span class="font-medium" style="color: #afaffc">px-*</span> утилиты для управления горизонтальным внутренним отступом элемента.
            </p>

            <div class="mgt-8 p-8 bg-gray-900 border border-gray-800 rounded-xl">
                <div class="flex justify-center text-center font-mono font-bold text-sm leading-1.35">
                    <div class="flex rounded-lg overflow-hidden">
                        <div class="w-8 bg-gray-800"></div>
                        <div class="p-4 bg-blue-500">px-8</div>
                        <div class="w-8 bg-gray-800"></div>
                    </div>
                </div>
            </div>

            <div class="relative mgt-4">
                <div class="editor editor-readonly-js rounded-lg" data-lang="html" data-theme="tomorrow_night_blue" style="height:52px">
<div class="px-8 ...">px-8</div>
                </div>
            </div>
        </section>

        <section class="mc-section">
            <h2 id="vertical-padding" class="mgt-5 pt-6 mgb-7 text-2xl">Добавить вертикальный внутренний отступ</h2>

            <p class="inline-block py-4 px-6 rounded-2 text-base" style="background-color: #1e293b">
                Используйте <span class="font-medium" style="color: #afaffc">py-*</span> утилиты для управления вертикальным внутренним отступом элемента.
            </p>

            <div class="mgt-8 p-8 bg-gray-900 border border-gray-800 rounded-xl">
                <div class="flex justify-center text-center font-mono font-bold text-sm leading-1.35">
                    <div class="rounded-lg overflow-hidden">
                        <div class="h-8 bg-gray-800"></div>
                        <div class="p-4 bg-blue-500">py-8</div>
                        <div class="h-8 bg-gray-800"></div>
                    </div>
                </div>
            </div>

            <div class="relative mgt-4">
                <div class="editor editor-readonly-js rounded-lg" data-lang="html" data-theme="tomorrow_night_blue" style="height:52px">
<div class="py-8 ...">py-8</div>
                </div>
            </div>
        </section>

        <section class="mc-section">
            <h2 id="padding-for-all-sides" class="mgt-5 pt-6 mgb-7 text-2xl">Добавить внутренние отступы со всех сторон</h2>

            <p class="inline-block py-4 px-6 rounded-2 text-base" style="background-color: #1e293b">
                Используйте <span class="font-medium" style="color: #afaffc">p-*</span> утилиты для управления внутренними отступами со всех сторон элемента.
            </p>

            <div class="mgt-8 p-8 bg-gray-900 border border-gray-800 rounded-xl">
                <div class="flex justify-center text-center font-mono font-bold text-sm leading-1.35">
                    <div class="bg-gray-800 rounded-lg p-8">
                        <div class="bg-blue-500 p-4">p-8</div>
                    </div>
                </div>
            </div>

            <div class="relative mgt-4">
                <div class="editor editor-readonly-js rounded-lg" data-lang="html" data-theme="tomorrow_night_blue" style="height:52px">
<div class="p-8 ...">p-8</div>
                </div>
            </div>
        </section>

        <section class="mc-section">
            <h2 id="hover-focus-and-other-states" class="mgt-5 pt-6 mgb-7 text-2xl">Наведение, фокус и другие состояния</h2>

            <p class="inline-block py-4 px-6 rounded-2 text-base" style="background-color: #1e293b">
                Classes-v2 позволяет вам условно применять классы утилит в разных состояниях с помощью модификаторов.
                Например, используйте <span class="font-medium" style="color: #afaffc">hover:py-8</span> для применения <span class="font-medium" style="color: #afaffc">py-8</span> утилиты только при наведении.
            </p>

            <div class="relative mgt-4">
                <div class="editor editor-readonly-js rounded-lg" data-lang="html" data-theme="tomorrow_night_blue" style="height:95px">
<div class="py-4 hover:py-8">
    <!-- ... -->
</div>
                </div>
            </div>
        </section>

        <section class="mc-section">
            <h2 id="media-queries" class="mgt-5 pt-6 mgb-7 text-2xl">Модификаторы медиа-запросов</h2>

            <p class="inline-block py-4 px-6 rounded-2 text-base" style="background-color: #1e293b">
                Вы также можете использовать модификаторы медиа-запросов. Например, используйте <span class="font-medium" style="color: #afaffc">md:py-8</span>, чтобы
                применить <span class="font-medium" style="color: #afaffc">py-8</span> утилиту только на экранах среднего размера и выше.
            </p>

            <div class="relative mgt-4">
                <div class="editor editor-readonly-js rounded-lg" data-lang="html" data-theme="tomorrow_night_blue" style="height:95px">
<div class="py-4 md:py-8">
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
<div class="p-150 md:p-300 lg:p-600 xl:p-1200"></div>

<div class="px-150 md:px-300 lg:px-600 xl:px-1200"></div>

<div class="py-150 md:py-300 lg:py-600 xl:py-1200"></div>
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
<div class="py-[calc(100%-50px)]">
    <!-- ... -->
</div>

<div class="px-[calc(120px/2*100)]">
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
<div class="!p-4 sm:p-10 md:p-16 lg:p-32 xl:p-40">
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