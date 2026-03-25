<div class="card mb-4">
    <div class="card-body">
        <form method="POST" action="./index.php">
            <div class="row mb-3">
                <div class="col-md-4">
                    <label for="n" class="form-label">Cantidad de números (n):</label>
                    <input type="number" class="form-control" id="n" name="n" value="<?php echo htmlspecialchars($data['n'] ?? 10, ENT_QUOTES, 'UTF-8'); ?>" min="1" max="1000" required>
                </div>
                <div class="col-md-4">
                    <label for="min" class="form-label">Valor mínimo (opcional):</label>
                    <input type="number" class="form-control" id="min" name="min" value="<?php echo htmlspecialchars($data['min'] ?? 1, ENT_QUOTES, 'UTF-8'); ?>">
                </div>
                <div class="col-md-4">
                    <label for="max" class="form-label">Valor máximo (opcional):</label>
                    <input type="number" class="form-control" id="max" name="max" value="<?php echo htmlspecialchars($data['max'] ?? 10000, ENT_QUOTES, 'UTF-8'); ?>">
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">Generar</button>
                </div>
            </div>
        </form>
    </div>
</div>
