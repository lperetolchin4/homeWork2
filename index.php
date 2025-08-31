<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>PHP — Нечётные числа</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">

    <!-- Блок 1: Вывод N нечетных чисел -->
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <h5 class="card-title text-center mb-3">Нечётные числа</h5>
            <?php
            $N = 15; // количество нечётных чисел, можно менять

            // генерируем первые N нечётных чисел
            $oddNumbers = [];
            $num = 1;
            while (count($oddNumbers) < $N) {
                if ($num % 2 !== 0) {
                    $oddNumbers[] = $num;
                }
                $num++;
            }

            // считаем среднее
            $sum = array_sum($oddNumbers);
            $average = $sum / $N;

            // вывод чисел в прямом порядке
            echo "<p><strong>Прямой порядок:</strong></p>";
            foreach ($oddNumbers as $val) {
                echo "<span style='font-size: {$N}px; color: red;'>{$val}</span>; ";
            }

            // вывод чисел в обратном порядке
            echo "<hr>";
            echo "<p><strong>Обратный порядок:</strong></p>";
            foreach (array_reverse($oddNumbers) as $val) {
                echo "<span style='font-size: {$N}px; color: red;'>{$val}</span>; ";
            }

            // вывод среднего
            echo "<hr>";
            echo "<p><strong>Среднее значение:</strong> ".number_format($average, 2, '.', ' ')."</p>";
            ?>
        </div>
    </div>

        <!-- Блок 2: Подсчёт 4-значных чисел по условиям (c–f) -->
    <div class="card shadow-sm border-0 mt-4">
        <div class="card-body">
            <h5 class="card-title text-center mb-3">4-значные числа: условия (c–f)</h5>
            <?php
            $cntPal = 0;   // c) зеркальные
            $cntEven = 0;  // d) все цифры чётные
            $cntOdd = 0;   // e) все цифры нечётные
            $cntDesc = 0;  // f) цифры строго убывают (4321)

            // Небольшие примеры для проверки (покажем не более 12 штук на каждое условие)
            $samples = [
                'pal'  => [],
                'even' => [],
                'odd'  => [],
                'desc' => [],
            ];
            $maxSamples = 12;

            for ($n = 1000; $n <= 9999; $n++) {
                $s = (string)$n;
                $digits = array_map('intval', str_split($s));

                // c) зеркальные (палиндром)
                $isPal = ($s === strrev($s));
                if ($isPal) {
                    $cntPal++;
                    if (count($samples['pal']) < $maxSamples) $samples['pal'][] = $n;
                }

                // d) все цифры чётные
                $isAllEven = true;
                foreach ($digits as $d) {
                    if ($d % 2 !== 0) { $isAllEven = false; break; }
                }
                if ($isAllEven) {
                    $cntEven++;
                    if (count($samples['even']) < $maxSamples) $samples['even'][] = $n;
                }

                // e) все цифры нечётные
                $isAllOdd = true;
                foreach ($digits as $d) {
                    if ($d % 2 !== 1) { $isAllOdd = false; break; }
                }
                if ($isAllOdd) {
                    $cntOdd++;
                    if (count($samples['odd']) < $maxSamples) $samples['odd'][] = $n;
                }

                // f) цифры идут строго по убыванию: d1>d2>d3>d4
                if ($digits[0] > $digits[1] && $digits[1] > $digits[2] && $digits[2] > $digits[3]) {
                    $cntDesc++;
                    if (count($samples['desc']) < $maxSamples) $samples['desc'][] = $n;
                }
            }
            ?>

            <div class="table-responsive mb-3">
                <table class="table table-bordered align-middle text-center">
                    <thead class="table-light">
                        <tr>
                            <th>Условие</th>
                            <th>Описание</th>
                            <th>Количество</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><strong>c</strong></td>
                            <td>Зеркальные (палиндромы, например 2112)</td>
                            <td><?= number_format($cntPal, 0, '.', ' ') ?></td>
                        </tr>
                        <tr>
                            <td><strong>d</strong></td>
                            <td>Все цифры чётные</td>
                            <td><?= number_format($cntEven, 0, '.', ' ') ?></td>
                        </tr>
                        <tr>
                            <td><strong>e</strong></td>
                            <td>Все цифры нечётные</td>
                            <td><?= number_format($cntOdd, 0, '.', ' ') ?></td>
                        </tr>
                        <tr>
                            <td><strong>f</strong></td>
                            <td>Цифры строго убывают (например, 4321)</td>
                            <td><?= number_format($cntDesc, 0, '.', ' ') ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="row row-cols-1 row-cols-md-2 g-3">
                <div class="col">
                    <div class="border rounded p-3 h-100">
                        <h6 class="mb-2">Примеры (c): палиндромы</h6>
                        <p class="mb-0 small text-muted">
                            <?= htmlspecialchars(implode(', ', $samples['pal']), ENT_QUOTES, 'UTF-8') ?>
                        </p>
                    </div>
                </div>
                <div class="col">
                    <div class="border rounded p-3 h-100">
                        <h6 class="mb-2">Примеры (d): все цифры чётные</h6>
                        <p class="mb-0 small text-muted">
                            <?= htmlspecialchars(implode(', ', $samples['even']), ENT_QUOTES, 'UTF-8') ?>
                        </p>
                    </div>
                </div>
                <div class="col">
                    <div class="border rounded p-3 h-100">
                        <h6 class="mb-2">Примеры (e): все цифры нечётные</h6>
                        <p class="mb-0 small text-muted">
                            <?= htmlspecialchars(implode(', ', $samples['odd']), ENT_QUOTES, 'UTF-8') ?>
                        </p>
                    </div>
                </div>
                <div class="col">
                    <div class="border rounded p-3 h-100">
                        <h6 class="mb-2">Примеры (f): строго убывающие цифры</h6>
                        <p class="mb-0 small text-muted">
                            <?= htmlspecialchars(implode(', ', $samples['desc']), ENT_QUOTES, 'UTF-8') ?>
                        </p>
                    </div>
                </div>
            </div>

            <p class="text-muted small mt-3 mb-0">
                Диапазон рассмотрения: все 4-значные числа от 1000 до 9999 (без ведущих нулей).
            </p>
        </div>
    </div>

        <!-- Блок: 10 синих кругов в один ряд -->
    <div class="card shadow-sm border-0 mt-4">
        <div class="card-body">
            <h5 class="card-title text-center mb-3">10 кругов в один ряд</h5>
            <div class="overflow-auto">
                <div class="d-flex flex-nowrap gap-2 justify-content-start py-2">
                    <?php for ($i = 0; $i < 10; $i++): ?>
                        <span class="d-inline-block rounded-circle"
                              style="width:50px;height:50px;background:#0000ff;"></span>
                    <?php endfor; ?>
                </div>
            </div>
        </div>
    </div>

        <!-- Блок: Перевод из двоичной в шестнадцатеричную систему -->
    <div class="card shadow-sm border-0 mt-4">
        <div class="card-body">
            <h5 class="card-title text-center mb-3">Перевод: двоичная → шестнадцатеричная</h5>
            <?php
            // Исходное двоичное число (можно менять)
            $binary = '110101101011'; // пример

            $binaryTrimmed = trim($binary);
            if ($binaryTrimmed === '' || !preg_match('/^[01]+$/', $binaryTrimmed)) {
                echo "<p class='text-danger mb-0'>Ошибка: введите корректное двоичное число (только 0 и 1).</p>";
            } else {
                // Перевод в 16-ричную
                $hex = strtoupper(base_convert($binaryTrimmed, 2, 16));

                echo "<p><strong>Двоичное число:</strong> " . htmlspecialchars($binaryTrimmed, ENT_QUOTES, 'UTF-8') . "</p>";
                echo "<p class='mb-0'><strong>Шестнадцатеричное число:</strong> $hex</p>";
            }
            ?>
        </div>
    </div>

        <!-- Блок: Отображение числа в римской системе счисления -->
    <div class="card shadow-sm border-0 mt-4">
        <div class="card-body">
            <h5 class="card-title text-center mb-3">Число в римской системе счисления</h5>
            <?php
            // Исходное число (можно менять)
            $number = 1987;

            // Функция для перевода в римскую систему
            function toRoman($num) {
                $map = [
                    'M'  => 1000,
                    'CM' => 900,
                    'D'  => 500,
                    'CD' => 400,
                    'C'  => 100,
                    'XC' => 90,
                    'L'  => 50,
                    'XL' => 40,
                    'X'  => 10,
                    'IX' => 9,
                    'V'  => 5,
                    'IV' => 4,
                    'I'  => 1
                ];
                $result = '';
                foreach ($map as $roman => $value) {
                    while ($num >= $value) {
                        $result .= $roman;
                        $num -= $value;
                    }
                }
                return $result;
            }

            $roman = toRoman($number);

            echo "<p><strong>Число:</strong> $number</p>";
            echo "<p class='mb-0'><strong>Римское представление:</strong> $roman</p>";
            ?>
        </div>
    </div>

        <!-- Блок: Календарь текущего месяца -->
    <div class="card shadow-sm border-0 mt-4">
        <div class="card-body">
            <h5 class="card-title text-center mb-3">Календарь текущего месяца</h5>

            <style>
                /* Общие стили ячеек дней */
                .calendar-day {
                    cursor: default;
                    transition: background-color .2s ease, color .2s ease, box-shadow .2s ease;
                }
                /* Ховер для обычных будних дней: фон — чёрный, текст — белый */
                .day-weekday:hover {
                    background-color: #000 !important;
                    color: #fff !important;
                }
                /* Ховер для выходных/праздников: фон — красный, текст — белый */
                .day-holiday:hover {
                    background-color: #dc3545 !important; /* bootstrap danger */
                    color: #fff !important;
                }
                /* Обводка текущего дня */
                .today-box {
                    box-shadow: 0 0 0 .15rem rgba(13,110,253,.5); /* оттенок primary */
                    border-radius: .4rem;
                }
            </style>

            <?php
            // --- Параметры текущего месяца ---
            $year  = (int)date('Y');
            $month = (int)date('n');  // 1..12
            $todayDay   = (int)date('j');
            $todayMonth = (int)date('n');
            $todayYear  = (int)date('Y');

            // Названия месяцев и дней на русском
            $monthsRu = [1=>'Январь','Февраль','Март','Апрель','Май','Июнь','Июль','Август','Сентябрь','Октябрь','Ноябрь','Декабрь'];
            $weekRu   = ['Пн','Вт','Ср','Чт','Пт','Сб','Вс'];

            // Праздники (редактируйте под свою страну): формат 'm-d'
            $holidays = [
                '01-01','01-07','02-23','03-08','05-01','05-09','06-12','11-04'
            ];

            // Служебные расчёты
            $firstDayWeekN = (int)date('N', strtotime("$year-$month-01")); // 1(Пн)..7(Вс)
            $daysInMonth   = (int)date('t', strtotime("$year-$month-01"));

            // Рендер заголовка
            echo "<p class='text-center mb-3 fw-semibold'>".$monthsRu[$month]." $year</p>";
            ?>

            <div class="table-responsive">
                <table class="table table-bordered align-middle text-center mb-0">
                    <thead class="table-light">
                    <tr>
                        <?php foreach ($weekRu as $i => $w): ?>
                            <th class="<?= ($w==='Сб' || $w==='Вс') ? 'text-danger' : '' ?>"><?= $w ?></th>
                        <?php endforeach; ?>
                    </tr>
                    </thead>
                    <tbody>
                    <?php
                    $day = 1;
                    // Перебираем недели (максимум 6 строк для месяца)
                    for ($row = 0; $row < 6; $row++) {
                        echo "<tr>";
                        for ($col = 1; $col <= 7; $col++) {
                            // Первая неделя — пропуски до первого дня
                            if ($row === 0 && $col < $firstDayWeekN) {
                                echo "<td class='bg-light-subtle'>&nbsp;</td>";
                                continue;
                            }
                            if ($day > $daysInMonth) {
                                echo "<td class='bg-light-subtle'>&nbsp;</td>";
                                continue;
                            }

                            // Определяем, выходной/праздник ли день
                            $isWeekend = ($col >= 6); // Сб (6), Вс (7)
                            $md        = sprintf('%02d-%02d', $month, $day);
                            $isHoliday = in_array($md, $holidays, true);

                            $classes = ['calendar-day','py-2'];
                            if ($isWeekend || $isHoliday) {
                                $classes[] = 'text-danger';
                                $classes[] = 'fw-semibold';
                                $classes[] = 'day-holiday';
                            } else {
                                $classes[] = 'day-weekday';
                            }

                            // Текущий день — обводка синей рамкой (через box-shadow)
                            $isToday = ($day === $todayDay && $month === $todayMonth && $year === $todayYear);
                            if ($isToday) $classes[] = 'today-box';

                            $classAttr = implode(' ', $classes);

                            echo "<td class='$classAttr'>$day</td>";
                            $day++;
                        }
                        echo "</tr>";
                        if ($day > $daysInMonth) break;
                    }
                    ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

        <!-- Блок: Галерея из 10 изображений (img1–img10.jpg) -->
    <div class="card shadow-sm border-0 mt-4">
        <div class="card-body">
            <h5 class="card-title text-center mb-3">Галерея изображений из папки <code>img</code></h5>
            <div class="row row-cols-2 row-cols-sm-3 row-cols-md-5 g-3">
                <?php
                $dir = __DIR__ . '/img';
                for ($i = 1; $i <= 10; $i++) {
                    $file = "img{$i}.jpg";
                    $path = $dir . DIRECTORY_SEPARATOR . $file;
                    if (file_exists($path)) {
                        $safeFile = htmlspecialchars("img/$file", ENT_QUOTES, 'UTF-8');
                        echo '<div class="col">';
                        echo '  <div class="card h-100 border-0 shadow-sm">';
                        echo '      <img src="'.$safeFile.'" alt="'.$file.'" class="card-img-top img-fluid" style="width:200px;height:150px;object-fit:cover;" loading="lazy">';
                        echo '  </div>';
                        echo '</div>';
                    }
                }
                ?>
            </div>
        </div>
    </div>







</div>
</body>
</html>
