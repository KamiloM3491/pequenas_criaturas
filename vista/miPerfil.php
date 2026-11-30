<?php if (isset($_SESSION['usuario']) && $_SESSION['usuario']->getIdRol() == 2): ?>

    <div class="user-information">

                    <strong>
                        <?= htmlspecialchars(
                            $_SESSION['usuario']->getNombre() . ' ' .
                            $_SESSION['usuario']->getApellido(),
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>
                    </strong>

                </div>

                <a href="<?= CERRAR_SESION['url'] ?>"
                   class="logout-button">
                    <i class="fas fa-arrow-right-from-bracket"></i>
                    <span>Cerrar sesión</span>
                </a>
                <?php else: ?>

    <div class="admin-access-denied">

        <i class="fas fa-lock"></i>

        <h2>Acceso restringido</h2>

        <p>
            No tienes permisos para acceder a esta página.
        </p>

    </div>

<?php endif; ?>