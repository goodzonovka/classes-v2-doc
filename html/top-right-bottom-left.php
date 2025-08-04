<?php
$title = 'Top / Right / Bottom / Left';

ob_start();
?>

    <h2 id="top-right-bottom-left" class="mc-title pb-2.5 text-5xl leading-1.35 border-b-1 border-solid border-gray-800"
        style="color: #afaffc">Top / Right / Bottom / Left</h2>

    <div class="mc-sections">

        <section class="mc-section">
            <h2 id="quick-reference" class="invisible h-0 whitespace-nowrap">Краткая справка</h2>

            <p class="inline-block mgt-6 py-4 px-6 rounded-2 text-base" style="background-color: #1e293b">
                Утилиты для управления размещением позиционированных элементов.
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
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap">inset-0</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre">inset: 0px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-x-0</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">left: 0px;<br>right: 0px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-y-0</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">top: 0px;<br>bottom: 0px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">top-0</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">top: 0px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">right-0</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">right: 0px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">bottom-0</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">bottom: 0px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">left-0</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">left: 0px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-px</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">inset: 1px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-x-px</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">left: 1px;<br>right: 1px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-y-px</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">top: 1px;<br>bottom: 1px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">top-px</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">top: 1px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">right-px</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">right: 1px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">bottom-px</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">bottom: 1px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">left-px</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">left: 1px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-0.5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">inset: 2px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-x-0.5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">left: 2px;<br>right: 2px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-y-0.5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">top: 2px;<br>bottom: 2px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">top-0.5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">top: 2px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">right-0.5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">right: 2px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">bottom-0.5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">bottom: 2px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">left-0.5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">left: 2px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-1</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">inset: 4px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-x-1</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">left: 4px;<br>right: 4px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-y-1</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">top: 4px;<br>bottom: 4px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">top-1</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">top: 4px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">right-1</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">right: 4px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">bottom-1</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">bottom: 4px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">left-1</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">left: 4px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-1.5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">inset: 6px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-x-1.5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">left: 6px;<br>right: 6px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-y-1.5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">top: 6px;<br>bottom: 6px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">top-1.5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">top: 6px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">right-1.5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">right: 6px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">bottom-1.5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">bottom: 6px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">left-1.5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">left: 6px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-2</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">inset: 8px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-x-2</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">left: 8px;<br>right: 8px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-y-2</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">top: 8px;<br>bottom: 8px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">top-2</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">top: 8px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">right-2</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">right: 8px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">bottom-2</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">bottom: 8px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">left-2</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">left: 8px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-2.5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">inset: 10px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-x-2.5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">left: 10px;<br>right: 10px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-y-2.5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">top: 10px;<br>bottom: 10px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">top-2.5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">top: 10px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">right-2.5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">right: 10px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">bottom-2.5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">bottom: 10px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">left-2.5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">left: 10px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-3</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">inset: 12px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-x-3</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">left: 12px;<br>right: 12px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-y-3</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">top: 12px;<br>bottom: 12px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">top-3</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">top: 12px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">right-3</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">right: 12px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">bottom-3</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">bottom: 12px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">left-3</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">left: 12px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-3.5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">inset: 14px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-x-3.5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">left: 14px;<br>right: 14px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-y-3.5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">top: 14px;<br>bottom: 14px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">top-3.5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">top: 14px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">right-3.5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">right: 14px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">bottom-3.5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">bottom: 14px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">left-3.5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">left: 14px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-4</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">inset: 16px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-x-4</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">left: 16px;<br>right: 16px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-y-4</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">top: 16px;<br>bottom: 16px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">top-4</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">top: 16px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">right-4</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">right: 16px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">bottom-4</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">bottom: 16px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">left-4</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">left: 16px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">inset: 20px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-x-5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">left: 20px;<br>right: 20px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-y-5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">top: 20px;<br>bottom: 20px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">top-5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">top: 20px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">right-5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">right: 20px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">bottom-5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">bottom: 20px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">left-5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">left: 20px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-6</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">inset: 24px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-x-6</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">left: 24px;<br>right: 24px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-y-6</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">top: 24px;<br>bottom: 24px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">top-6</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">top: 24px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">right-6</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">right: 24px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">bottom-6</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">bottom: 24px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">left-6</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">left: 24px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-7</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">inset: 28px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-x-7</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">left: 28px;<br>right: 28px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-y-7</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">top: 28px;<br>bottom: 28px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">top-7</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">top: 28px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">right-7</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">right: 28px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">bottom-7</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">bottom: 28px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">left-7</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">left: 28px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-8</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">inset: 32px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-x-8</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">left: 32px;<br>right: 32px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-y-8</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">top: 32px;<br>bottom: 32px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">top-8</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">top: 32px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">right-8</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">right: 32px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">bottom-8</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">bottom: 32px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">left-8</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">left: 32px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-9</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">inset: 36px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-x-9</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">left: 36px;<br>right: 36px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-y-9</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">top: 36px;<br>bottom: 36px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">top-9</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">top: 36px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">right-9</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">right: 36px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">bottom-9</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">bottom: 36px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">left-9</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">left: 36px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-10</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">inset: 40px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-x-10</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">left: 40px;<br>right: 40px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-y-10</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">top: 40px;<br>bottom: 40px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">top-10</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">top: 40px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">right-10</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">right: 40px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">bottom-10</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">bottom: 40px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">left-10</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">left: 40px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-11</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">inset: 44px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-x-11</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">left: 44px;<br>right: 44px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-y-11</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">top: 44px;<br>bottom: 44px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">top-11</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">top: 44px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">right-11</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">right: 44px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">bottom-11</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">bottom: 44px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">left-11</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">left: 44px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-12</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">inset: 48px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-x-12</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">left: 48px;<br>right: 48px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-y-12</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">top: 48px;<br>bottom: 48px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">top-12</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">top: 48px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">right-12</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">right: 48px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">bottom-12</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">bottom: 48px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">left-12</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">left: 48px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-14</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">inset: 56px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-x-14</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">left: 56px;<br>right: 56px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-y-14</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">top: 56px;<br>bottom: 56px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">top-14</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">top: 56px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">right-14</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">right: 56px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">bottom-14</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">bottom: 56px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">left-14</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">left: 56px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-16</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">inset: 64px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-x-16</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">left: 64px;<br>right: 64px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-y-16</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">top: 64px;<br>bottom: 64px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">top-16</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">top: 64px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">right-16</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">right: 64px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">bottom-16</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">bottom: 64px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">left-16</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">left: 64px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-20</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">inset: 80px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-x-20</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">left: 80px;<br>right: 80px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-y-20</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">top: 80px;<br>bottom: 80px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">top-20</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">top: 80px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">right-20</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">right: 80px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">bottom-20</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">bottom: 80px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">left-20</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">left: 80px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-24</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">inset: 96px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-x-24</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">left: 96px;<br>right: 96px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-y-24</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">top: 96px;<br>bottom: 96px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">top-24</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">top: 96px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">right-24</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">right: 96px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">bottom-24</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">bottom: 96px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">left-24</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">left: 96px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-28</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">inset: 112px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-x-28</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">left: 112px;<br>right: 112px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-y-28</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">top: 112px;<br>bottom: 112px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">top-28</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">top: 112px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">right-28</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">right: 112px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">bottom-28</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">bottom: 112px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">left-28</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">left: 112px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-32</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">inset: 128px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-x-32</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">left: 128px;<br>right: 128px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-y-32</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">top: 128px;<br>bottom: 128px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">top-32</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">top: 128px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">right-32</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">right: 128px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">bottom-32</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">bottom: 128px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">left-32</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">left: 128px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-36</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">inset: 144px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-x-36</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">left: 144px;<br>right: 144px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-y-36</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">top: 144px;<br>bottom: 144px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">top-36</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">top: 144px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">right-36</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">right: 144px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">bottom-36</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">bottom: 144px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">left-36</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">left: 144px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-40</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">inset: 160px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-x-40</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">left: 160px;<br>right: 160px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-y-40</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">top: 160px;<br>bottom: 160px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">top-40</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">top: 160px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">right-40</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">right: 160px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">bottom-40</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">bottom: 160px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">left-40</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">left: 160px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-44</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">inset: 176px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-x-44</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">left: 176px;<br>right: 176px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-y-44</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">top: 176px;<br>bottom: 176px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">top-44</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">top: 176px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">right-44</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">right: 176px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">bottom-44</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">bottom: 176px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">left-44</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">left: 176px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-48</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">inset: 192px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-x-48</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">left: 192px;<br>right: 192px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-y-48</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">top: 192px;<br>bottom: 192px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">top-48</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">top: 192px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">right-48</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">right: 192px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">bottom-48</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">bottom: 192px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">left-48</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">left: 192px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-52</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">inset: 208px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-x-52</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">left: 208px;<br>right: 208px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-y-52</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">top: 208px;<br>bottom: 208px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">top-52</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">top: 208px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">right-52</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">right: 208px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">bottom-52</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">bottom: 208px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">left-52</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">left: 208px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-56</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">inset: 224px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-x-56</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">left: 224px;<br>right: 224px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-y-56</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">top: 224px;<br>bottom: 224px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">top-56</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">top: 224px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">right-56</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">right: 224px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">bottom-56</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">bottom: 224px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">left-56</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">left: 224px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-60</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">inset: 240px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-x-60</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">left: 240px;<br>right: 240px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-y-60</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">top: 240px;<br>bottom: 240px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">top-60</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">top: 240px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">right-60</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">right: 240px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">bottom-60</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">bottom: 240px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">left-60</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">left: 240px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-64</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">inset: 256px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-x-64</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">left: 256px;<br>right: 256px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-y-64</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">top: 256px;<br>bottom: 256px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">top-64</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">top: 256px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">right-64</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">right: 256px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">bottom-64</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">bottom: 256px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">left-64</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">left: 256px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-72</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">inset: 288px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-x-72</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">left: 288px;<br>right: 288px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-y-72</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">top: 288px;<br>bottom: 288px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">top-72</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">top: 288px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">right-72</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">right: 288px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">bottom-72</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">bottom: 288px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">left-72</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">left: 288px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-80</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">inset: 320px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-x-80</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">left: 320px;<br>right: 320px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-y-80</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">top: 320px;<br>bottom: 320px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">top-80</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">top: 320px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">right-80</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">right: 320px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">bottom-80</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">bottom: 320px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">left-80</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">left: 320px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-96</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">inset: 384px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-x-96</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">left: 384px;<br>right: 384px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-y-96</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">top: 384px;<br>bottom: 384px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">top-96</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">top: 384px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">right-96</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">right: 384px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">bottom-96</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">bottom: 384px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">left-96</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">left: 384px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-auto</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">inset: auto;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-x-auto</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">left: auto;<br>right: auto;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-y-auto</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">top: auto;<br>bottom: auto;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">top-auto</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">top: auto;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">right-auto</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">right: auto;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">bottom-auto</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">bottom: auto;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">left-auto</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">left: auto;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-1/2</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">inset: 50%;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-1/3</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">inset: 33.333333%;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-2/3</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">inset: 66.666667%;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-1/4</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">inset: 25%;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-2/4</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">inset: 50%;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-3/4</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">inset: 75%;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-full</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">inset: 100%;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-x-1/2</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">left: 50%;<br>right: 50%;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-x-1/3</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">left: 33.333333%;<br>right: 33.333333%;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-x-2/3</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">left: 66.666667%;<br>right: 66.666667%;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-x-1/4</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">left: 25%;<br>right: 25%;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-x-2/4</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">left: 50%;<br>right: 50%;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-x-3/4</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">left: 75%;<br>right: 75%;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-x-full</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">left: 100%;<br>right: 100%;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-y-1/2</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">top: 50%;<br>bottom: 50%;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-y-1/3</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">top: 33.333333%;<br>bottom: 33.333333%;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-y-2/3</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">top: 66.666667%;<br>bottom: 66.666667%;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-y-1/4</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">top: 25%;<br>bottom: 25%;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-y-2/4</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">top: 50%;<br>bottom: 50%;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-y-3/4</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">top: 75%;<br>bottom: 75%;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">inset-y-full</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">top: 100%;<br>bottom: 100%;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">top-1/2</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">top: 50%;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">top-1/3</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">top: 33.333333%;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">top-2/3</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">top: 66.666667%;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">top-1/4</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">top: 25%;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">top-2/4</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">top: 50%;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">top-3/4</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">top: 75%;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">top-full</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">top: 100%;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">right-1/2</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">right: 50%;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">right-1/3</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">right: 33.333333%;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">right-2/3</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">right: 66.666667%;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">right-1/4</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">right: 25%;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">right-2/4</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">right: 50%;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">right-3/4</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">right: 75%;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">right-full</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">right: 100%;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">bottom-1/2</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">bottom: 50%;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">bottom-1/3</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">bottom: 33.333333%;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">bottom-2/3</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">bottom: 66.666667%;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">bottom-1/4</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">bottom: 25%;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">bottom-2/4</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">bottom: 50%;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">bottom-3/4</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">bottom: 75%;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">bottom-full</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">bottom: 100%;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">left-1/2</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">left: 50%;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">left-1/3</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">left: 33.333333%;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">left-2/3</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">left: 66.666667%;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">left-1/4</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">left: 25%;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">left-2/4</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">left: 50%;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">left-3/4</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">left: 75%;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">left-full</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">left: 100%;</td>
                        </tr>
                    </tbody>
                </table>
                <div class="sticky bottom-0 h-px -mgt-px bg-gray-800"></div>
            </div>
        </section>

        <section class="mc-section">
            <h2 id="placing-position-element" class="mgt-5 pt-6 mgb-7 text-2xl">Размещение позиционированного элемента</h2>

            <div class="flex flex-col gap-y-2 py-4 px-6 rounded-2" style="background-color: #1e293b">
                <p class="text-base">
                    Используйте утилиты <span class="font-medium" style="color: #afaffc">top-*</span>,
                    <span class="font-medium" style="color: #afaffc">right-*</span>, <span class="font-medium" style="color: #afaffc">bottom-*</span>,
                    <span class="font-medium" style="color: #afaffc">left-*</span>, <span class="font-medium" style="color: #afaffc">inset-*</span>,
                    чтобы задать горизонтальное или вертикальное положение позиционированного элемента.
                </p>
            </div>

            <div class="mgt-8 p-8 bg-gray-900 border border-gray-800 rounded-xl">
                <div class="grid grid-cols-3 grid-rows-3 place-items-center gap-4 font-mono font-bold text-sm leading-1.5">
                    <div class="relative w-18 h-18 sm:w-32 sm:h-32 rounded-lg bg-gray-800">
                        <div class="p-4 w-14 h-14 absolute left-0 top-0 flex items-center justify-center bg-blue-500 rounded-lg">01</div>
                    </div>

                    <div class="relative w-18 h-18 sm:w-32 sm:h-32 rounded-lg bg-gray-800">
                        <div class="p-4 absolute inset-x-0 top-0 flex items-center justify-center bg-blue-500 rounded-lg">02</div>
                    </div>

                    <div class="relative w-18 h-18 sm:w-32 sm:h-32 rounded-lg bg-gray-800">
                        <div class="p-4 w-14 h-14 absolute right-0 top-0 flex items-center justify-center bg-blue-500 rounded-lg">03</div>
                    </div>

                    <div class="relative w-18 h-18 sm:w-32 sm:h-32 rounded-lg bg-gray-800">
                        <div class="p-4 absolute inset-y-0 left-0 flex items-center justify-center bg-blue-500 rounded-lg">04</div>
                    </div>

                    <div class="relative w-18 h-18 sm:w-32 sm:h-32 rounded-lg bg-gray-800">
                        <div class="p-4 absolute inset-0 flex items-center justify-center bg-blue-500 rounded-lg">05</div>
                    </div>

                    <div class="relative w-18 h-18 sm:w-32 sm:h-32 rounded-lg bg-gray-800">
                        <div class="p-4 absolute inset-y-0 right-0 flex items-center justify-center bg-blue-500 rounded-lg">06</div>
                    </div>

                    <div class="relative w-18 h-18 sm:w-32 sm:h-32 rounded-lg bg-gray-800">
                        <div class="p-4 w-14 h-14 absolute left-0 bottom-0 flex items-center justify-center bg-blue-500 rounded-lg">07</div>
                    </div>

                    <div class="relative w-18 h-18 sm:w-32 sm:h-32 rounded-lg bg-gray-800">
                        <div class="p-4 absolute inset-x-0 bottom-0 flex items-center justify-center bg-blue-500 rounded-lg">08</div>
                    </div>

                    <div class="relative w-18 h-18 sm:w-32 sm:h-32 rounded-lg bg-gray-800">
                        <div class="p-4 w-14 h-14 absolute right-0 bottom-0 flex items-center justify-center bg-blue-500 rounded-lg">09</div>
                    </div>
                </div>
            </div>

            <div class="relative mgt-4">
                <div class="editor editor-readonly-js rounded-lg" data-lang="html" data-theme="tomorrow_night_blue" style="height:872px">
