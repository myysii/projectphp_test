<!DOCTYPE html>
<html>
<head>
    <title>PHP test</title>
    <style>
        table {
            border-collapse: collapse;
        }
        td.topic, td.subtopic, th {
            border: 1px solid black;
            padding: 5px 10px;
            cursor: pointer;
        }
        td.subtopic-content{
            vertical-align: top;
        }
        .active {
            background: yellow;
        } 
    </style>
</head>
<body>
    <?php
    $topics = [
        "Тема 1" => [
            ["Подтема 1.1", "Некий текст, привязанный к Подтеме 1.1"],
            ["Подтема 1.2", "Некий текст, привязанный к Подтеме 1.2"],
            ["Подтема 1.3", "Некий текст, привязанный к Подтеме 1.3"]
        ],
        "Тема 2" => [
            ["Подтема 2.1", "Некий текст, привязанный к Подтеме 2.1"],
            ["Подтема 2.2", "Некий текст, привязанный к Подтеме 2.2"],
            ["Подтема 2.3", "Некий текст, привязанный к Подтеме 2.3"]
        ]
    ];
    echo "<table border='1' cellspacing='0' cellpadding='5' id='topicsTable'>";
    echo "<thead>
            <tr>
                <th>Тема</th>
                <th>Подтема</th>
                <th>Содержание</th>
            </tr>
        </thead>";
    echo "<tbody>";
        $rows = 0;
    foreach($topics as $topic => $items){
        $rows += count($items);
    };
    $firstContent = true;
    foreach($topics as $topic => $items){
        $firstRow=true;
        foreach($items as $key => $value){
            
            echo "<tr>";
            if ($firstRow) {
                echo "<td class='topic'>$topic</td>";
                $firstRow = false;
            } else {
                echo "<td class='topic'></td>";                
            }
            echo "<td class='subtopic' data-content='" . htmlspecialchars($value[1], ENT_QUOTES) . "'>$value[0]</td>";
            
            if($firstContent){
                echo "<td class='subtopic-content' rowspan='$rows'></td>";
                $firstContent = false;
            }
            echo "</tr>";
        };
        
    }
    echo "</tbody></table>";
    ?>

    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const topics = document.querySelectorAll(".topic");
            const subtopics = document.querySelectorAll(".subtopic");
            const contentCell = document.querySelector(".subtopic-content");

            // Здесь реализуем вывод содержания и выделение подтемы 1.1 при новой загрузке страницы
            const firstRow = document.querySelector("tbody tr");
            if (firstRow) {
                const topicCell = firstRow.querySelector(".topic");
                const subtopicCell = firstRow.querySelector(".subtopic");

                if (topicCell && subtopicCell && contentCell) {
                    // Выделяем тему и подтему первой строки
                    topicCell.classList.add("active");
                    subtopicCell.classList.add("active");

                    // Вставляем содержание в объединённую ячейку
                    const content = subtopicCell.getAttribute("data-content") || "";
                    contentCell.textContent = content;
                }
            }

            // Здесь реализуем выделение цветом подтемы и её темы при нажатии
            subtopics.forEach(subtopicCell => {
                subtopicCell.addEventListener("click", () => {

                    contentCell.textContent = subtopicCell.getAttribute("data-content");

                    // Если предыдущие подтемы/темы были выделены цветом, то убираем цвет
                    document.querySelectorAll(".subtopic.active, .topic.active").forEach(el => {
                        el.classList.remove("active");
                    });

                    // Добавляем выделение выбранной ячейке подтемы
                    subtopicCell.classList.add("active");

                    // Находим соответствующую ячейку темы
                    let parentRow = subtopicCell.parentElement;
                    let topicCell = null;

                    // Идем по строкам вверх, чтобы найти ячейку темы с текстом
                    while (parentRow) {
                        let newTopicCell = parentRow.querySelector(".topic");
                        // Проверка на пустоту ячеек, и если тема найдена, цикл прерываем
                        if (newTopicCell && newTopicCell.textContent.trim() !== "") {
                            topicCell = newTopicCell;
                            newTopicCell = null;
                            break;
                        }
                        // Идём дальше по циклу тем
                        parentRow = parentRow.previousElementSibling;
                    }

                    // Закрашиваем найденную тему в нужный цвет
                    if (topicCell) {
                        topicCell.classList.add("active");
                    }
                });
            });

            // Здесь реализуем выделение цветом темы и её первой подтемы при нажатии
            topics.forEach(newTopicCell => {
                newTopicCell.addEventListener("click", () => {
                    document.querySelectorAll(".subtopic.active, .topic.active").forEach(el => {
                        el.classList.remove("active");
                    });

                    
                    // Находим соответствующую ячейку подтемы
                    let tr = newTopicCell.parentElement;  
                    subtopicCell = null;                

                    // Идем по строкам вверх, чтобы найти ячейку темы с текстом и только в этом случае выделить подтему
                    while (tr) {
                        let newTopicCell = tr.querySelector(".topic");
                        let firstSubtopicCell = tr.querySelector(".subtopic");
                        // Проверка на пустоту ячеек, и если тема найдена, цикл прерываем
                        if (newTopicCell && newTopicCell.textContent.trim() !== "") {
                            newTopicCell.classList.add("active")
                            subtopicCell = firstSubtopicCell;
                            break;
                        }
                        // Идём дальше по циклу
                        tr = tr.previousElementSibling;
                    }

                    // Закрашиваем первую подтему
                    if (subtopicCell) {
                        // Выделяем первую подтему
                        subtopicCell.classList.add("active");
                        if (contentCell) {
                            contentCell.textContent = subtopicCell.getAttribute("data-content");
                        }
                    }
                });
            });
        });
    </script>

</body>
</html>