<?php
        $nueva_contrasena = '1234'; // ¡Cambia esto por tu nueva contraseña!
        $hash_contrasena = password_hash($nueva_contrasena, PASSWORD_DEFAULT);
        echo $hash_contrasena;
        ?>