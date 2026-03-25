<div class="card">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">Resultados</h5>
    </div>
    <div class="card-body p-0">
        <table class="table table-striped table-bordered table-hover mb-0">
            <thead class="table-dark">
                <tr>
                    <th>Índice</th>
                    <th>Número aleatorio</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($numbers as $index => $num): ?>
                <tr>
                    <td><?php echo htmlspecialchars($index + 1, ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars($num, ENT_QUOTES, 'UTF-8'); ?></td>
                </tr>
                <?php endforeach; ?>
                <tr class="table-success">
                    <td><strong>Estadísticas</strong></td>
                    <td>
                        <strong>Suma:</strong> <?php echo htmlspecialchars($stats['sum'], ENT_QUOTES, 'UTF-8'); ?> | 
                        <strong>Promedio:</strong> <?php echo htmlspecialchars(number_format($stats['average'], 2), ENT_QUOTES, 'UTF-8'); ?> | 
                        <strong>Mínimo:</strong> <?php echo htmlspecialchars($stats['min'], ENT_QUOTES, 'UTF-8'); ?> | 
                        <strong>Máximo:</strong> <?php echo htmlspecialchars($stats['max'], ENT_QUOTES, 'UTF-8'); ?>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
