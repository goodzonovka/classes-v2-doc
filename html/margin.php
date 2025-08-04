<?php
$title = 'Margin';

ob_start();
?>

    <h2 id="margin" class="mc-title pb-2.5 text-5xl leading-1.35 border-b-1 border-solid border-gray-800"
        style="color: #afaffc">Margin</h2>

    <div class="mc-sections">

        <section class="mc-section">
            <h2 id="quick-reference" class="invisible h-0 whitespace-nowrap">Краткая справка</h2>

            <p class="inline-block mgt-6 py-4 px-6 rounded-2 text-base" style="background-color: #1e293b">
                Утилиты для управления внешними отступами элемента.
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
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap">mg-0</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre">margin: 0px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgx-0</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-left: 0px;<br>margin-right: 0px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgy-0</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-top: 0px;<br>margin-bottom: 0px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgt-0</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-top: 0px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgr-0</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-right: 0px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgb-0</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-bottom: 0px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgl-0</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-left: 0px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mg-px</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin: 1px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgx-px</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-left: 1px;<br>margin-right: 1px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgy-px</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-top: 1px;<br>margin-bottom: 1px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgt-px</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-top: 1px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgr-px</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-right: 1px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgb-px</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-bottom: 1px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgl-px</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-left: 1px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mg-0.5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin: 2px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgx-0.5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-left: 2px;<br>margin-right: 2px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgy-0.5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-top: 2px;<br>margin-bottom: 2px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgt-0.5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-top: 2px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgr-0.5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-right: 2px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgb-0.5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-bottom: 2px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgl-0.5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-left: 2px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mg-1</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin: 4px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgx-1</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-left: 4px;<br>margin-right: 4px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgy-1</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-top: 4px;<br>margin-bottom: 4px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgt-1</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-top: 4px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgr-1</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-right: 4px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgb-1</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-bottom: 4px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgl-1</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-left: 4px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mg-1.5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin: 6px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgx-1.5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-left: 6px;<br>margin-right: 6px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgy-1.5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-top: 6px;<br>margin-bottom: 6px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgt-1.5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-top: 6px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgr-1.5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-right: 6px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgb-1.5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-bottom: 6px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgl-1.5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-left: 6px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mg-2</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin: 8px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgx-2</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-left: 8px;<br>margin-right: 8px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgy-2</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-top: 8px;<br>margin-bottom: 8px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgt-2</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-top: 8px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgr-2</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-right: 8px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgb-2</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-bottom: 8px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgl-2</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-left: 8px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mg-2.5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin: 10px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgx-2.5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-left: 10px;<br>margin-right: 10px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgy-2.5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-top: 10px;<br>margin-bottom: 10px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgt-2.5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-top: 10px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgr-2.5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-right: 10px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgb-2.5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-bottom: 10px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgl-2.5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-left: 10px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mg-3</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin: 12px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgx-3</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-left: 12px;<br>margin-right: 12px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgy-3</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-top: 12px;<br>margin-bottom: 12px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgt-3</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-top: 12px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgr-3</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-right: 12px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgb-3</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-bottom: 12px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgl-3</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-left: 12px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mg-3.5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin: 14px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgx-3.5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-left: 14px;<br>margin-right: 14px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgy-3.5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-top: 14px;<br>margin-bottom: 14px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgt-3.5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-top: 14px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgr-3.5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-right: 14px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgb-3.5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-bottom: 14px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgl-3.5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-left: 14px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mg-4</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin: 16px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgx-4</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-left: 16px;<br>margin-right: 16px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgy-4</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-top: 16px;<br>margin-bottom: 16px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgt-4</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-top: 16px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgr-4</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-right: 16px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgb-4</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-bottom: 16px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgl-4</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-left: 16px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mg-5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin: 20px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgx-5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-left: 20px;<br>margin-right: 20px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgy-5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-top: 20px;<br>margin-bottom: 20px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgt-5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-top: 20px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgr-5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-right: 20px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgb-5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-bottom: 20px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgl-5</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-left: 20px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mg-6</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin: 24px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgx-6</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-left: 24px;<br>margin-right: 24px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgy-6</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-top: 24px;<br>margin-bottom: 24px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgt-6</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-top: 24px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgr-6</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-right: 24px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgb-6</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-bottom: 24px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgl-6</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-left: 24px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mg-7</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin: 28px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgx-7</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-left: 28px;<br>margin-right: 28px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgy-7</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-top: 28px;<br>margin-bottom: 28px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgt-7</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-top: 28px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgr-7</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-right: 28px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgb-7</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-bottom: 28px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgl-7</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-left: 28px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mg-8</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin: 32px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgx-8</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-left: 32px;<br>margin-right: 32px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgy-8</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-top: 32px;<br>margin-bottom: 32px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgt-8</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-top: 32px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgr-8</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-right: 32px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgb-8</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-bottom: 32px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgl-8</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-left: 32px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mg-9</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin: 36px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgx-9</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-left: 36px;<br>margin-right: 36px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgy-9</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-top: 36px;<br>margin-bottom: 36px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgt-9</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-top: 36px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgr-9</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-right: 36px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgb-9</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-bottom: 36px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgl-9</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-left: 36px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mg-10</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin: 40px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgx-10</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-left: 40px;<br>margin-right: 40px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgy-10</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-top: 40px;<br>margin-bottom: 40px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgt-10</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-top: 40px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgr-10</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-right: 40px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgb-10</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-bottom: 40px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgl-10</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-left: 40px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mg-11</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin: 44px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgx-11</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-left: 44px;<br>margin-right: 44px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgy-11</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-top: 44px;<br>margin-bottom: 44px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgt-11</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-top: 44px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgr-11</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-right: 44px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgb-11</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-bottom: 44px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgl-11</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-left: 44px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mg-12</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin: 48px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgx-12</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-left: 48px;<br>margin-right: 48px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgy-12</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-top: 48px;<br>margin-bottom: 48px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgt-12</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-top: 48px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgr-12</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-right: 48px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgb-12</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-bottom: 48px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgl-12</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-left: 48px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mg-14</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin: 56px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgx-14</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-left: 56px;<br>margin-right: 56px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgy-14</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-top: 56px;<br>margin-bottom: 56px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgt-14</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-top: 56px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgr-14</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-right: 56px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgb-14</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-bottom: 56px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgl-14</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-left: 56px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mg-16</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin: 64px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgx-16</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-left: 64px;<br>margin-right: 64px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgy-16</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-top: 64px;<br>margin-bottom: 64px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgt-16</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-top: 64px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgr-16</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-right: 64px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgb-16</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-bottom: 64px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgl-16</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-left: 64px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mg-20</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin: 80px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgx-20</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-left: 80px;<br>margin-right: 80px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgy-20</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-top: 80px;<br>margin-bottom: 80px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgt-20</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-top: 80px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgr-20</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-right: 80px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgb-20</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-bottom: 80px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgl-20</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-left: 80px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mg-24</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin: 96px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgx-24</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-left: 96px;<br>margin-right: 96px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgy-24</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-top: 96px;<br>margin-bottom: 96px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgt-24</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-top: 96px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgr-24</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-right: 96px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgb-24</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-bottom: 96px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgl-24</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-left: 96px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mg-28</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin: 112px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgx-28</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-left: 112px;<br>margin-right: 112px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgy-28</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-top: 112px;<br>margin-bottom: 112px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgt-28</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-top: 112px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgr-28</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-right: 112px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgb-28</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-bottom: 112px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgl-28</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-left: 112px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mg-32</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin: 128px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgx-32</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-left: 128px;<br>margin-right: 128px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgy-32</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-top: 128px;<br>margin-bottom: 128px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgt-32</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-top: 128px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgr-32</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-right: 128px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgb-32</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-bottom: 128px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgl-32</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-left: 128px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mg-36</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin: 144px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgx-36</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-left: 144px;<br>margin-right: 144px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgy-36</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-top: 144px;<br>margin-bottom: 144px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgt-36</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-top: 144px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgr-36</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-right: 144px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgb-36</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-bottom: 144px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgl-36</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-left: 144px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mg-40</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin: 160px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgx-40</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-left: 160px;<br>margin-right: 160px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgy-40</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-top: 160px;<br>margin-bottom: 160px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgt-40</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-top: 160px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgr-40</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-right: 160px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgb-40</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-bottom: 160px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgl-40</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-left: 160px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mg-44</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin: 176px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgx-44</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-left: 176px;<br>margin-right: 176px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgy-44</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-top: 176px;<br>margin-bottom: 176px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgt-44</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-top: 176px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgr-44</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-right: 176px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgb-44</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-bottom: 176px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgl-44</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-left: 176px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mg-48</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin: 192px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgx-48</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-left: 192px;<br>margin-right: 192px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgy-48</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-top: 192px;<br>margin-bottom: 192px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgt-48</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-top: 192px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgr-48</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-right: 192px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgb-48</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-bottom: 192px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgl-48</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-left: 192px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mg-52</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin: 208px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgx-52</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-left: 208px;<br>margin-right: 208px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgy-52</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-top: 208px;<br>margin-bottom: 208px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgt-52</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-top: 208px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgr-52</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-right: 208px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgb-52</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-bottom: 208px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgl-52</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-left: 208px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mg-56</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin: 224px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgx-56</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-left: 224px;<br>margin-right: 224px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgy-56</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-top: 224px;<br>margin-bottom: 224px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgt-56</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-top: 224px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgr-56</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-right: 224px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgb-56</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-bottom: 224px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgl-56</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-left: 224px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mg-60</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin: 240px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgx-60</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-left: 240px;<br>margin-right: 240px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgy-60</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-top: 240px;<br>margin-bottom: 240px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgt-60</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-top: 240px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgr-60</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-right: 240px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgb-60</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-bottom: 240px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgl-60</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-left: 240px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mg-64</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin: 256px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgx-64</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-left: 256px;<br>margin-right: 256px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgy-64</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-top: 256px;<br>margin-bottom: 256px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgt-64</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-top: 256px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgr-64</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-right: 256px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgb-64</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-bottom: 256px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgl-64</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-left: 256px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mg-72</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin: 288px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgx-72</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-left: 288px;<br>margin-right: 288px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgy-72</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-top: 288px;<br>margin-bottom: 288px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgt-72</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-top: 288px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgr-72</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-right: 288px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgb-72</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-bottom: 288px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgl-72</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-left: 288px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mg-80</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin: 320px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgx-80</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-left: 320px;<br>margin-right: 320px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgy-80</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-top: 320px;<br>margin-bottom: 320px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgt-80</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-top: 320px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgr-80</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-right: 320px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgb-80</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-bottom: 320px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgl-80</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-left: 320px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mg-96</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin: 384px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgx-96</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-left: 384px;<br>margin-right: 384px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgy-96</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-top: 384px;<br>margin-bottom: 384px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgt-96</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-top: 384px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgr-96</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-right: 384px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgb-96</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-bottom: 384px;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgl-96</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-left: 384px;</td>
                        </tr>

                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mg-auto</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin: auto;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgx-auto</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-left: auto;<br>margin-right: auto;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgy-auto</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-top: auto;<br>margin-bottom: auto;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgt-auto</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-top: auto;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgr-auto</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-right: auto;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgb-auto</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-bottom: auto;</td>
                        </tr>
                        <tr>
                            <td class="py-2 pr-2 font-mono font-medium whitespace-nowrap border-t border-gray-800">mgl-auto</td>
                            <td class="py-2 pl-2 font-mono whitespace-pre border-t border-gray-800">margin-left: auto;</td>
                        </tr>
                    </tbody>
                </table>
                <div class="sticky bottom-0 h-px -mgt-px bg-gray-800"></div>
            </div>
        </section>

        <section class="mc-section">
            <h2 id="margin-for-one-side" class="mgt-5 pt-6 mgb-7 text-2xl">Добавить внешний отступ с одной стороны</h2>

            <div class="flex flex-col gap-y-2 py-4 px-6 rounded-2" style="background-color: #1e293b">
                <p class="text-base">
                    Используйте утилиты <span class="font-medium" style="color: #afaffc">mgt-*, mgr-*, mgb-*, mgl-*</span> для управления внешним отступом с одной стороны элемента.
                </p>

                <p class="text-base">
                    Например, <span class="font-medium" style="color: #afaffc">mgt-6</span> добавит <span class="font-medium" style="color: #afaffc">24px</span> отступ сверху элемента,
                    <span class="font-medium" style="color: #afaffc">mgr-4</span> добавит <span class="font-medium" style="color: #afaffc">16px</span> отступ справа от элемента,
                    <span class="font-medium" style="color: #afaffc">mgb-8</span> добавит <span class="font-medium" style="color: #afaffc">32px</span>
                    отступ снизу элемента и <span class="font-medium" style="color: #afaffc">mgl-2</span> добавит <span class="font-medium" style="color: #afaffc">8px</span> отступ слева от элемента.
                </p>
            </div>

            <div class="mgt-8 bg-gray-900 border border-gray-800 rounded-xl">
                <div class="relative font-mono font-bold text-sm leading-1.35 h-56">
                    <div class="absolute top-0 left-1/2 bg-gray-800 -translate-x-1/2 md:-mgl-24">
                        <div class="bg-blue-500 rounded-lg p-4 mgt-6">mgt-6</div>
                    </div>
                    <div class="absolute right-0 top-1/2 bg-gray-800 -translate-y-1/2">
                        <div class="bg-blue-500 rounded-lg p-4 mgr-4">mgr-4</div>
                    </div>
                    <div class="absolute bottom-0 left-1/2 bg-gray-800 -translate-x-1/2 md:mgl-24">
                        <div class="bg-blue-500 rounded-lg p-4 mgb-8">mgb-8</div>
                    </div>
                    <div class="absolute left-0 top-1/2 bg-gray-800 -translate-y-1/2">
                        <div class="bg-blue-500 rounded-lg p-4 mgl-2">mgl-2</div>
                    </div>
                </div>
            </div>

            <div class="relative mgt-4">
                <div class="editor editor-readonly-js rounded-lg" data-lang="html" data-theme="tomorrow_night_blue" style="height:113px">
