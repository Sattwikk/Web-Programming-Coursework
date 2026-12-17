<?php
// ===== Mission 1: Create the matrix =====
$matrix = array(
    array(1, 2, 3),
    array(4, 5, 6),
    array(7, 8, 9)
);
$original = $matrix;

// ===== Mission 2: Access elements (before any changes) =====
$topLeft     = $matrix[0][0]; // 1
$center      = $matrix[1][1]; // 5
$bottomRight = $matrix[2][2]; // 9

// ===== Mission 3: Modify existing elements =====
$matrix[1][2] = 10;  // was 6
$matrix[2][1] = 15;  // was 8
$modified = $matrix;

// ===== Mission 4: Add new elements =====
$matrix[2][] = 11;                 // append one cell to row index 2
$matrix[] = array(10, 11, 12, 13); // append a whole new row

// ===== Mission 5: Count dimensions =====
$rowCount   = count($matrix);
$rowLengths = array();
$totalCells = 0;
foreach ($matrix as $rowIndex => $row) {
    $rowLengths[$rowIndex] = count($row);
    $totalCells += count($row);
}

// ===== Bonus: maximum value (start from a real cell, not 0) =====
$max = null;
foreach ($matrix as $row) {
    foreach ($row as $cell) {
        if ($max === null || $cell > $max) {
            $max = $cell;
        }
    }
}

// ===== Mission 6: Render with nested foreach loops =====
// Cells that differ from $original (or did not exist there) get a label + double border.
function renderMatrix(array $rows, string $caption, array $baseline): void
{
    echo "<table><caption>" . htmlspecialchars($caption, ENT_QUOTES, 'UTF-8') . "</caption><tbody>";
    foreach ($rows as $r => $row) {
        echo "<tr><th scope=\"row\">Row $r</th>";
        foreach ($row as $c => $cell) {
            if (!isset($baseline[$r][$c])) {
                echo "<td class=\"changed\">" . $cell . "<span class=\"tag\">new</span></td>";
            } elseif ($baseline[$r][$c] !== $cell) {
                echo "<td class=\"changed\">" . $cell . "<span class=\"tag\">changed</span></td>";
            } else {
                echo "<td>" . $cell . "</td>";
            }
        }
        echo "</tr>";
    }
    echo "</tbody></table>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Matrix Mayhem | PHP Dashboard</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; background: #eef3fa; color: #17243a; font: 16px/1.6 system-ui, sans-serif; }
        header, main { max-width: 1240px; margin: auto; padding: 28px; }
        header h1 { margin-bottom: 8px; }
        main { display: grid; grid-template-columns: minmax(0, 2fr) minmax(280px, 1fr); gap: 24px; align-items: start; }
        section, aside { background: #fff; border: 1px solid #cbd8ec; border-radius: 14px; padding: 24px; }
        .matrix-wrap { overflow-x: auto; }
        table { border-collapse: collapse; margin-bottom: 28px; }
        caption { text-align: left; font-weight: 700; padding: 10px 0; }
        th { padding: 14px 16px; text-align: right; color: #4a5b78; font-weight: 600; }
        td { padding: 14px 20px; border: 1px solid #b5c7e2; text-align: center; min-width: 64px; }
        td.changed { border: 3px double #2459d4; background: #f1f6ff; font-weight: 700; }
        .tag { display: block; font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: .05em; color: #2459d4; }
        .stat { background: #e8eff9; border-left: 4px solid #2459d4; padding: 14px; margin: 12px 0; }
        .stat strong { display: block; }
        pre { background: #f6f8fc; border: 1px solid #cbd8ec; border-radius: 8px; padding: 12px; font-size: 13px; max-height: 260px; overflow: auto; }
        code { font-family: Consolas, monospace; }
        .legend { font-size: 14px; color: #4a5b78; }
    </style>
</head>
<body>
    <header>
        <h1>Matrix Mayhem: control room</h1>
        <p>Student name: Sattwik Bhattacharjee | Individual assignment - no teams | Desktop web</p>
        <p>Due: <time datetime="2026-10-21T16:15:00-04:00">October 21, 2026 at 4:15 p.m. EDT</time></p>
    </header>
    <main>
        <section>
            <h2>Matrix evolution</h2>
            <p class="legend">Cells with a double border and a label were changed or added compared with the original matrix.</p>
            <div class="matrix-wrap">
                <?php
                renderMatrix($original, 'Original / 3 x 3', $original);
                renderMatrix($modified, 'Modified / two values changed', $original);
                renderMatrix($matrix, 'Expanded / final state', $original);
                ?>
            </div>
            <h3>Original structure (print_r)</h3>
            <pre><?php print_r($original); ?></pre>
        </section>
        <aside>
            <h2>Array telemetry</h2>
            <div class="stat">
                <strong>Coordinate readout (original)</strong>
                <?php
                echo "Element at [0][0]: " . $topLeft . "<br>";
                echo "Element at [1][1]: " . $center . "<br>";
                echo "Element at [2][2]: " . $bottomRight . "<br>";
                ?>
            </div>
            <div class="stat">
                <strong>Modifications</strong>
                [1][2]: 6 &rarr; <?php echo $modified[1][2]; ?><br>
                [2][1]: 8 &rarr; <?php echo $modified[2][1]; ?>
            </div>
            <div class="stat">
                <strong>Dimensions (final)</strong>
                <?php
                echo "Number of rows: " . $rowCount . "<br>";
                foreach ($rowLengths as $i => $len) {
                    echo "Row $i length: " . $len . "<br>";
                }
                echo "Total numeric cells: " . $totalCells;
                ?>
            </div>
            <div class="stat">
                <strong>Bonus: maximum value</strong>
                <?php echo $max; ?>
            </div>
            <h3>Why the rows have different lengths</h3>
            <p>A PHP multidimensional array is an array of separate arrays, so each row keeps its own length.
            <code>$matrix[2][] = 11</code> appended one cell to row 2 only, making it 4 long, and
            <code>$matrix[] = [10, 11, 12, 13]</code> added a new 4-cell row. Rows 0 and 1 stay at 3.
            That is why <code>count($matrix)</code> is <?php echo $rowCount; ?> (the rows), while the
            total cell count is <?php echo $totalCells; ?>.</p>
        </aside>
    </main>
</body>
</html>