<!-- Pin to top left corner -->
<div class="relative h-32 w-32 ...">
    <div class="absolute left-0 top-0 h-16 w-16 ...">01</div>
</div>

<!-- Span top edge -->
<div class="relative h-32 w-32 ...">
    <div class="absolute inset-x-0 top-0 h-16 ...">02</div>
</div>

<!-- Pin to top right corner -->
<div class="relative h-32 w-32 ...">
    <div class="absolute top-0 right-0 h-16 w-16 ...">03</div>
</div>

<!-- Span left edge -->
<div class="relative h-32 w-32 ...">
    <div class="absolute inset-y-0 left-0 w-16 ...">04</div>
</div>

<!-- Fill entire parent -->
<div class="relative h-32 w-32 ...">
    <div class="absolute inset-0 ...">05</div>
</div>

<!-- Span right edge -->
<div class="relative h-32 w-32 ...">
    <div class="absolute inset-y-0 right-0 w-16 ...">06</div>
</div>

<!-- Pin to bottom left corner -->
<div class="relative h-32 w-32 ...">
    <div class="absolute bottom-0 left-0 h-16 w-16 ...">07</div>
</div>

<!-- Span bottom edge -->
<div class="relative h-32 w-32 ...">
    <div class="absolute inset-x-0 bottom-0 h-16 ...">08</div>
