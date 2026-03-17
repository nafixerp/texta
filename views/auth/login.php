<?php
/**
 * Login Page
 */
use App\Helpers\Helper;

$error = $error ?? '';
?>
<div class="login-page">
    <div class="login-card">
        <div class="login-header">
            <h1 class="login-logo">Texta ERP</h1>
            <p class="login-subtitle">Textile &amp; Mobile Shop Management</p>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-error">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="/login" class="login-form">
            <input type="hidden" name="csrf_token" value="<?= Helper::csrf() ?>">

            <div class="form-group">
                <label for="email" class="form-label">Email Address</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    class="form-control"
                    placeholder="Enter your email"
                    value="<?= htmlspecialchars($email ?? '') ?>"
                    required
                    autofocus
                >
            </div>

            <div class="form-group">
                <label for="password" class="form-label">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    class="form-control"
                    placeholder="Enter your password"
                    required
                >
            </div>

            <button type="submit" class="btn btn-primary btn-block">Login</button>
        </form>
    </div>
</div>
