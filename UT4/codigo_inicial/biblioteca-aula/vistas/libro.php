<?php use function App\Soporte\e; ?>

<h2>Añadir libro</h2>
<?php if ($error !== null): ?>
    <p><?= e($error) ?></p>
<?php endif; ?>

<form method="post">
    <label for="titulo">Título</label>
    <input type="text" name="titulo" id="titulo" required>
    <button type="submit">Añadir libro</button>
</form>

<p><a href="index.php">Volver al catálogo</a></p>
