<?php require "partials/header.php" ?>


<h1>Seleccione un valor para definicion de colores</h1>

<form action="colores-def.php" method="POST">
    <label for="valor">Elige un color</label>
    <select name="valor" id="valor">
        <option value="verde">Verde</option>
        <option value="amarillo">Amarillo</option>
        <option value="azul">Azul</option>
        <option value="rojo">Rojo</option>
    </select>
    <input type="submit" value="Ver mensaje">


</form>



<?php require "partials/footer.php" ?>