<?php
$error = $error ?? null;
$e = $e ?? static fn (mixed $value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
?>
<section class="auth-wrap">
    <div class="auth-copy">
        <div class="eyebrow">AGRI DRONE 360 · ACCOUNT</div>
        <h1>Trở lại điều hành đội bay.</h1>
        <p>Đăng nhập để theo dõi drone, lịch bảo dưỡng, chẩn đoán AI và các đơn dịch vụ của bạn.</p>
    </div>
    <form class="panel auth-form" method="post" action="index.php?route=login">
        <h2>Đăng nhập</h2><?php if ($error): ?><div class="form-error"><?= $e($error) ?></div><?php endif; ?><label>Email<input type="email" name="email" required autocomplete="email"></label><label>Mật khẩu<input type="password" name="password" required autocomplete="current-password"></label><button class="button primary" type="submit">Đăng nhập →</button>
        <p class="form-note">Chưa có tài khoản? <a href="index.php?route=register">Tạo tài khoản</a></p>
    </form>
</section>
<style>
    .auth-wrap {
        display: grid;
        grid-template-columns: 1fr 420px;
        gap: 50px;
        align-items: center;
        min-height: 600px
    }

    .auth-copy h1 {
        font-size: clamp(42px, 5vw, 72px);
        font-weight: 400;
        line-height: .98;
        max-width: 600px;
        margin: 18px 0
    }

    .auth-copy p {
        font: 15px Arial;
        color: var(--muted);
        max-width: 480px;
        line-height: 1.7
    }

    .auth-form {
        display: grid;
        gap: 14px
    }

    .auth-form h2 {
        font-size: 30px;
        font-weight: 400;
        margin: 0 0 10px
    }

    .auth-form label {
        font: 12px Arial;
        color: var(--muted);
        display: grid;
        gap: 7px
    }

    .auth-form input {
        border: 1px solid var(--line);
        border-radius: 5px;
        padding: 13px;
        font: 14px Arial
    }

    .form-error {
        background: #fff0ed;
        color: var(--red);
        padding: 11px;
        border-radius: 5px;
        font: 12px Arial;
        line-height: 1.5
    }

    .form-note {
        font: 12px Arial;
        color: var(--muted);
        text-align: center
    }

    .form-note a {
        color: var(--green);
        font-weight: 700
    }

    @media(max-width:750px) {
        .auth-wrap {
            grid-template-columns: 1fr;
            gap: 20px
        }

        .auth-copy h1 {
            font-size: 44px
        }

        .auth-form {
            max-width: none
        }
    }
</style>