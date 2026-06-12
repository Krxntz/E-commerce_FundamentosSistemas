<?php
require_once '../includes/header.php';
?>

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-md-6">

            <div class="card shadow-lg border-0">

                <div class="card-body p-5">

                    <div class="text-center mb-4">

                        <i class="bi bi-shield-lock-fill text-primary"
                           style="font-size:70px;"></i>

                        <h2 class="fw-bold mt-3">
                            Recuperar contraseña
                        </h2>

                        <p class="text-muted">
                            Ingresa tu correo electrónico y te enviaremos un enlace para restablecer tu contraseña.
                        </p>

                    </div>

                    <?php if(isset($_GET['enviado'])): ?>

                        <div class="alert alert-success">
                            Hemos enviado un enlace de recuperación a tu correo.
                        </div>

                    <?php endif; ?>

                    <form method="POST" action="procesar_recuperacion.php">

                        <div class="mb-3">

                            <label class="form-label fw-semibold">
                                Correo electrónico
                            </label>

                            <input
                                type="email"
                                name="correo"
                                class="form-control form-control-lg"
                                placeholder="ejemplo@gmail.com"
                                required>

                        </div>

                        <div class="d-grid">

                            <button
                                type="submit"
                                class="btn btn-primary btn-lg">

                                <i class="bi bi-envelope-fill"></i>
                                Enviar enlace

                            </button>

                        </div>

                    </form>

                    <div class="text-center mt-4">

                        <a href="login.php"
                           class="text-decoration-none">

                            <i class="bi bi-arrow-left"></i>
                            Volver al inicio de sesión

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<?php
require_once '../includes/footer.php';
?>