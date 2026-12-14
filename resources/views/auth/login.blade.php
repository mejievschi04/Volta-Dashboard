<!DOCTYPE html>
@php $uiTheme = \App\Support\UiTheme::current(); @endphp
<html lang="ro" data-theme="{{ $uiTheme }}">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0, user-scalable=yes">
  <meta name="apple-mobile-web-app-capable" content="yes">
  <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
  <title>Logare Dashboard – VOLTA</title>
  <link rel="icon" type="image/png" href="{{ asset('images/volta-logo.png') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Noto+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="{{ url('css/login.css') }}?v={{ filemtime(public_path('css/login.css')) }}">
  @include('partials.theme-assets')
</head>
<body>
  @if (!$errors->any() && !session('status'))
    @include('partials.login-intro')
  @endif
  <div class="login-container">
    <div class="login-box">
      <div class="login-logo">
        <div class="logo-wrapper">
          <img src="{{ asset('images/volta-logo.png') }}" alt="VOLTA Logo" class="logo-mark">
        </div>
        <h1>VOLTA STATS</h1>
        <p>Bine ai revenit! Te rugăm să te autentifici</p>
      </div>
      
      @if ($errors->any())
        <div class="alert alert-error">
          <i class="fas fa-exclamation-circle"></i>
          <div class="alert-content">
            @foreach ($errors->all() as $error)
              <strong>{{ $error }}</strong>
            @endforeach
          </div>
        </div>
      @endif
      
      @if (session('status'))
        <div class="alert alert-success">
          <i class="fas fa-check-circle"></i>
          <div class="alert-content">
            {{ session('status') }}
          </div>
        </div>
      @endif
      
      <form action="{{ route('login.post') }}" method="POST" id="loginForm">
        @csrf
        <div class="input-group">
          <i class="fas fa-user input-icon"></i>
          <input type="text" name="username" id="username" placeholder="Utilizator" required autofocus value="{{ old('username') }}">
          <div class="input-focus-line"></div>
        </div>
        
        <div class="input-group">
          <i class="fas fa-lock input-icon"></i>
          <input type="password" name="password" id="password" placeholder="Parola" required>
          <button type="button" class="password-toggle" id="passwordToggle" aria-label="Afișează parola">
            <i class="fas fa-eye"></i>
          </button>
          <div class="input-focus-line"></div>
        </div>
        
        <button type="submit" class="btn-login">
          <span class="btn-text">Autentificare</span>
          <i class="fas fa-arrow-right btn-icon"></i>
          <div class="btn-shine"></div>
        </button>
      </form>
    </div>
  </div>

  <p class="login-powered-by" aria-hidden="true">powered by Mejievski</p>

  <div id="loginWelcomeOverlay" class="login-welcome-overlay" hidden aria-hidden="true">
    <div class="login-welcome-inner">
      <p class="login-welcome-line login-welcome-ink" id="loginWelcomeGreeting" aria-hidden="true"></p>
      <p class="login-welcome-name login-welcome-ink" id="loginWelcomeName" aria-hidden="true"></p>
    </div>
  </div>
  
  <script>
    // Formularul rămâne disponibil imediat pentru tastatură și completare automată.
    const intro = document.querySelector('.login-intro');
    if (intro) {
      const finishIntro = () => {
        intro.remove();
        document.removeEventListener('keydown', finishIntro);
        document.removeEventListener('pointerdown', finishIntro);
        document.removeEventListener('input', finishIntro);
      };
      if (matchMedia('(prefers-reduced-motion: reduce)').matches) {
        finishIntro();
      } else {
        document.addEventListener('keydown', finishIntro);
        document.addEventListener('pointerdown', finishIntro);
        document.addEventListener('input', finishIntro);
        document.querySelector('.login-container').addEventListener('animationend', event => {
          if (event.animationName === 'loginReveal') finishIntro();
        });
      }
    }

    // Password toggle functionality
    const passwordToggle = document.getElementById('passwordToggle');
    const passwordInput = document.getElementById('password');
    
    if (passwordToggle && passwordInput) {
      passwordToggle.addEventListener('click', function() {
        const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordInput.setAttribute('type', type);
        
        const icon = this.querySelector('i');
        icon.classList.toggle('fa-eye');
        icon.classList.toggle('fa-eye-slash');
      });
    }
    
    // Mesaj de bun venit înainte de trimiterea formularului.
    let loginSubmitInProgress = false;
    document.getElementById('loginForm').addEventListener('submit', function(e) {
      if (loginSubmitInProgress) return;
      e.preventDefault();

      const btn = this.querySelector('.btn-login');
      btn.classList.add('loading');
      btn.disabled = true;

      const reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      const effectMs = reduceMotion ? 80 : 220;

      loginSubmitInProgress = true;
      const form = this;
      const overlay = document.getElementById('loginWelcomeOverlay');
      const greetingEl = document.getElementById('loginWelcomeGreeting');
      const nameEl = document.getElementById('loginWelcomeName');
      const usernameInput = document.getElementById('username');
      const greetingText = 'Bine ai revenit,';
      const welcomeHoldMs =
        reduceMotion || !overlay || !nameEl || !greetingEl
          ? 0
          : 980;
      const failResetMs = Math.max(3000, effectMs + welcomeHoldMs + 1600);

      function hideWelcomeOverlay() {
        if (!overlay) return;
        overlay.classList.remove('is-visible');
        document.body.classList.remove('login-welcome-active');
        if (greetingEl) {
          greetingEl.classList.remove('is-ready');
          greetingEl.textContent = '';
          greetingEl.setAttribute('aria-hidden', 'true');
        }
        if (nameEl) {
          nameEl.classList.remove('is-ready');
          nameEl.textContent = '';
          nameEl.setAttribute('aria-hidden', 'true');
        }
        window.setTimeout(function () {
          if (!overlay.classList.contains('is-visible')) {
            overlay.setAttribute('hidden', '');
            overlay.setAttribute('aria-hidden', 'true');
          }
        }, 320);
      }

      function doNativeSubmit() {
        form.submit();
      }

      // Afiseaza randul dintr-o bucata; animatia pe fiecare litera producea lag.
      function setWelcomeLine(container, text, reduced) {
        if (!container) return;
        container.classList.remove('is-ready');
        container.textContent = text;
        if (reduced) {
          container.classList.add('is-ready');
          return;
        }
        requestAnimationFrame(function () {
          container.classList.add('is-ready');
        });
      }

      if (reduceMotion || !overlay || !nameEl || !greetingEl) {
        window.setTimeout(doNativeSubmit, effectMs);
      } else {
        var rawName = (usernameInput && usernameInput.value) ? usernameInput.value.trim() : '';
        var nameText = rawName || 'prietene';

        window.setTimeout(function () {
          setWelcomeLine(greetingEl, greetingText, false);
          setWelcomeLine(nameEl, nameText, false);
          greetingEl.setAttribute('aria-hidden', 'false');
          nameEl.setAttribute('aria-hidden', 'false');
          overlay.removeAttribute('hidden');
          overlay.setAttribute('aria-hidden', 'false');
          document.body.classList.add('login-welcome-active');
          requestAnimationFrame(function () {
            overlay.classList.add('is-visible');
          });
        }, effectMs);

        window.setTimeout(doNativeSubmit, effectMs + welcomeHoldMs);
      }

      // If login fails and we stay on page, allow retry (după ce s-a terminat animația + timp server).
      window.setTimeout(function () {
        if (document.contains(form)) {
          loginSubmitInProgress = false;
          btn.classList.remove('loading');
          btn.disabled = false;
          hideWelcomeOverlay();
        }
      }, failResetMs);
    });
    
    // Input focus animations
    const inputs = document.querySelectorAll('.input-group input');
    inputs.forEach(input => {
      input.addEventListener('focus', function() {
        this.parentElement.classList.add('focused');
      });
      
      input.addEventListener('blur', function() {
        if (!this.value) {
          this.parentElement.classList.remove('focused');
        }
      });
      
      // Check if input has value on load
      if (input.value) {
        input.parentElement.classList.add('focused');
      }
    });

  </script>
</body>
</html>