<div class="mgt-6 ...">mgt-6</div>
<div class="mgr-4 ...">mgr-4</div>
<div class="mgb-8 ...">mgb-8</div>
<div class="mgl-2 ...">mgl-2</div>
                </div>
            </div>
        </section>

        <section class="mc-section">
            <h2 id="horizontal-margin" class="mgt-5 pt-6 mgb-7 text-2xl">Добавить горизонтальный внешний отступ</h2>

            <p class="inline-block py-4 px-6 rounded-2 text-base" style="background-color: #1e293b">
                Используйте <span class="font-medium" style="color: #afaffc">mgx-*</span> утилиты для управления горизонтальным внешним отступом элемента.
            </p>

            <div class="mgt-8 p-8 bg-gray-900 border border-gray-800 rounded-xl">
                <div class="flex justify-center font-mono font-bold text-sm leading-1.35">
                    <div class="rounded-lg bg-gray-800">
                        <div class="p-4 bg-blue-500 rounded-lg mgx-8">mgx-8</div>
                    </div>
                </div>
            </div>

            <div class="relative mgt-4">
                <div class="editor editor-readonly-js rounded-lg" data-lang="html" data-theme="tomorrow_night_blue" style="height:52px">
<div class="mgx-8 ...">mgx-8</div>
                </div>
            </div>
        </section>

        <section class="mc-section">
            <h2 id="vertical-margin" class="mgt-5 pt-6 mgb-7 text-2xl">Добавить вертикальный внешний отступ</h2>

            <p class="inline-block py-4 px-6 rounded-2 text-base" style="background-color: #1e293b">
                Используйте <span class="font-medium" style="color: #afaffc">mgy-*</span> утилиты для управления вертикальным внешним отступом элемента.
            </p>

            <div class="mgt-8 p-8 bg-gray-900 border border-gray-800 rounded-xl">
                <div class="flex justify-center font-mono font-bold text-sm leading-1.35">
                    <div class="rounded-lg bg-gray-800">
                        <div class="p-4 bg-blue-500 rounded-lg mgy-8">mgy-8</div>
                    </div>
                </div>
            </div>

            <div class="relative mgt-4">
                <div class="editor editor-readonly-js rounded-lg" data-lang="html" data-theme="tomorrow_night_blue" style="height:52px">
