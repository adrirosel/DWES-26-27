<h2>Iniciar sesion</h2>
<?php if($error !== null):?>
    <p><?= \App\Soporte\e($error) ?></p>
<?php endif;?>

<form method="post">
    <label for="email">Correo:</label>
    <input type="text" name="email" id="email">
    <label for="clave">Contraseña</label>
    <input type="password" name="clave" id="clave">
    <button>Iniciar sesion</button>
</form>