</div>

<!-- Pin to bottom right corner -->
<div class="relative h-32 w-32 ...">
    <div class="absolute bottom-0 right-0 h-16 w-16 ...">09</div>
</div>
                </div>
            </div>
        </section>

        <section class="mc-section">
            <h2 id="using-negative-values" class="mgt-5 pt-6 mgb-7 text-2xl">Использование отрицательных значений</h2>

            <p class="inline-block py-4 px-6 rounded-2 text-base" style="background-color: #1e293b">
                Чтобы задать отрицательное значение для top, right, bottom или left, добавьте перед именем класса дефис (-), чтобы преобразовать его в отрицательное.
            </p>

            <div class="mgt-8 p-8 bg-gray-900 border border-gray-800 rounded-xl">
                <div class="flex justify-center font-mono font-bold text-sm leading-1.5">
                    <div class="relative w-18 h-18 sm:w-32 sm:h-32 rounded-lg bg-gray-800">
                        <div class="p-4 w-14 h-14 absolute -left-4 -top-4 bg-blue-500 rounded-lg"></div>
                    </div>
                </div>
            </div>

            <div class="relative mgt-4">
                <div class="editor editor-readonly-js rounded-lg" data-lang="html" data-theme="tomorrow_night_blue" style="height:92px">
<div class="relative h-32 w-32 ...">
    <div class="absolute h-14 w-14 -left-4 -top-4 ..."></div>