<div class="mgy-8 ...">mgy-8</div>
                </div>
            </div>
        </section>

        <section class="mc-section">
            <h2 id="margin-for-all-sides" class="mgt-5 pt-6 mgb-7 text-2xl">Добавить внешние отступы со всех сторон</h2>

            <p class="inline-block py-4 px-6 rounded-2 text-base" style="background-color: #1e293b">
                Используйте <span class="font-medium" style="color: #afaffc">mg-*</span> утилиты для управления внешними отступами со всех сторон элемента.
            </p>

            <div class="mgt-8 p-8 bg-gray-900 border border-gray-800 rounded-xl">
                <div class="flex justify-center font-mono font-bold text-sm leading-1.35">
                    <div class="bg-gray-800 rounded-lg">
                        <div class="bg-blue-500 p-4 mg-8 rounded-lg">mg-8</div>
                    </div>
                </div>
            </div>

            <div class="relative mgt-4">
                <div class="editor editor-readonly-js rounded-lg" data-lang="html" data-theme="tomorrow_night_blue" style="height:52px">
<div class="mg-8 ...">mg-8</div>
                </div>
            </div>
        </section>

        <section class="mc-section">
            <h2 id="margin-negative-values" class="mgt-5 pt-6 mgb-7 text-2xl">Использование отрицательных значений</h2>

            <p class="inline-block py-4 px-6 rounded-2 text-base" style="background-color: #1e293b">
                Чтобы использовать отрицательное значение для внешних отступов, добавьте к имени класса дефис, чтобы преобразовать его в отрицательное значение.
            </p>

            <div class="mgt-8 p-8 bg-gray-900 border border-gray-800 rounded-xl">
                <div class="flex justify-center font-mono font-bold text-sm leading-1.35">
                    <div class="flex flex-col items-center">
                        <div class="relative w-36 h-16 bg-gray-800 rounded-md overflow-hidden"></div>
                        <div class="relative -mgt-8 bg-blue-500 rounded-md p-4">-mgt-8</div>
                    </div>
                </div>
            </div>

            <div class="relative mgt-4">
                <div class="editor editor-readonly-js rounded-lg" data-lang="html" data-theme="tomorrow_night_blue" style="height:74px">
