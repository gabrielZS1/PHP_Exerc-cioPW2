<!DOCTYPE html>
<html>
<body>
    <p text_align="center">SETEMBRO</p>
    <table border="1" cellpadding="5">
        <tr>
            <th>D</th>
            <th>S</th>
            <th>T</th>
            <th>Q</th>
            <th>Q</th>
            <th>S</th>
            <th>S</th>
        </tr>
            <?php
                // loop
                for ($diasemana = 1; $diasemana <= 30; $diasemana++) {
                    echo "<td>$diasemana</td>";

                    // se for múltiplo de 7 quebra a linha
                    if ($diasemana % 7 == 0) {
                        echo "</tr><tr>";
                    }
                }
            ?>
        </tr>
    </table>
</body>
</html>