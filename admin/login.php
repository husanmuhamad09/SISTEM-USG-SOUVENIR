<?php
require_once __DIR__ . '/../config.php';

if (!empty($_SESSION['admin'])) {
    header('Location: index.php');
    exit;
}

$loginFailedPopup = false;
$enteredUsername = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $enteredUsername = trim($_POST['username'] ?? '');
    $password = (string)($_POST['password'] ?? '');

    if ($enteredUsername === '' || $password === '') {
        $loginFailedPopup = true;
    } else {
        $stmt = $pdo->prepare("SELECT id_admin, username, password FROM admin WHERE username = :username LIMIT 1");
        $stmt->execute([':username' => $enteredUsername]);
        $admin = $stmt->fetch();

        $storedPassword = (string)($admin['password'] ?? '');
        $isValid = false;

        if ($admin && $storedPassword !== '') {
            if (password_verify($password, $storedPassword)) {
                $isValid = true;
            } elseif (hash_equals($storedPassword, $password)) {
                $isValid = true;
            }
        }

        if ($isValid) {
            session_regenerate_id(true);
            $_SESSION['admin'] = [
                'id_admin' => (int)$admin['id_admin'],
                'username' => $admin['username']
            ];
            flash('Selamat datang kembali, ' . $admin['username'] . '.');
            header('Location: index.php');
            exit;
        } else {
            // Jangan beri tahu bagian mana (username atau password) yang salah
            $loginFailedPopup = true;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Admin — USGallery</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../assets/style.css">
  <style>
    :root {
      --unusa-green-dark: #0e4f31;
      --unusa-green: #146c43;
      --unusa-green-mid: #1e8449;
      --unusa-yellow: #facc15;
      --unusa-gold: #e0a81e;
      --unusa-ink: #17251e;
    }
    body {
      font-family: 'Plus Jakarta Sans', 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
      font-size: 17px;
      background-color: #eef6f0;
      background-image:
        url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='220' height='220' viewBox='0 0 220 220'%3E%3Cg fill='none' stroke='%23146c43' stroke-opacity='0.095' stroke-width='1.5'%3E%3Cpolygon points='110,12 195,61 195,159 110,208 25,159 25,61'/%3E%3Cpolyline points='25,61 110,110 195,61'/%3E%3Cline x1='110' y1='110' x2='110' y2='208'/%3E%3Cpolygon points='110,44 166,76 166,144 110,176 54,144 54,76' stroke='%23b58918' stroke-opacity='0.11'/%3E%3Cline x1='0' y1='0' x2='25' y2='61'/%3E%3Cline x1='220' y1='0' x2='195' y2='61'/%3E%3Cline x1='0' y1='220' x2='25' y2='159'/%3E%3Cline x1='220' y1='220' x2='195' y2='159'/%3E%3C/g%3E%3C/svg%3E"),
        radial-gradient(circle at 12% 18%, rgba(20, 108, 67, 0.14) 0%, transparent 45%),
        radial-gradient(circle at 88% 24%, rgba(224, 168, 30, 0.16) 0%, transparent 42%),
        linear-gradient(155deg, #e7f4eb 0%, #f4f8f2 52%, #fbf4dc 100%);
      background-size: 220px 220px, auto, auto, auto;
      background-attachment: fixed;
      color: var(--unusa-ink);
      min-height: 100vh;
      display: flex;
      align-items: center;
      padding: 32px 0;
    }
    h1, h2, h3, .font-display {
      font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
      letter-spacing: -0.02em;
    }
    .login-shell {
      max-width: 980px;
      width: 100%;
      margin: 0 auto;
      background: #ffffff;
      border-radius: 26px;
      overflow: hidden;
      border: 1px solid #dce9df;
      box-shadow: 0 22px 50px rgba(11, 61, 38, 0.1);
    }
    .login-visual-panel {
      position: relative;
      min-height: 440px;
      background:
        linear-gradient(160deg, rgba(11, 61, 38, 0.78) 0%, rgba(20, 108, 67, 0.66) 58%, rgba(182, 134, 22, 0.72) 100%),
        url('../assets/bg-unusa.jpg') center center / cover no-repeat;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 40px 32px;
    }
    .usgallery-mark {
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 0;
    background: transparent;
    border: none;
    box-shadow: none;
    text-align: center;
}

.admin-usgallery-logo {
    display: block;
    width: 340px;
    max-width: 100%;
    height: auto;
    object-fit: contain;
}
    .usgallery-mark-title {
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-weight: 800;
      font-size: 2rem;
      letter-spacing: 0.14em;
      background: linear-gradient(90deg, #ffffff 0%, var(--unusa-yellow) 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      line-height: 1.1;
    }
    .usgallery-mark-line {
      width: 58px;
      height: 4px;
      border-radius: 999px;
      margin-top: 12px;
      background: linear-gradient(90deg, var(--unusa-yellow), #ffffff);
    }
    .login-form-panel {
      padding: 48px 42px;
      background: #ffffff;
    }
    .login-title {
      font-size: 1.9rem;
      font-weight: 800;
      letter-spacing: 0.02em;
    }
    .login-label {
      font-size: 1.1rem;
      font-weight: 600;
      margin-bottom: 9px;
    }
    .form-control {
      border-radius: 12px;
      padding: 13px 16px;
      border-color: #d6e2d9;
      font-size: 1.08rem;
    }
    .form-control:focus {
      border-color: var(--unusa-green);
      box-shadow: 0 0 0 0.22rem rgba(20, 108, 67, 0.15);
    }
    .eye-toggle-btn {
      border: 1px solid #d6e2d9;
      border-left: none;
      background: #f8f9fa;
      color: var(--unusa-ink);
      border-radius: 0 12px 12px 0;
      padding: 0 18px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
    }
    .eye-toggle-btn:hover,
    .eye-toggle-btn:focus {
      background: #eef5ef;
      color: var(--unusa-green);
      border-color: #d6e2d9;
    }
    .btn-unusa-grad {
      background: linear-gradient(135deg, var(--unusa-green) 0%, var(--unusa-green-mid) 68%, var(--unusa-gold) 150%);
      border: none;
      color: #ffffff;
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-weight: 700;
      font-size: 1.15rem;
      padding: 14px 22px;
      border-radius: 12px;
      transition: transform 0.15s ease, box-shadow 0.15s ease, filter 0.15s ease;
    }
    .btn-unusa-grad:hover,
    .btn-unusa-grad:focus {
      color: #ffffff;
      filter: brightness(1.04);
      box-shadow: 0 10px 22px rgba(20, 108, 67, 0.24);
      transform: translateY(-1px);
    }
    .popup-title {
      font-size: 1.6rem;
      font-weight: 800;
      color: var(--unusa-green);
    }
    .popup-desc {
      font-size: 1.12rem;
      line-height: 1.65;
      color: #3f4e46;
    }
    @media (max-width: 767.98px) {
      .login-visual-panel {
        min-height: 220px;
        padding: 26px 20px;
      }
      .login-form-panel {
        padding: 32px 22px;
      }
    }
  </style>
</head>
<body>
  <div class="container px-3">
    <div class="login-shell row g-0">
      <div class="col-md-5 login-visual-panel">
        <div class="usgallery-mark">
        <img src="../assets/logo-usgallery.webp"
         alt="UNUSA Souvenir Gallery"
         class="admin-usgallery-logo">
        </div>
      </div>

      <div class="col-md-7 login-form-panel d-flex flex-column justify-content-center">
        <h1 class="login-title mb-4 text-uppercase">LOGIN ADMIN</h1>

        <form method="post" action="login.php" novalidate>
          <div class="mb-3">
            <label for="username" class="form-label login-label">Username</label>
            <input type="text" id="username" name="username" value="<?= e($enteredUsername) ?>"
                   class="form-control bg-light" placeholder="Masukkan username" required autofocus>
          </div>

          <div class="mb-4">
            <label for="password" class="form-label login-label">Password</label>
            <div class="input-group">
              <input type="password" id="password" name="password"
                     class="form-control bg-light" placeholder="Masukkan password" required>
              <button type="button" class="eye-toggle-btn" id="togglePasswordBtn"
                      aria-label="Tampilkan atau sembunyikan password" title="Lihat / Sembunyikan Password">
                <svg id="eyeIconOpen" xmlns="http://www.w3.org/2000/svg" width="23" height="23" viewBox="0 0 24 24"
                     fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                  <circle cx="12" cy="12" r="3"></circle>
                </svg>
                <svg id="eyeIconClosed" class="d-none" xmlns="http://www.w3.org/2000/svg" width="23" height="23" viewBox="0 0 24 24"
                     fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"></path>
                  <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"></path>
                  <line x1="1" y1="1" x2="23" y2="23"></line>
                </svg>
              </button>
            </div>
          </div>

          <button type="submit" class="btn btn-unusa-grad w-100">
            Masuk
          </button>
        </form>
      </div>
    </div>
  </div>

  <!-- Pop-up Kesalahan Login (Tanpa Menyebutkan Bagian Mana yang Salah) -->
  <div class="modal fade" id="loginErrorModal" tabindex="-1" aria-labelledby="loginErrorModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content rounded-4 border-0 shadow-lg">
        <div class="modal-body p-5 text-center">
          <h2 class="popup-title mb-3" id="loginErrorModalLabel">
            Login Gagal
          </h2>
          <p class="popup-desc mb-4">
            Data login yang Anda masukkan tidak sesuai. Silakan periksa kembali kredensial Anda.
          </p>
          <button type="button" class="btn btn-unusa-grad w-100" data-bs-dismiss="modal">
            Coba Lagi
          </button>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    (function () {
      const passInput = document.getElementById('password');
      const toggleBtn = document.getElementById('togglePasswordBtn');
      const eyeOpen = document.getElementById('eyeIconOpen');
      const eyeClosed = document.getElementById('eyeIconClosed');

      if (passInput && toggleBtn && eyeOpen && eyeClosed) {
        toggleBtn.addEventListener('click', function () {
          const isHidden = passInput.type === 'password';
          passInput.type = isHidden ? 'text' : 'password';
          eyeOpen.classList.toggle('d-none', isHidden);
          eyeClosed.classList.toggle('d-none', !isHidden);
        });
      }

      <?php if ($loginFailedPopup): ?>
      const errModalEl = document.getElementById('loginErrorModal');
      if (errModalEl && typeof bootstrap !== 'undefined') {
        const errModal = new bootstrap.Modal(errModalEl);
        errModal.show();
      }
      <?php endif; ?>
    })();
  </script>
</body>
</html>