<div class="w-36 h-16 bg-gray-800 ..."></div>
<div class="-mgt-8 bg-blue-500 ...">-mgt-8</div>
                </div>
            </div>
        </section>

        <section class="mc-section">
            <h2 id="hover-focus-and-other-states" class="mgt-5 pt-6 mgb-7 text-2xl">Наведение, фокус и другие состояния</h2>

            <p class="inline-block py-4 px-6 rounded-2 text-base" style="background-color: #1e293b">
                Classes-v2 позволяет вам условно применять классы утилит в разных состояниях с помощью модификаторов.
                Например, используйте <span class="font-medium" style="color: #afaffc">hover:mgt-8</span> для применения <span class="font-medium" style="color: #afaffc">mgt-8</span> утилиты только при наведении.
            </p>

            <div class="relative mgt-4">
                <div class="editor editor-readonly-js rounded-lg" data-lang="html" data-theme="tomorrow_night_blue" style="height:95px">
<div class="mgt-4 hover:mgt-8">
    <!-- ... -->
</div>
                </div>
            </div>
        </section>

        <section class="mc-section">
            <h2 id="media-queries" class="mgt-5 pt-6 mgb-7 text-2xl">Модификаторы медиа-запросов</h2>

            <p class="inline-block py-4 px-6 rounded-2 text-base" style="background-color: #1e293b">
                Вы также можете использовать модификаторы медиа-запросов. Например, используйте <span class="font-medium" style="color: #afaffc">md:mgt-8</span>, чтобы
                применить <span class="font-medium" style="color: #afaffc">mgt-8</span> утилиту только на экранах среднего размера и выше.
            </p>

            <div class="relative mgt-4">
                <div class="editor editor-readonly-js rounded-lg" data-lang="html" data-theme="tomorrow_night_blue" style="height:95px">
<div class="mgt-4 md:mgt-8">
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
<div class="mg-150 md:mg-300 lg:mg-600 xl:mg-1200"></div>

<div class="mgx-150 md:mgx-300 lg:mgx-600 xl:mgx-1200"></div>

<div class="mgy-150 md:mgy-300 lg:mgy-600 xl:mgy-1200"></div>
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
<div class="mgy-[calc(100%-50px)]">
    <!-- ... -->
</div>

<div class="mgx-[calc(120px/2*100)]">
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
<div class="!mg-4 sm:mg-10 md:mg-16 lg:mg-32 xl:mg-40">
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