</div>
                </div>
            </div>
        </section>

        <section class="mc-section">
            <h2 id="hover-focus-and-other-states" class="mgt-5 pt-6 mgb-7 text-2xl">Наведение, фокус и другие состояния</h2>

            <p class="inline-block py-4 px-6 rounded-2 text-base" style="background-color: #1e293b">
                Classes-v2 позволяет вам условно применять классы утилит в разных состояниях с помощью модификаторов.
                Например, используйте <span class="font-medium" style="color: #afaffc">hover:top-6</span> для применения <span class="font-medium" style="color: #afaffc">top-6</span> утилиты только при наведении.
            </p>

            <div class="relative mgt-4">
                <div class="editor editor-readonly-js rounded-lg" data-lang="html" data-theme="tomorrow_night_blue" style="height:95px">
<div class="top-4 hover:top-6">
    <!-- ... -->
</div>
                </div>
            </div>
        </section>

        <section class="mc-section">
            <h2 id="media-queries" class="mgt-5 pt-6 mgb-7 text-2xl">Модификаторы медиа-запросов</h2>

            <p class="inline-block py-4 px-6 rounded-2 text-base" style="background-color: #1e293b">
                Вы также можете использовать модификаторы медиа-запросов. Например, используйте <span class="font-medium" style="color: #afaffc">md:top-6</span>, чтобы
                применить <span class="font-medium" style="color: #afaffc">top-6</span> утилиту только на экранах среднего размера и выше.
            </p>

            <div class="relative mgt-4">
                <div class="editor editor-readonly-js rounded-lg" data-lang="html" data-theme="tomorrow_night_blue" style="height:95px">
<div class="top-4 md:top-6">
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
<div class="top-150 md:top-300 lg:top-600 xl:top-1200"></div>

<div class="left-150 md:left-300 lg:left-600 xl:left-1200"></div>

<div class="inset-150 md:inset-300 lg:inset-600 xl:inset-1200"></div>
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
<div class="top-[calc(100%-50px)]">
    <!-- ... -->
</div>

<div class="bottom-[calc(120px/2*100)]">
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
<div class="!inset-4 sm:inset-10 md:inset-16 lg:inset-32 xl:inset-40">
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